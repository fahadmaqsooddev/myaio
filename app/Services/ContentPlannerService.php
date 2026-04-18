<?php

namespace App\Services;

use App\Models\ContentPlannerCluster;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentPlannerService
{
    // Tunables
    private const LABS_LIMIT         = 1000;
    private const MAX_KEYWORDS_PER_CLUSTER = 100;
    private const TOP_FEATURES       = 120;
    private const MIN_CLUSTER_SIZE   = 1;
    private const COMMON_WORDS_LIMIT = 20;

    public function getOrCreateClusters($userId, $keyword, $url, $countryCode = 'US')
    {
        $existing = ContentPlannerCluster::where('user_id', $userId)
            ->where('keyword', $keyword)
            ->where('url', $url)
            ->where('country_code', $countryCode)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($existing) {
            return $this->formatResponse($existing);
        }

        $clustersData = $this->fetchClustersFromApis($keyword, $url, $countryCode);

        $cluster = ContentPlannerCluster::create([
            'user_id'           => $userId,
            'keyword'           => $keyword,
            'url'               => $url,
            'country_code'      => $countryCode,
            'domain'            => $url ? parse_url($url, PHP_URL_HOST) : null,
            'topics_count'      => count($clustersData['clusters'] ?? []),
            'clusters_json'     => json_encode($clustersData['clusters'] ?? []),
            'common_words_json' => json_encode($clustersData['common_words'] ?? []),
            'searched_on'       => now(),
        ]);

        return $this->formatResponse($cluster);
    }

    protected function fetchClustersFromApis(string $keyword, ?string $url, string $countryCode): array
    {
        // 1) Pull ideas from Labs
        $ideas = $this->getKeywordIdeasViaLabs($keyword, $countryCode);

        if (empty($ideas)) {
            Log::warning('ContentPlannerService: No ideas from DataForSEO; falling back', [
                'keyword' => $keyword,
                'country' => $countryCode,
            ]);

            // (optional) Try your other providers here before fallback
            // $ideas = $this->getIdeasViaSeoReviewTools($keyword, $countryCode) ?: [];
            // $ideas = $ideas ?: $this->getIdeasViaOpenAI($keyword);

            if (empty($ideas)) {
                return $this->fallbackSynthetic($keyword);
            }
        }

        // 2) If KD missing for many keywords — fill via KD bulk
        $ideas = $this->fillMissingKD($ideas, $countryCode);

        // 3) If intent missing for many — fill via search_intent/live
        $ideas = $this->attachSearchIntent($ideas, $countryCode);

        // 4) Build clusters + common words
        $clusters    = $this->buildClusters($keyword, $ideas, self::TOP_FEATURES, self::MIN_CLUSTER_SIZE);
        $commonWords = $this->buildCommonWords($ideas, self::COMMON_WORDS_LIMIT);

        return [
            'clusters'     => array_values($clusters),
            'common_words' => $commonWords,
        ];
    }

    /**
     * Collect ideas from two Labs endpoints and dedupe:
     *  - /keyword_ideas/live (plural "keywords" in payload)
     *  - /keyword_suggestions/live (singular "keyword" in payload)
     */
    protected function getKeywordIdeasViaLabs(string $keyword, string $countryCode): array
    {
        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password) {
            Log::error('ContentPlannerService: Missing DataForSEO credentials');
            return [];
        }

        $locationCode = $this->mapCountryToLocationCode($countryCode);
        $ideas = [];

        // ---- keyword_ideas/live
        $ideasPayload = [[
            'keywords'      => [$keyword],         // PLURAL
            'location_code' => $locationCode,
            'language_code' => 'en',
            'limit'         => self::LABS_LIMIT,
        ]];

        try {
            $endpointIdeas = 'https://api.dataforseo.com/v3/dataforseo_labs/google/keyword_ideas/live';
            $respIdeas = Http::withBasicAuth($login, $password)->timeout(90)->post($endpointIdeas, $ideasPayload);

            Log::info('Labs keyword_ideas response', [
                'endpoint' => $endpointIdeas,
                'payload'  => $ideasPayload,
                'status'   => $respIdeas->status(),
                'body'     => $respIdeas->body(),
            ]);

            if ($respIdeas->successful()) {
                $json  = $respIdeas->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);
                foreach ($items as $it) {
                    $ideas[] = [
                        'keyword'       => (string) data_get($it, 'keyword', ''),
                        'search_volume' => (int) data_get($it, 'keyword_info.search_volume', 0),
                        'kd'            => $this->normalizeKD(data_get($it, 'keyword_difficulty')),
                        'intent'        => $this->normalizeIntent(data_get($it, 'search_intent')),
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::error('keyword_ideas error', ['error' => $e->getMessage()]);
        }

        // ---- keyword_suggestions/live
        $suggPayload = [[
            'keyword'       => $keyword,           // SINGULAR
            'location_code' => $locationCode,
            'language_code' => 'en',
            'limit'         => self::LABS_LIMIT,
        ]];

        try {
            $endpointSugg = 'https://api.dataforseo.com/v3/dataforseo_labs/google/keyword_suggestions/live';
            $respSugg = Http::withBasicAuth($login, $password)->timeout(90)->post($endpointSugg, $suggPayload);

            Log::info('Labs keyword_suggestions response', [
                'endpoint' => $endpointSugg,
                'payload'  => $suggPayload,
                'status'   => $respSugg->status(),
                'body'     => $respSugg->body(),
            ]);

            if ($respSugg->successful()) {
                $json  = $respSugg->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);
                foreach ($items as $it) {
                    $ideas[] = [
                        'keyword'       => (string) data_get($it, 'keyword', ''),
                        'search_volume' => (int) data_get($it, 'keyword_info.search_volume', 0),
                        'kd'            => $this->normalizeKD(data_get($it, 'keyword_difficulty')),
                        'intent'        => $this->normalizeIntent(data_get($it, 'search_intent')),
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::error('keyword_suggestions error', ['error' => $e->getMessage()]);
        }

        // Deduplicate by keyword, keep the higher MSV line
        $byKw = [];
        foreach ($ideas as $row) {
            $kw = $row['keyword'];
            if ($kw === '') continue;
            if (!isset($byKw[$kw]) || $row['search_volume'] > $byKw[$kw]['search_volume']) {
                $byKw[$kw] = $row;
            }
        }

        return array_values($byKw);
    }

    /**
     * Fill missing KD with Labs bulk endpoint:
     * POST /v3/dataforseo_labs/google/bulk_keyword_difficulty/live
     * Body: [ { "keywords": [...], "location_code": ####, "language_code": "en" } ]
     */
    protected function fillMissingKD(array $ideas, string $countryCode): array
    {
        $needs = array_values(array_filter($ideas, fn ($i) => $i['kd'] === null));
        if (count($needs) < 10) {
            return $ideas; // skip small top-ups to save calls
        }

        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password) return $ideas;

        $locationCode = $this->mapCountryToLocationCode($countryCode);
        $map = []; // keyword => kd

        foreach (array_chunk(array_column($needs, 'keyword'), 1000) as $chunk) {
            $payload = [[
                'keywords'      => array_values($chunk),
                'location_code' => $locationCode,
                'language_code' => 'en',
            ]];

            try {
                $endpoint = 'https://api.dataforseo.com/v3/dataforseo_labs/google/bulk_keyword_difficulty/live';
                $resp = Http::withBasicAuth($login, $password)->timeout(90)->post($endpoint, $payload);

                Log::info('KD bulk call', [
                    'endpoint' => $endpoint,
                    'payload'  => $payload,
                    'status'   => $resp->status(),
                    'body'     => $resp->body(),
                ]);

                if (!$resp->successful()) continue;

                $json  = $resp->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);
                foreach ($items as $it) {
                    $kw = (string) data_get($it, 'keyword', '');
                    $kd = $this->normalizeKD(data_get($it, 'keyword_difficulty'));
                    if ($kw !== '' && $kd !== null) {
                        $map[$kw] = $kd;
                    }
                }
            } catch (\Throwable $e) {
                Log::error('KD bulk error', ['error' => $e->getMessage()]);
            }
        }

        foreach ($ideas as &$i) {
            if ($i['kd'] === null && isset($map[$i['keyword']])) {
                $i['kd'] = $map[$i['keyword']];
            }
        }
        unset($i);

        return $ideas;
    }

    /**
     * Fill missing search intent with Labs:
     * POST /v3/dataforseo_labs/google/search_intent/live
     * Body: [ { "keywords": [...], "language_code": "en" } ]  // NO location_code here
     */
    protected function attachSearchIntent(array $ideas, string $countryCode): array
    {
        // Only bother if we’re missing intents
        $missing = array_values(array_filter($ideas, fn ($i) => empty($i['intent'])));
        if (empty($missing)) {
            return $ideas;
        }

        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password) {
            return $ideas;
        }

        $endpoint = 'https://api.dataforseo.com/v3/dataforseo_labs/google/search_intent/live';

        // Unique keywords, chunk per Labs limits (1000)
        $keywords = array_values(array_unique(array_map(fn ($i) => (string)$i['keyword'], $missing)));
        $chunks   = array_chunk($keywords, 1000);

        $intentMap = [];

        foreach ($chunks as $chunk) {
            // ✅ Current API expects an ARRAY of tasks; each task supports MANY keywords
            // We’ll send a single task with the chunked keyword list.
            $payload = [[
                'keywords'      => $chunk,
                'language_code' => 'en',
                // NOTE: location is optional for Labs Search Intent; omit to match your working call.
                // If you want to add it: 'location_code' => $this->mapCountryToLocationCode($countryCode),
            ]];

            try {
                $resp = Http::withBasicAuth($login, $password)
                    ->timeout(90)
                    ->post($endpoint, $payload);

                Log::info('Intent call', [
                    'endpoint' => $endpoint,
                    'payload'  => $payload,
                    'status'   => $resp->status(),
                    'body'     => $resp->body(),
                ]);

                if (!$resp->successful()) {
                    continue;
                }

                $json  = $resp->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);

                foreach ($items as $it) {
                    $kw = (string) data_get($it, 'keyword', '');
                    if ($kw === '') {
                        continue;
                    }

                    // NEW SHAPE (as in your logs)
                    $labels = [];

                    $primaryLabel = strtolower((string) data_get($it, 'keyword_intent.label', ''));
                    if ($primaryLabel !== '') {
                        $labels[$primaryLabel] = true;
                    }

                    $secondary = data_get($it, 'secondary_keyword_intents', []);
                    if (is_array($secondary)) {
                        foreach ($secondary as $sec) {
                            $lab = strtolower((string) data_get($sec, 'label', ''));
                            if ($lab !== '') {
                                $labels[$lab] = true;
                            }
                        }
                    }

                    // LEGACY FALLBACK (some accounts return old fields)
                    if (empty($labels)) {
                        foreach ($this->normalizeIntent(data_get($it, 'search_intent')) as $lab) {
                            $labels[strtolower($lab)] = true;
                        }
                        foreach ((array) data_get($it, 'search_intent_info.primary_intent') as $lab) {
                            $labels[strtolower((string)$lab)] = true;
                        }
                        foreach ((array) data_get($it, 'search_intent_info.secondary_intents') as $lab) {
                            $labels[strtolower((string)$lab)] = true;
                        }
                    }

                    if (!empty($labels)) {
                        // Ensure canonical names only
                        $allowed = ['informational','navigational','transactional','commercial'];
                        $final   = array_values(array_filter(array_keys($labels), fn ($l) => in_array($l, $allowed, true)));
                        if (!empty($final)) {
                            $intentMap[$kw] = $final;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // swallow per-chunk errors, keep best-effort coverage
                Log::error('search_intent chunk error', ['error' => $e->getMessage()]);
            }
        }

        // Write intents back into ideas
        foreach ($ideas as &$i) {
            $kw = (string) ($i['keyword'] ?? '');
            if ($kw !== '' && empty($i['intent']) && isset($intentMap[$kw])) {
                $i['intent'] = $intentMap[$kw];
            }
        }
        unset($i);

        return $ideas;
    }


    /** ---------------- Clustering + helpers ---------------- */

    protected function buildClusters(string $seed, array $ideas, int $maxFeatures, int $minSize): array
    {
        $stop       = $this->stopwords();
        $seedTokens = array_diff($this->tokens($seed), $stop);

        // build features (uni + bi-grams) from modifiers
        $freq = [];
        foreach ($ideas as $it) {
            $toks = array_diff($this->tokens($it['keyword']), $stop);
            $core = array_values(array_diff($toks, $seedTokens));

            foreach (array_unique($core) as $t) {
                if (mb_strlen($t) < 2) continue;
                $freq[$t] = ($freq[$t] ?? 0) + 1;
            }
            for ($i = 0; $i < count($core) - 1; $i++) {
                $bi = $core[$i] . ' ' . $core[$i + 1];
                $freq[$bi] = ($freq[$bi] ?? 0) + 1;
            }
        }

        arsort($freq);
        $features = array_slice(array_keys($freq), 0, $maxFeatures);

        // assign ideas to best-matching feature (prefer bigrams)
        $buckets = [];
        foreach ($ideas as $it) {
            $toks = array_diff($this->tokens($it['keyword']), $stop);
            $core = array_values(array_diff($toks, $seedTokens));

            $twoGrams = [];
            for ($i = 0; $i < count($core) - 1; $i++) {
                $twoGrams[] = $core[$i] . ' ' . $core[$i + 1];
            }

            $assigned = null;
            foreach ($features as $f) {
                if (str_contains($f, ' ') && in_array($f, $twoGrams, true)) { $assigned = $f; break; }
            }
            if ($assigned === null) {
                foreach ($features as $f) {
                    if (!str_contains($f, ' ') && in_array($f, $core, true)) { $assigned = $f; break; }
                }
            }
            if ($assigned === null) $assigned = 'general';

            $buckets[$assigned][] = $it;
        }

        $clusters = [];
        foreach ($buckets as $feature => $rows) {
            if (count($rows) < $minSize) continue;

            $name = $feature === 'general'
                ? $seed
                : ($this->looksLikeModifier($feature) ? "$seed $feature" : $feature);

            $keywords = array_values(array_map(fn ($r) => $r['keyword'], $rows));
            // Enforce a hard cap on keywords per cluster
            if (count($keywords) > self::MAX_KEYWORDS_PER_CLUSTER) {
                $keywords = array_slice($keywords, 0, self::MAX_KEYWORDS_PER_CLUSTER);
            }
            $msv      = array_sum(array_map(fn ($r) => (int)$r['search_volume'], $rows));
            $kdVals   = array_values(array_filter(array_map(fn ($r) => $r['kd'], $rows), fn ($v) => $v !== null));
            $kd       = !empty($kdVals) ? (int) round(array_sum($kdVals) / count($kdVals)) : 0;

            $intentSet = [];
            foreach ($rows as $r) {
                foreach ((array) ($r['intent'] ?? []) as $i) $intentSet[$i] = true;
            }
            $intentList = array_values(array_keys($intentSet));

            $clusters[] = [
                'id'            => crc32($name),
                'name'          => $name,
                'keywords'      => $keywords,
                'msv'           => $msv,
                'kd'            => $kd,
                'difficulty'    => $this->kdToBand($kd),
                'search_intent' => $intentList,
                'searchIntent'  => $intentList, // for your front-end variants
            ];
        }

        usort($clusters, function ($a, $b) {
            if ($a['msv'] === $b['msv']) return $a['kd'] <=> $b['kd'];
            return $b['msv'] <=> $a['msv'];
        });

        return $clusters;
    }

    protected function buildCommonWords(array $ideas, int $limit = 12): array
    {
        $stop = $this->stopwords();
        $freq = [];
        foreach ($ideas as $it) {
            foreach ($this->tokens($it['keyword']) as $t) {
                if (in_array($t, $stop, true)) continue;
                if (mb_strlen($t) < 2) continue;
                $freq[$t] = ($freq[$t] ?? 0) + 1;
            }
        }

        arsort($freq);
        $out = [];
        foreach (array_slice($freq, 0, $limit, true) as $w => $c) {
            $out[] = ['word' => $w, 'count' => $c];
        }
        return $out;
    }

    /** ---------------- Utilities ---------------- */

    protected function mapCountryToLocationCode(string $iso): int
    {
        $map = [
            'US' => 2840,
            'CA' => 2124,
            'GB' => 2826,
            'AU' => 2036,
            'DE' => 276,
        ];
        return $map[strtoupper($iso)] ?? 2840;
    }

    protected function normalizeKD($v): ?int
    {
        if ($v === null || $v === '' || !is_numeric($v)) return null;
        $n = (int) round($v);
        return max(0, min(100, $n));
    }

    protected function kdToBand(int $kd): string
    {
        if ($kd <= 10) return 'very-easy';
        if ($kd <= 30) return 'easy';
        if ($kd <= 50) return 'medium';
        if ($kd <= 70) return 'hard';
        return 'very-hard';
    }

    protected function normalizeIntent($raw): array
    {
        $arr = is_array($raw) ? $raw : (empty($raw) ? [] : [$raw]);
        $map = ['informational','navigational','transactional','commercial'];
        $norm = [];
        foreach ($arr as $i) {
            $i = strtolower((string)$i);
            if (in_array($i, $map, true)) $norm[$i] = true;
            if ($i === 'info') $norm['informational'] = true;
            if ($i === 'nav')  $norm['navigational']  = true;
            if ($i === 'trans')$norm['transactional'] = true;
            if ($i === 'comm') $norm['commercial']    = true;
        }
        return array_values(array_keys($norm));
    }

    protected function tokens(string $s): array
    {
        $s = mb_strtolower($s);
        $s = preg_replace('/[^a-z0-9\s]+/u', ' ', $s);
        $s = preg_replace('/\s+/u', ' ', $s);
        return array_values(array_filter(explode(' ', trim($s))));
    }

    protected function looksLikeModifier(string $feature): bool
    {
        return mb_strpos($feature, ' ') !== false || mb_strlen($feature) > 2;
    }

    protected function stopwords(): array
    {
        return [
            'the','a','an','and','or','of','for','in','on','to','with','near','me','my',
            'best','top','cheap','vs','by','from','at','is','are','be','for','tools',
            'how','what','when','where','buy'
        ];
    }

    protected function fallbackSynthetic(string $keyword): array
    {
        return [
            'clusters' => [
                [
                    'id'            => crc32($keyword.' general'),
                    'name'          => $keyword,
                    'keywords'      => [$keyword, "$keyword tips", "$keyword guide"],
                    'msv'           => 6000,
                    'kd'            => 8,
                    'difficulty'    => 'very-easy',
                    'search_intent' => ['informational','transactional'],
                    'searchIntent'  => ['informational','transactional'],
                ],
                [
                    'id'            => crc32($keyword.' repair'),
                    'name'          => "$keyword repair",
                    'keywords'      => ["$keyword repair", "$keyword service"],
                    'msv'           => 3000,
                    'kd'            => 22,
                    'difficulty'    => 'easy',
                    'search_intent' => ['informational'],
                    'searchIntent'  => ['informational'],
                ],
            ],
            'common_words' => [
                ['word' => 'repair',  'count' => 51],
                ['word' => 'service', 'count' => 29],
            ],
        ];
    }

    protected function dfsCreds(): array
    {
        $login    = config('services.dataforseo.login', env('DATAFORSEO_LOGIN'));
        $password = config('services.dataforseo.password', env('DATAFORSEO_PASSWORD'));
        return [$login, $password];
    }

    protected function formatResponse($cluster): array
    {
        return [
            'id'           => $cluster->id,
            'keyword'      => $cluster->keyword,
            'domain'       => $cluster->domain,
            'fullUrl'      => $cluster->url,
            'topics'       => (int) $cluster->topics_count,
            'searchedOn'   => $cluster->searched_on ? $cluster->searched_on->format('M d, Y') : '',
            'time'         => $cluster->searched_on ? $cluster->searched_on->format('h:i A') : '',
            'country'      => $cluster->country_code,
            'clusters'     => json_decode($cluster->clusters_json, true) ?: [],
            'common_words' => json_decode($cluster->common_words_json, true) ?: [],
        ];
    }

    public function getUserClusters($userId, $keyword = '')
    {
        $clusters = ContentPlannerCluster::where('user_id', $userId)
            ->where('keyword', $keyword)
            ->orderBy('created_at', 'desc')
            ->get();

        return $clusters->map(fn ($c) => $this->formatResponse($c));
    }

    /**
     * Stream CSV export for a specific cluster id belonging to a user.
     */
    public function streamExportCsv(int $userId, int $plannerId, $clusterJsonId)
    {
        $cluster = \App\Models\ContentPlannerCluster::where('user_id', $userId)
            ->where('id', $plannerId)
            ->firstOrFail();

        $data = json_decode($cluster->clusters_json, true) ?: [];
        $row  = null;
        foreach ($data as $c) {
            if ((string)($c['id'] ?? '') === (string)$clusterJsonId) { $row = $c; break; }
        }
        if (!$row && !empty($data)) { $row = $data[0]; }

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="content-planner-export.csv"',
        ];

        // CSV columns
        $columns = [
            'country_code','cpc','is_archived','is_ranking','is_starred','kd','keyword',
            'keyword_count','parent_keyword','ranking_position','ranking_url',
            'search_intent','seed_keyword','sv','total_sv','total_trafficvalue'
        ];

        // Inputs / setup
        $seed          = (string) $cluster->keyword;
        $country       = strtoupper($cluster->country_code ?: 'US');
        $countryLower  = strtolower($country);
        $locationCode  = $this->mapCountryToLocationCode($country);
        $parentKeyword = $row['name'] ?? $seed;
        $clusterKD     = (int) ($row['kd'] ?? 0);

        $keywords = array_values((array) ($row['keywords'] ?? []));
        $keywordCount = count($keywords);

        // === Enrich ===
        // 1) SV & CPC for all keywords (Google Ads — Live)
        $adsMap = $this->adsSearchVolume($keywords, $locationCode);

        // 2) KD per keyword (if you didn’t store it when building clusters)
        $kdMap  = $this->bulkKeywordDifficultyFor($keywords, $country);

        // 3) Search intent per keyword (optional but cheap; up to 1k in one call)
        $intentMap = $this->searchIntentFor($keywords);

        // 4) Current ranking (position & URL) for the domain on each keyword (SERP — Live)
        $domain = $cluster->domain ? $this->normalizeDomain($cluster->domain) : null;
        $rankMap = $domain ? $this->serpRankForKeywords($keywords, $locationCode, $domain) : [];

        // Totals
        $totalSV = 0;
        $totalTrafficValue = 0.0;

        $callback = function () use (
            $columns, $keywords, $keywordCount, $clusterKD, $intentMap, $rankMap, $adsMap,
            $countryLower, $parentKeyword, $seed, &$totalSV, &$totalTrafficValue
        ) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);

            foreach ($keywords as $kw) {
                $sv  = (int) ($adsMap[$kw]['sv']  ?? 0);
                $cpc = (float)($adsMap[$kw]['cpc'] ?? 0.0);
                $kd  = (int)  ($adsMap[$kw]['kd']  ?? $clusterKD); // may be set by bulk KD helper as fallback
                if ($kd === 0 && isset($adsMap[$kw]['kd'])) $kd = (int)$adsMap[$kw]['kd'];

                // prefer KD from KD map if present
                if (isset($kdMap[$kw])) $kd = (int)$kdMap[$kw];

                $intents = $intentMap[$kw] ?? [];
                $intentStr = '[' . implode(',', array_map(fn($s) => "'$s'", $intents)) . ']';

                $rankPos = null;
                $rankUrl = '';
                if (isset($rankMap[$kw])) {
                    $rankPos = $rankMap[$kw]['position'];
                    $rankUrl = $rankMap[$kw]['url'] ?? '';
                }
                $isRanking = $rankPos !== null ? 'TRUE' : 'FALSE';

                // totals (simple monthly value estimate = SV * CPC)
                $totalSV += $sv;
                $totalTrafficValue += $sv * $cpc;

                fputcsv($out, [
                    $countryLower,                    // country_code
                    $cpc,                             // cpc
                    'FALSE',                          // is_archived (product flag)
                    $isRanking,                       // is_ranking (derived from SERP)
                    'FALSE',                          // is_starred (product flag)
                    $kd,                              // kd
                    $kw,                              // keyword
                    $keywordCount,                    // keyword_count
                    $parentKeyword,                   // parent_keyword
                    $rankPos ?? '',                   // ranking_position
                    $rankUrl,                         // ranking_url
                    $intentStr,                       // search_intent
                    $seed,                            // seed_keyword
                    $sv,                              // sv (per keyword)
                    '',                               // total_sv (filled at footer row)
                    '',                               // total_trafficvalue (filled at footer row)
                ]);
            }

            // Optional: add a footer line with totals (or keep them blank per-row and let the user sum)
            fputcsv($out, [
                '', '', '', '', '', '', 'TOTALS', '', '', '', '', '',
                '', // seed
                '', // sv (per row)
                $totalSV,
                $totalTrafficValue
            ]);

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Google Ads: Search Volume (SV) + CPC for up to 1000 keywords in one call.
     * Also returns KD if we choose to backfill from Labs later.
     */
    protected function adsSearchVolume(array $keywords, int $locationCode): array
    {
        if (empty($keywords)) return [];

        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password) return [];

        $map = [];
        foreach (array_chunk($keywords, 1000) as $chunk) {
            $payload = [[
                'keywords'      => array_values($chunk),
                'location_code' => $locationCode,
                'language_code' => 'en',
                // optional date window; by default Google Ads returns past 12 months
                // 'date_from'   => now()->subYear()->startOfMonth()->format('Y-m-d'),
            ]];

            try {
                $endpoint = 'https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live';
                $resp = Http::withBasicAuth($login, $password)->timeout(90)->post($endpoint, $payload);

                Log::info('Ads Search Volume call', ['status' => $resp->status()]);

                if (!$resp->successful()) continue;

                $json   = $resp->json();
                $result = data_get($json, 'tasks.0.result', []);
                foreach ($result as $item) {
                    $kw  = (string) data_get($item, 'keyword', '');
                    if ($kw === '') continue;
                    $sv  = (int)   data_get($item, 'search_volume', 0);
                    $cpc = (float) data_get($item, 'cpc', 0.0);
                    $map[$kw] = ['sv' => $sv, 'cpc' => $cpc];
                }
            } catch (\Throwable $e) {
                Log::error('adsSearchVolume error', ['e' => $e->getMessage()]);
            }
        }

        return $map;
    }

    /**
     * Labs: Bulk Keyword Difficulty for up to 1000 keywords per request.
     */
    protected function bulkKeywordDifficultyFor(array $keywords, string $countryCode): array
    {
        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password || empty($keywords)) return [];

        $locationCode = $this->mapCountryToLocationCode($countryCode);
        $out = [];

        foreach (array_chunk(array_values($keywords), 1000) as $chunk) {
            $payload = [[
                'keywords'      => $chunk,
                'location_code' => $locationCode,
                'language_code' => 'en',
            ]];

            try {
                $endpoint = 'https://api.dataforseo.com/v3/dataforseo_labs/google/bulk_keyword_difficulty/live';
                $resp = Http::withBasicAuth($login, $password)->timeout(90)->post($endpoint, $payload);

                Log::info('Labs KD bulk', ['status' => $resp->status()]);

                if (!$resp->successful()) continue;

                $json  = $resp->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);
                foreach ($items as $it) {
                    $kw = (string) data_get($it, 'keyword', '');
                    $kd = $this->normalizeKD(data_get($it, 'keyword_difficulty'));
                    if ($kw !== '' && $kd !== null) $out[$kw] = $kd;
                }
            } catch (\Throwable $e) {
                Log::error('bulkKeywordDifficultyFor error', ['e' => $e->getMessage()]);
            }
        }

        return $out;
    }

    /**
     * Labs: Search Intent for up to 1000 keywords per request.
     */
    protected function searchIntentFor(array $keywords): array
    {
        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password || empty($keywords)) return [];

        $out = [];
        foreach (array_chunk(array_values(array_unique($keywords)), 1000) as $chunk) {
            $payload = [[
                'keywords'      => $chunk,
                'language_code' => 'en',
            ]];

            try {
                $endpoint = 'https://api.dataforseo.com/v3/dataforseo_labs/google/search_intent/live';
                $resp = Http::withBasicAuth($login, $password)->timeout(90)->post($endpoint, $payload);

                Log::info('Labs Intent', ['status' => $resp->status()]);

                if (!$resp->successful()) continue;

                $json  = $resp->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);
                foreach ($items as $it) {
                    $kw = (string) data_get($it, 'keyword', '');
                    if ($kw === '') continue;

                    $labels = [];
                    $primary = strtolower((string) data_get($it, 'keyword_intent.label', ''));
                    if ($primary) $labels[$primary] = true;
                    foreach ((array) data_get($it, 'secondary_keyword_intents', []) as $sec) {
                        $lab = strtolower((string) data_get($sec, 'label', ''));
                        if ($lab) $labels[$lab] = true;
                    }

                    if (empty($labels)) {
                        // legacy fields fallback
                        foreach ((array) data_get($it, 'search_intent_info.primary_intent', []) as $lab) {
                            $labels[strtolower((string)$lab)] = true;
                        }
                        foreach ((array) data_get($it, 'search_intent_info.secondary_intents', []) as $lab) {
                            $labels[strtolower((string)$lab)] = true;
                        }
                    }

                    $allowed = ['informational','navigational','transactional','commercial'];
                    $final   = array_values(array_filter(array_keys($labels), fn($l) => in_array($l, $allowed, true)));
                    $out[$kw] = $final;
                }
            } catch (\Throwable $e) {
                Log::error('searchIntentFor error', ['e' => $e->getMessage()]);
            }
        }

        return $out;
    }

    /**
     * SERP: find current rank & URL for each keyword for the given domain.
     * Uses Organic Live Advanced + `target` to limit to the site.
     */
    protected function serpRankForKeywords(array $keywords, int $locationCode, string $domain): array
    {
        [$login, $password] = $this->dfsCreds();
        if (!$login || !$password || empty($keywords)) return [];

        $target = $this->buildTargetPattern($domain);
        $out = [];

        foreach ($keywords as $kw) {
            try {
                $payload = [[
                    'language_code' => 'en',
                    'location_code' => $locationCode,
                    'keyword'       => $kw,
                    'device'        => 'desktop',
                    'target'        => $target, // narrows results to domain matches
                    'depth'         => 100
                ]];

                $endpoint = 'https://api.dataforseo.com/v3/serp/google/organic/live/advanced';
                $resp = Http::withBasicAuth($login, $password)->timeout(90)->post($endpoint, $payload);

                if (!$resp->successful()) { 
                    Log::warning('SERP call failed', ['kw' => $kw, 'status' => $resp->status()]);
                    continue;
                }

                $json  = $resp->json();
                $items = data_get($json, 'tasks.0.result.0.items', []);

                // If target is used, items should already be narrowed; still, be safe:
                $hit = null;
                foreach ($items as $it) {
                    $type = strtolower((string) data_get($it, 'type', ''));
                    $url  = (string) data_get($it, 'url', '');
                    $dom  = (string) data_get($it, 'domain', '');
                    if ($url === '' && $dom === '') continue;
                    // prefer organic-type results
                    if ($this->domainMatches($dom, $domain) && ($type === 'organic' || $type === 'featured_snippet' || $type === 'carousel')) {
                        $hit = $it; break;
                    }
                    if (!$hit && $this->domainMatches($dom, $domain)) $hit = $it; // fallback to first
                }

                if ($hit) {
                    $pos = data_get($hit, 'rank_absolute') ?? data_get($hit, 'rank_group');
                    $out[$kw] = [
                        'position' => is_numeric($pos) ? (int)$pos : null,
                        'url'      => (string) data_get($hit, 'url', '')
                    ];
                }
            } catch (\Throwable $e) {
                Log::error('serpRankForKeywords error', ['kw' => $kw, 'e' => $e->getMessage()]);
            }

            // gentle throttle to avoid hitting concurrency limits
            usleep(150000); // 150ms
        }

        return $out;
    }

    protected function normalizeDomain(string $domain): string
    {
        $d = strtolower($domain);
        $d = preg_replace('#^https?://#', '', $d);
        $d = preg_replace('#^www\.#', '', $d);
        return trim($d, '/');
    }

    protected function buildTargetPattern(string $domain): string
    {
        // match any path under domain
        $d = $this->normalizeDomain($domain);
        return $d . '*';
    }

    protected function domainMatches(string $fromSerp, string $needle): bool
    {
        $a = $this->normalizeDomain($fromSerp);
        $b = $this->normalizeDomain($needle);
        return $a === $b || str_ends_with($a, '.' . $b) || str_ends_with($b, '.' . $a);
    }


}
