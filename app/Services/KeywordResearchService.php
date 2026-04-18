<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\KeywordResearchHistory;
use Illuminate\Support\Str;

class KeywordResearchService
{
    private string $serpstatApiKey;
    private string $dataForSeoLogin;
    private string $dataForSeoPassword;
    private string $seoReviewToolApiKey;

    public function __construct()
    {
        $this->serpstatApiKey      = (string) config('services.serpstat.token');
        $this->dataForSeoLogin     = (string) config('services.dataforseo.login');
        $this->dataForSeoPassword  = (string) config('services.dataforseo.password');
        $this->seoReviewToolApiKey = (string) config('services.seoreview.api_key');
    }

    /* -------------------------------------------------- */
    /* Orchestrator                                       */
    /* -------------------------------------------------- */

    public function researchKeywords(array $keywords, string $country, ?int $userId = null): array
    {
        Log::info('Starting keyword research', compact('keywords', 'country', 'userId'));

        $out = [];
        foreach ($keywords as $kw) {
            $data = $this->getKeywordData(trim($kw), $country);
            $out[] = array_merge([
                'id' => md5($kw . '|' . strtoupper($country)),
            ], $data);
        }

        Log::info('Completed keyword research', ['results_count' => count($out)]);
        return $out;
    }

    public function getKeywordData(string $keyword, string $country = 'US'): array
    {
        Log::info('Getting keyword data', compact('keyword', 'country'));

        $results = [
            'keyword'               => $keyword,
            'country'               => strtoupper($country),

            'keyword_difficulty'    => null,  // 0..100
            'search_volume'         => null,  // integer
            'topical_search_volume' => null,  // integer (SRT keywords endpoint)
            'traffic_potential'     => null,  // derived fallback if not provided natively

            'cpc'                   => null,  // float
            'competition_density'   => null,  // 0..1 (normalized)

            'pla_total_ads'         => null,  // integer (from DFS SERP)
            'paid_clicks_pct'       => null,  // keep null unless you choose to estimate
            'top_ranking_url'       => null,
            'historical_search_volume' => [], 
            'country_volumes'          => [],
            'buckets'          => [],
            'competition' => [],
            'serp_overview' =>[],
            'serp_position_trend' => [],
            'ads_advertisers' => [],
        ];

        /* 1) Serpstat (fast, many fields in one call) */
        if ($serp = $this->getSerpstatData($keyword, $country)) {
            $results = array_replace($results, array_filter($serp, fn($v) => $v !== null));
        }

        

        /* 2) DataForSEO Search Volume (Google Ads) — fills gaps for volume/CPC/competition */
        if ($this->isNullish($results['search_volume']) || $this->isNullish($results['cpc']) || $this->isNullish($results['competition_density'])) {
            if ($dfs = $this->getDataForSeoData($keyword, $country)) {
                foreach ($dfs as $k => $v) {
                    if ($this->isNullish($results[$k]) && !$this->isNullish($v)) {
                        $results[$k] = $v;
                    }
                }
            }
        }

        /* 3) SEO Review Tools — statistics (volume/CPC/competition) for any remaining gaps */
        if ($this->isNullish($results['search_volume']) || $this->isNullish($results['cpc']) || $this->isNullish($results['competition_density'])) {
            if ($srtStats = $this->getSeoReviewToolStats($keyword, $country)) {
                foreach ($srtStats as $k => $v) {
                    if ($this->isNullish($results[$k]) && !$this->isNullish($v)) {
                        $results[$k] = $v;
                    }
                }
            }
        }

        /* 4) SEO Review Tools — topical volume (via keywords endpoint) */
        if ($this->isNullish($results['topical_search_volume'])) {
            if ($srtKw = $this->getSeoReviewToolGoogleAdsKeywords($keyword, $country)) {
                $results = array_replace($results, array_filter($srtKw, fn($v) => $v !== null));
            }
        }

        /* 5) SEO Review Tools — keyword difficulty (if still missing) */
        if ($this->isNullish($results['keyword_difficulty'])) {
            if ($srtKd = $this->getSeoReviewToolDifficulty($keyword, $country)) {
                if (!$this->isNullish($srtKd['keyword_difficulty'] ?? null)) {
                    $results['keyword_difficulty'] = $srtKd['keyword_difficulty'];
                }
            }
        }

        /* 6) DataForSEO SERP snapshot — to detect PLA blocks (shopping) */
        if ($this->isNullish($results['pla_total_ads'])) {
            if ($serpSnapshot = $this->getDataForSeoSerpSnapshot($keyword, $country)) {
                $results = array_replace($results, array_filter($serpSnapshot, fn($v) => $v !== null));
            }
        }

        $serpSignals = [];
        if ($serpSnapshot = $this->getDataForSeoSerpSnapshot($keyword, $country)) {
            $results = array_replace($results, array_filter($serpSnapshot, fn($v) => $v !== null));
            $serpSignals = $serpSnapshot['serp_signals'] ?? [];
        }

         $serpItems = $serpSnapshot['items_skim'] ?? [];
        if (!empty($serpItems)) {
            $results['competition'] = $this->buildCompetition(
                $serpItems,
                $keyword,
                $results['search_volume'] ?? null,
                $results['cpc'] ?? null
            );

            // NEW: table rows for the front-end "SERP Overview" grid
            $results['serp_overview'] = $this->buildSerpOverview($serpItems, $keyword, $results['search_volume']);
            $results['serp_position_trend'] = $this->buildSerpTrendOneShot($serpItems, 12, 6);
            $results['historical_organic_search_results'] = $this->buildHistoricalOrganicSearchResults($serpItems, 12, 6);
        }

        // 7) Compute intent
        $results['intents'] = $this->inferSearchIntent(
            $keyword,
            $serpSignals,
            $results['pla_total_ads'] ?? null
        );

        // No fallback calculations - only use real data from APIs

        // Trend for the active country tab
        if ($trend = $this->getDataForSeoMonthlyTrend($keyword, $country)) {
            $results['historical_search_volume'] = $trend;
        }

        // Country breakdown (pick the ones you want to show)
        $wanted = ['US','CA','FR','GB','DE','AU']; // add/remove
        if ($byCountry = $this->getDataForSeoCountryBreakdown($keyword, $wanted)) {
            $results['country_volumes'] = $byCountry;
        }

        if ($buckets = $this->getDataForSeoKeywordBuckets($keyword, $country)) {
            $results['buckets'] = $buckets;
        }

        $serpItems = $serpSnapshot['items_skim'] ?? [];
        if (!empty($serpItems)) {
            $results['competition'] = $this->buildCompetition(
                $serpItems,
                $keyword,
                $results['search_volume'] ?? null,
                $results['cpc'] ?? null
            );
        }

        $serpItems = $serpSnapshot['items_skim'] ?? [];
        if (!empty($serpItems)) {
            // ...your existing competition build...
            $results['serp_position_trend'] = $this->buildSerpTrendOneShot($serpItems, 12, 6);
        }

        $adv = $this->getDataForSeoAdsCompetitors($keyword, $country);
        $results['ads_advertisers'] = $adv ?? [];

        // Get current ads from SERP
        $currentAds = $this->getCurrentAdsFromSerp($keyword, $country);
        if (!empty($currentAds)) {
            $results['current_ads'] = $currentAds;
        }

        // Get Google Ads buy recommendations
        $buyRecommendations = $this->getGoogleAdsBuyRecommendations($keyword, $country);
        if (!empty($buyRecommendations)) {
            $results['google_ads_buy_recommendations'] = $buyRecommendations;
        }


        Log::info('Final keyword data', ['keyword' => $keyword, 'country' => $country, 'results' => $results]);
        return $results;
    }

    /* -------------------------------------------------- */
    /* Persistence helper                                  */
    /* -------------------------------------------------- */

    public function addToHistory(string $query, string $country, int $userId, string $searchType): void
    {
        try {
            KeywordResearchHistory::create([
                'user_id'       => $userId,
                'query'         => $query,
                'country'       => $country,
                'keyword_count' => count(array_filter(array_map('trim', explode(',', $query)))),
                'search_type'   => $searchType,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to add keyword research history', ['error' => $e->getMessage()]);
        }
    }

    /* -------------------------------------------------- */
    /* Providers                                           */
    /* -------------------------------------------------- */

    /**
     * Serpstat v4 — SerpstatKeywordProcedure.getKeywordsInfo
     * Maps:
     *   difficulty               -> keyword_difficulty
     *   region_queries_count     -> search_volume
     *   cost                     -> cpc
     *   concurrency (0..100)     -> competition_density (0..1)
     */
    public function getSerpstatData(string $keyword, string $country): ?array
    {
        try {
            $payload = [
                'id'     => (string) Str::uuid(),
                'method' => 'SerpstatKeywordProcedure.getKeywordsInfo',
                'params' => [
                    'keywords' => [$keyword],
                    'se'       => $this->serpstatSe($country), // e.g. g_us
                ],
            ];

            Log::info('Serpstat API Request', [
                'keyword'  => $keyword,
                'country'  => $country,
                'payload'  => $payload,
                'endpoint' => 'https://api.serpstat.com/v4',
            ]);

            $resp = Http::timeout(20)
                ->acceptJson()
                ->asJson()
                ->post('https://api.serpstat.com/v4?token=' . urlencode($this->serpstatApiKey), $payload);

            $data = $resp->json();

            Log::info('Serpstat API Response', [
                'keyword'      => $keyword,
                'status'       => $resp->status(),
                'successful'   => $resp->successful(),
                'response_data'=> $data,
                'has_result'   => isset($data['result']['data'][0]),
            ]);

            if ($resp->successful() && isset($data['result']['data'][0])) {
                $row = $data['result']['data'][0];

                $competition = isset($row['concurrency']) && is_numeric($row['concurrency'])
                    ? round(((float) $row['concurrency']) / 100, 4)
                    : null;

                return [
                    'keyword_difficulty'  => isset($row['difficulty']) ? (int) $row['difficulty'] : null,
                    'search_volume'       => isset($row['region_queries_count']) ? (int) $row['region_queries_count'] : null,
                    'cpc'                 => isset($row['cost']) ? (float) $row['cost'] : null,
                    'competition_density' => $competition,
                ];
            }

            if (isset($data['error'])) {
                Log::warning('Serpstat API No Data', [
                    'keyword' => $keyword,
                    'response_structure' => array_keys($data),
                    'error'   => $data['error'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Serpstat API error', ['keyword' => $keyword, 'error' => $e->getMessage()]);
        }

        return null;
    }

    

    /**
     * DataForSEO v3 — Google Ads Search Volume (Live)
     * Endpoint: /v3/keywords_data/google_ads/search_volume/live
     * Maps:
     *   search_volume
     *   cpc
     *   competition or competition_index -> competition_density (0..1)
     */
    public function getDataForSeoData(string $keyword, string $country): ?array
    {
        try {
            $body = [[
                'keywords'        => [$keyword],
                'location_code'   => $this->getLocationCode($country),
                'language_code'   => 'en',
                'search_partners' => false,
            ]];

            Log::info('DataForSEO API Request', [
                'keyword'  => $keyword,
                'country'  => $country,
                'body'     => $body,
                'endpoint' => 'https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live',
            ]);

            $resp = Http::timeout(25)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live', $body);

            $data = $resp->json();

            Log::info('DataForSEO API Response', [
                'keyword'        => $keyword,
                'status'         => $resp->status(),
                'successful'     => $resp->successful(),
                'response_data'  => $data,
                'has_result_data'=> isset($data['tasks'][0]['result'][0]),
            ]);

            $result = $data['tasks'][0]['result'][0] ?? null;
            if ($resp->successful() && $result) {
                return [
                    'search_volume'       => isset($result['search_volume']) ? (int) $result['search_volume'] : null,
                    'cpc'                 => isset($result['cpc']) ? (float) $result['cpc'] : null,
                    'competition_density' => $this->normalizeCompetitionFromDfs($result),
                ];
            }
        } catch (\Throwable $e) {
            Log::error('DataForSEO API Exception', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }

        return null;
    }

    /**
     * DataForSEO v3 — SERP snapshot to detect Shopping (PLA) blocks.
     * Endpoint: /v3/serp/google/organic/live/advanced
     */
    public function getDataForSeoSerpSnapshot(string $keyword, string $country): ?array
    {
        try {
            $body = [[
                'keyword'       => $keyword,
                'location_code' => $this->getLocationCode($country),
                'language_code' => 'en',
                'device'        => 'desktop',
                'os'            => 'windows',
                'se_domain'     => $this->googleDomainForCountry($country),
            ]];

            $resp  = Http::timeout(25)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', $body);

            $data  = $resp->json();
            $items = $data['tasks'][0]['result'][0]['items'] ?? null;
            if (!$resp->successful() || !is_array($items)) return null;

            $plaCount        = 0;
            $hasLocalPack    = false;
            $hasKnowledge    = false;
            $hasVideo        = false;
            $hasTopStories   = false;
            $brandSitelinks  = 0;

            foreach ($items as $it) {
                $type = $it['type'] ?? ($it['serp_item_type'] ?? '');

                if (in_array($type, ['shopping','shopping_paid','google_shopping','shopping_results'], true)
                    || $type === 'shopping_results') {
                    $plaCount += isset($it['items']) && is_array($it['items']) ? count($it['items']) : 0;
                }
                if ($type === 'map' || $type === 'local_pack') $hasLocalPack = true;
                if ($type === 'knowledge_graph')              $hasKnowledge = true;
                if ($type === 'video' || $type === 'video_carousel') $hasVideo = true;
                if ($type === 'top_stories')                  $hasTopStories = true;
                if (!empty($it['sitelinks']) && is_array($it['sitelinks'])) {
                    $brandSitelinks = max($brandSitelinks, count($it['sitelinks']));
                }
            }

            $top = $this->pickTopRankingItem($items);

            return [
                'pla_total_ads'   => $plaCount ?: 0,
                'serp_signals'    => [
                    'has_local_pack'   => $hasLocalPack,
                    'has_knowledge'    => $hasKnowledge,
                    'has_video'        => $hasVideo,
                    'has_top_stories'  => $hasTopStories,
                    'brand_sitelinks'  => $brandSitelinks,
                ],
                'top_ranking_url'   => $top['url']   ?? null,
                'top_ranking_title' => $top['title'] ?? null,
                'items_skim' => array_values(array_map(function($it) {
                    $url = $it['url'] ?? null;
                    $host = null;
                    if ($url) {
                        $host = parse_url($url, PHP_URL_HOST);
                        // strip www.
                        if ($host && str_starts_with($host, 'www.')) $host = substr($host, 4);
                    }
                    return [
                        'type'  => $it['type'] ?? ($it['serp_item_type'] ?? null),
                        'url'   => $url,
                        'title' => $it['title'] ?? null,
                        'host'  => $host,
                        'rank'  => (int)($it['rank_group'] ?? $it['rank_absolute'] ?? 999999),
                    ];
                }, array_slice(array_filter($items ?? [], fn($x) => !empty($x['url'])), 0, 20))),
            ];
        } catch (\Throwable $e) {
            Log::error('DataForSEO SERP Exception', ['error' => $e->getMessage()]);
        }
        return null;
    }


    public function inferSearchIntent(string $keyword, array $signals, ?int $plaTotalAds): array
    {
        $k = mb_strtolower($keyword);
        $intents = [];

        $isBrandish = preg_match('/^(facebook|youtube|twitter|instagram|wikipedia|amazon|netflix|linkedin|gmail|google|reddit)\b/', $k);

        // Keyword modifiers (quick wins)
        $modTransactional = ['buy','price','pricing','cost','order','deal','coupon','discount','near me','best','top','vs','compare','review','alternatives'];
        $modNavigational  = ['login','signin','sign in','dashboard','app','download','official site'];
        $modInformational = ['what is','how to','guide','tutorial','meaning','definition'];
        $modLocal         = ['near me','nearby'];

        $score = ['informational'=>0, 'commercial'=>0, 'transactional'=>0, 'navigational'=>0, 'local'=>0];

        foreach ($modInformational as $m) if (str_contains($k, $m)) $score['informational'] += 2;
        foreach ($modTransactional as $m) if (str_contains($k, $m)) $score['commercial'] += 2; // pre-buy research
        foreach ($modNavigational  as $m) if (str_contains($k, $m)) $score['navigational']  += 3;
        foreach ($modLocal         as $m) if (str_contains($k, $m)) $score['local']         += 3;

        // SERP signals
        if (($plaTotalAds ?? 0) > 0)            $score['commercial']    += 3;
        if (($signals['has_local_pack'] ?? 0))  $score['local']          += 4;
        if (($signals['has_knowledge'] ?? 0))   $score['informational']  += 2;
        if (($signals['has_video'] ?? 0))       $score['informational']  += 1;
        if (($signals['has_top_stories'] ?? 0)) $score['informational']  += 1;
        if (($signals['brand_sitelinks'] ?? 0)>=4 || $isBrandish) $score['navigational'] += 4;

        // Transactional vs commercial: if strong buy words + PLAs
        if (preg_match('/\b(buy|order|price)\b/', $k) && ($plaTotalAds ?? 0) >= 8) {
            $score['transactional'] += 4;
        }

        // Normalize & pick top 1-3 intents
        arsort($score);
        $top = array_keys(array_slice($score, 0, 3, true));
        // Drop zero-scored ones
        $top = array_values(array_filter($top, fn($t) => $score[$t] > 0));

        return $top ?: ['informational'];
    }



    /**
     * SEO Review Tools — keyword-statistics (volume/CPC/competition)
     * Endpoint: https://api.seoreviewtools.com/keyword-statistics/
     */
   
    public function getSeoReviewToolStats(string $keyword, string $country): ?array
    {
        if (!$this->hasSrtKey()) {
            Log::warning('SRT Stats skipped: missing API key');
            return null;
        }

        $params = [
            'q'       => $keyword,
            'country' => strtolower($country),
            'key'     => $this->seoReviewToolApiKey,
        ];
        $safe = $params; $safe['key'] = '***'; // redact
        Log::info('SRT Stats API Request', ['params'=>$safe,'endpoint'=>'https://api.seoreviewtools.com/keyword-statistics/']);

        try {
            $resp = Http::timeout(20)->get('https://api.seoreviewtools.com/keyword-statistics/', $params);
            $data = $resp->json();

            Log::info('SRT Stats API Response', [
                'status'=>$resp->status(), 'successful'=>$resp->successful(), 'has_data'=>isset($data['data'])
            ]);

            $d = $data['data'] ?? null;
            if ($resp->successful() && $d) {
                return [
                    'search_volume'       => isset($d['search_volume']) ? (int)$d['search_volume'] : ($d['volume'] ?? null),
                    'cpc'                 => isset($d['cpc']) ? (float)$d['cpc'] : null,
                    'competition_density' => (isset($d['competition']) && is_numeric($d['competition'])) ? (float)$d['competition'] : null,
                ];
            }
        } catch (\Throwable $e) {
            Log::error('SRT Stats API Exception', ['error'=>$e->getMessage()]);
        }
        return null;
    }


    public function hasSrtKey(): bool
    {
        return is_string($this->seoReviewToolApiKey)
            && strlen(trim($this->seoReviewToolApiKey)) > 0;
    }

    /**
     * SEO Review Tools — keywords endpoint (topical volume, etc.)
     * Endpoint: https://api.seoreviewtools.com/keywords/
     */
    
    /**
 * SEO Review Tools — Google Ads Keywords (returns variants with volumes)
 * Endpoint: https://api.seoreviewtools.com/google-ads-keywords/
 * We use it to approximate a "topical" volume by summing the returned keyword volumes.
 */
    public function getSeoReviewToolGoogleAdsKeywords(string $keyword, string $country): ?array
    {
        if (!$this->hasSrtKey()) {
            Log::warning('SRT Google Ads Keywords skipped: missing API key');
            return null;
        }

        $params = [
            'q'       => $keyword,
            'country' => strtolower($country),
            'key'     => $this->seoReviewToolApiKey,
            // optional: 'language' => 'en',
            // optional: 'limit'    => 100,
        ];
        $safe = $params; $safe['key'] = '***';
        Log::info('SRT Google Ads Keywords API Request', [
            'params'   => $safe,
            'endpoint' => 'https://api.seoreviewtools.com/google-ads-keywords/',
        ]);

        try {
            $resp = Http::timeout(25)->get('https://api.seoreviewtools.com/google-ads-keywords/', $params);
            $data = $resp->json();

            Log::info('SRT Google Ads Keywords API Response', [
                'status'     => $resp->status(),
                'successful' => $resp->successful(),
                'has_data'   => isset($data['data']),
            ]);

            if (!$resp->successful() || !isset($data['data'])) {
                return null;
            }

            // Response shape can vary; be defensive:
            $rows = [];
            if (is_array($data['data'])) {
                // common shape: ['data' => [ ['keyword'=>..., 'search_volume'=>..., ...], ... ]]
                $rows = $data['data'];
            } elseif (isset($data['data']['keywords']) && is_array($data['data']['keywords'])) {
                // alternate: ['data' => ['keywords' => [ ... ]]]
                $rows = $data['data']['keywords'];
            }

            $sum = 0;
            foreach ($rows as $r) {
                $vol = $r['search_volume'] ?? ($r['volume'] ?? null);
                if (is_numeric($vol)) {
                    $sum += (int) $vol;
                }
            }

            return [
                // An approximation of "topical volume" across variants:
                'topical_search_volume' => $sum > 0 ? $sum : 0,
            ];
        } catch (\Throwable $e) {
            Log::error('SRT Google Ads Keywords API Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return null;
    }



    /**
     * SEO Review Tools — keyword difficulty
     * Endpoint: https://api.seoreviewtools.com/keyword-difficulty/
     */
    // 4) SRT difficulty
    public function getSeoReviewToolDifficulty(string $keyword, string $country): ?array
    {
        if (!$this->hasSrtKey()) {
            Log::warning('SRT Difficulty skipped: missing API key');
            return null;
        }

        $params = [
            'keyword'  => $keyword,
            'hl'       => 'English',
            'location' => $this->countryName($country),
            'key'      => $this->seoReviewToolApiKey,
        ];
        $safe = $params; $safe['key'] = '***';
        Log::info('SRT Difficulty API Request', ['params'=>$safe,'endpoint'=>'https://api.seoreviewtools.com/keyword-difficulty/']);

        try {
            $resp = Http::timeout(20)->get('https://api.seoreviewtools.com/keyword-difficulty/', $params);
            $data = $resp->json();

            Log::info('SRT Difficulty API Response', [
                'status'=>$resp->status(), 'successful'=>$resp->successful(), 'has_data'=>isset($data['data'])
            ]);

            $d = $data['data'] ?? null;
            if ($resp->successful() && $d) {
                $score = $d['difficulty'] ?? ($d['score'] ?? null);
                return ['keyword_difficulty' => $score !== null ? (int)$score : null];
            }
        } catch (\Throwable $e) {
            Log::error('SRT Difficulty API Exception', ['error'=>$e->getMessage()]);
        }
        return null;
    }


    /* -------------------------------------------------- */
    /* Helpers                                             */
    /* -------------------------------------------------- */

    public function serpstatSe(string $country): string
    {
        $cc = strtolower($country);
        return 'g_' . ($cc === 'uk' ? 'gb' : $cc);
    }

    public function normalizeCompetitionFromDfs(array $result): ?float
    {
        // DFS may return: competition (0..1), competition_index (0..100), or LOW/MEDIUM/HIGH
        if (isset($result['competition']) && is_numeric($result['competition'])) {
            return (float) $result['competition'];
        }
        if (isset($result['competition_index']) && is_numeric($result['competition_index'])) {
            return round(((float) $result['competition_index']) / 100, 4);
        }
        if (isset($result['competition']) && is_string($result['competition'])) {
            $map = ['LOW' => 0.2, 'MEDIUM' => 0.5, 'HIGH' => 0.8];
            return $map[strtoupper($result['competition'])] ?? null;
        }
        return null;
    }


    public function isNullish($v): bool
    {
        if ($v === null) return true;
        if ($v === '')   return true;
        // 0 is a valid value for many metrics; do not treat as nullish.
        if (is_float($v)) {
            // only check NaN on floats
            return is_nan($v);
        }
        return false;
    }

    public function getLocationCode(string $country): int
    {
        $map = [
            'US' => 2840, 'GB' => 2826, 'CA' => 2124, 'AU' => 2036, 'DE' => 2276,
            'FR' => 2250, 'IN' => 2356, 'ES' => 2724, 'IT' => 2380, 'JP' => 2392,
            'BR' => 2076, 'NL' => 2528,
        ];
        return $map[strtoupper($country)] ?? 2840;
    }

    public function googleDomainForCountry(string $country): string
    {
        $map = [
            'US' => 'google.com',
            'GB' => 'google.co.uk',
            'UK' => 'google.co.uk',
            'CA' => 'google.ca',
            'AU' => 'google.com.au',
            'DE' => 'google.de',
            'FR' => 'google.fr',
            'IN' => 'google.co.in',
            'ES' => 'google.es',
            'IT' => 'google.it',
            'JP' => 'google.co.jp',
            'BR' => 'google.com.br',
            'NL' => 'google.nl',
        ];
        return $map[strtoupper($country)] ?? 'google.com';
    }

    public function countryName(string $country): string
    {
        $map = [
            'US' => 'United States', 'GB' => 'United Kingdom', 'UK' => 'United Kingdom',
            'CA' => 'Canada', 'AU' => 'Australia', 'DE' => 'Germany', 'FR' => 'France',
            'IN' => 'India', 'ES' => 'Spain', 'IT' => 'Italy', 'JP' => 'Japan',
            'BR' => 'Brazil', 'NL' => 'Netherlands',
        ];
        return $map[strtoupper($country)] ?? strtoupper($country);
    }

    public function pickTopRankingItem(array $items): ?array
    {
        // 1) Featured snippet / answer box (if it points to a URL)
        foreach ($items as $it) {
            $type = $it['type'] ?? ($it['serp_item_type'] ?? '');
            if (in_array($type, ['featured_snippet','answer_box','instant_answer','knowledge_snippet'], true)) {
                if (!empty($it['url'])) return ['url' => $it['url'], 'title' => $it['title'] ?? null];
                if (!empty($it['items'][0]['url'])) return ['url' => $it['items'][0]['url'], 'title' => $it['items'][0]['title'] ?? null];
            }
        }

        // 2) Organic result with rank_group === 1
        $best = null;
        $bestRank = PHP_INT_MAX;
        foreach ($items as $it) {
            $type = $it['type'] ?? ($it['serp_item_type'] ?? '');
            if ($type === 'organic' && !empty($it['url'])) {
                $rank = (int)($it['rank_group'] ?? $it['rank_absolute'] ?? 999999);
                if ($rank < $bestRank) {
                    $bestRank = $rank;
                    $best = ['url' => $it['url'], 'title' => $it['title'] ?? null];
                }
            }
        }
        if ($best) return $best;

        // 3) Fallback: first item that has a URL
        foreach ($items as $it) {
            if (!empty($it['url'])) {
                return ['url' => $it['url'], 'title' => $it['title'] ?? null];
            }
        }

        return null;
    }

    public function getDataForSeoMonthlyTrend(string $keyword, string $country): ?array
    {
        try {
            $body = [[
                'keywords'        => [$keyword],
                'location_code'   => $this->getLocationCode($country),
                'language_code'   => 'en',
                'search_partners' => false,
            ]];

            Log::info('[DFS] MonthlyTrend request Api Call', [
                'endpoint'      => 'keywords_data/google_ads/search_volume/live',
                'keyword'       => $keyword,
                'country'       => $country,
                'location_code' => $body[0]['location_code'],
            ]);

            $resp = Http::timeout(25)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live', $body);

            if (!$resp->successful()) return null;

            $result = $resp->json()['tasks'][0]['result'][0] ?? null;
            $months = $result['monthly_searches'] ?? null;

            Log::info('[DFS] MonthlyTrend response', [
                'status'        => $resp->status(),
                'successful'    => $resp->successful(),
                'has_result'    => (bool) $result,
                'months_count'  => is_array($months) ? count($months) : 0,
            ]);

            if (!$months || !is_array($months)) return null;

            // Map to [{date:'YYYY-MM-01', volume:int}]
            $series = [];
            foreach ($months as $m) {
                $y = $m['year']  ?? null;
                $mm = $m['month'] ?? null;
                $v = $m['search_volume'] ?? null;
                if ($y && $mm && is_numeric($v)) {
                    $series[] = [
                        'date'   => sprintf('%04d-%02d-01', (int)$y, (int)$mm),
                        'volume' => (int)$v,
                    ];
                }
            }

             Log::info('[DFS] MonthlyTrend mapped', [
                'points'      => count($series),
                'first_point' => $series[0] ?? null,
                'last_point'  => $series[count($series)-1] ?? null,
            ]);

            // Keep last 12 points (DFS can return more)
            return array_slice($series, -12);
        } catch (\Throwable $e) {
            Log::error('DFS monthly trend error', ['e' => $e->getMessage()]);
            return null;
        }
    }

    public function getDataForSeoCountryBreakdown(string $keyword, array $countryIsoList): ?array
    {
        if (empty($countryIsoList)) return null;

        // Build multi-task request
        $tasks = [];
        foreach ($countryIsoList as $cc) {
            $tasks[] = [
                'keywords'        => [$keyword],
                'location_code'   => $this->getLocationCode($cc),
                'language_code'   => 'en',
                'search_partners' => false,
            ];
        }

         Log::info('[DFS] CountryBreakdown API request', [
            'endpoint'       => 'keywords_data/google_ads/search_volume/live',
            'keyword'        => $keyword,
            'countries'      => $countryIsoList,
            'location_codes' => array_map(fn($t) => $t['location_code'], $tasks),
            'task_count'     => count($tasks),
        ]);

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/search_volume/live', $tasks);

            if (!$resp->successful()) return null;

            $out = [];
            foreach ($resp->json()['tasks'] ?? [] as $task) {
                $res = $task['result'][0] ?? null;
                if (!$res) continue;

                // We prefer the task's posted location to map back to ISO
                $locCode = $task['data']['location_code'] ?? null;
                $iso = $this->isoFromLocationCode($locCode) ?? null;
                if (!$iso) continue;

                $out[] = [
                    'code'   => strtolower($iso),
                    'name'   => $this->countryName($iso),
                    'volume' => (int)($res['search_volume'] ?? 0),
                ];
            }

            // Sort desc by volume and drop zeros
            $out = array_values(array_filter($out, fn($r) => $r['volume'] > 0));
            usort($out, fn($a,$b) => $b['volume'] <=> $a['volume']);

            Log::info('[DFS] CountryBreakdown mapped', [
                'rows'        => count($out),
                'top_row'     => $out[0] ?? null,
                'world_total' => array_sum(array_column($out, 'volume')),
            ]);

            return $out;
        } catch (\Throwable $e) {
            Log::error('DFS country breakdown error', ['e' => $e->getMessage()]);
            return null;
        }
    }

    /** Reverse map for the handful of countries you request */
    public function isoFromLocationCode(?int $code): ?string
    {
        $map = [
            2840 => 'US', 2826 => 'GB', 2124 => 'CA', 2036 => 'AU',
            2276 => 'DE', 2250 => 'FR', 2392 => 'JP', 2380 => 'IT',
            2724 => 'ES', 2528 => 'NL', 2356 => 'IN', 2076 => 'BR',
        ];
        return $code !== null ? ($map[$code] ?? null) : null;
    }

    public function getDataForSeoKeywordBuckets(string $keyword, string $country): ?array
    {
        Log::info('[Buckets] START', ['keyword' => $keyword, 'country' => $country]);

        // 1) Get keyword ideas with SV/CPC
        $ideas = $this->dfsKeywordsForKeywords($keyword, $country);
        if (is_array($ideas) && count($ideas) < 5) {
            $merge = [];

            // keep what we have
            foreach ($ideas as $r) $merge[mb_strtolower($r['query'])] = $r;

            // 2a) labs related keywords
            $labs = $this->dfsRelatedKeywords($keyword, $country) ?? [];
            foreach ($labs as $r) $merge[mb_strtolower($r['query'])] = $r;

            // 2b) widened seed (remove geo)
            $core = implode(' ', $this->coreTokens($keyword));
            if ($core && mb_strtolower($core) !== mb_strtolower($keyword)) {
                $more = $this->dfsKeywordsForKeywords($core, $country) ?? [];
                foreach ($more as $r) $merge[mb_strtolower($r['query'])] = $r;
            }

            $ideas = array_values($merge);
        }

        Log::info('[Buckets] Ideas fetched', [
            'null'  => $ideas === null,
            'count' => is_array($ideas) ? count($ideas) : 0,
            'top'   => is_array($ideas) && $ideas ? $ideas[0] : null,
        ]);

        if ($ideas === null) {
            Log::info('[Buckets] Early exit: no ideas – buckets will be empty');
            return null;
        }

        // 2) Try to get question queries (Labs). If Labs isn’t available, filter from $ideas
        $questions = $this->dfsRelatedQuestions($keyword, $country);
        Log::info('[Buckets] Questions (Labs) attempt', [ 'null' => $questions === null, 'count' => is_array($questions) ? count($questions) : 0, 'top' => is_array($questions) && $questions ? $questions[0] : null ]);

        if ($questions === null || count($questions) === 0) {
                // try PAA for exact and widened seed
                $questions = $this->dfsPaaQuestions($keyword, $country) ?? [];
                if (count($questions) === 0) {
                    $core = implode(' ', $this->coreTokens($keyword));
                    if ($core && mb_strtolower($core) !== mb_strtolower($keyword)) {
                        $questions = $this->dfsPaaQuestions($core, $country) ?? [];
                    }
                }
        }
        Log::info('[Buckets] Questions (Labs) attempt', [
            'null'  => $questions === null,
            'count' => is_array($questions) ? count($questions) : 0,
            'top'   => is_array($questions) && $questions ? $questions[0] : null,
        ]);

        if ($questions === null) {
            $questions = array_values(array_filter($ideas, fn($r) => $this->looksLikeQuestion($r['query'])));
        }

        // 3) Classify: variations vs related
        [$variations, $related] = $this->splitVariationsVsRelated($keyword, $ideas);

        // 4) Build buckets UI payloads (send all rows, frontend will handle pagination)
        $mk = function (string $title, array $rows, string $viewAllText) {
            $count = count($rows);
            $totalVol = array_sum(array_column($rows, 'sv'));
            return [
                'title'       => $title,
                'count'       => $count,
                'totalVolume' => $this->fmtCompact($totalVol),
                'rows'        => $rows, // Send all rows instead of slicing
                'link'        => ['text' => $viewAllText, 'href' => '#'], // wire to your list view
            ];
        };

        $bucketVariations = $mk('Keyword Variations', $variations, "View all " . count($variations) . " keywords");
        $bucketRelated    = $mk('Related Keywords',   $related,    "View all " . count($related)    . " keywords");

        // Questions: only show 'query' column; sort by volume if present
        usort($questions, fn($a,$b) => ($b['sv'] ?? 0) <=> ($a['sv'] ?? 0));
        $allQuestions = array_map(fn($r) => ['query' => $r['query'], 'href' => $r['href']], $questions);
        $bucketQuestions = [
            'title'       => 'Questions',
            'count'       => count($questions),
            'totalVolume' => 0,
            'columns'     => [['key' => 'query', 'label' => 'QUERY', 'align' => 'left']],
            'rows'        => $allQuestions, // Send all questions instead of slicing
            'link'        => ['text' => "View all " . count($questions) . " keywords", 'href' => '#'],
        ];

        $out = [$bucketVariations, $bucketRelated, $bucketQuestions];

        Log::info('[DFS] Buckets built', [
            'keyword' => $keyword,
            'country' => $country,
            'counts'  => [
                'variations' => $bucketVariations['count'],
                'related'    => $bucketRelated['count'],
                'questions'  => $bucketQuestions['count'],
            ],
        ]);

        return $out;
    }

    /**
     * Google Ads: keywords_for_keywords (ideas + SV/CPC)
     */
    public function dfsKeywordsForKeywords(string $keyword, string $country): ?array
    {
        $body = [[
            'keywords'        => [$keyword],
            'location_code'   => $this->getLocationCode($country),
            'language_code'   => 'en',
            'include_serp_info' => false,
            'limit'           => 200,
        ]];

        Log::info('[DFS] keywords_for_keywords request', [
            'endpoint' => 'keywords_data/google_ads/keywords_for_keywords/live',
            'keyword'  => $keyword,
            'country'  => $country,
            'body'     => $body,
        ]);

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/keywords_for_keywords/live', $body);

            if (!$resp->successful()) {
                Log::warning('[DFS] keywords_for_keywords failed', ['status' => $resp->status(), 'body' => $resp->json()]);
                return null;
            }

            $raw = $resp->json();

            
            Log::info('[DFS] keywords_for_keywords response', [
                'status'      => $resp->status(),
                'successful'  => $resp->successful(),
                'response'    => $resp->json(),
                'task_count'  => isset($raw['tasks']) ? count($raw['tasks']) : 0,
                'has_result'  => isset($raw['tasks'][0]['result'][0]),
                'items_count' => isset($raw['tasks'][0]['result'][0]['items']) && is_array($raw['tasks'][0]['result'][0]['items'])
                    ? count($raw['tasks'][0]['result'][0]['items'])
                    : 0,
                'first_item'  => $raw['tasks'][0]['result'][0]['items'][0] ?? null, // small sample to avoid huge logs
            ]);


          

            // 1) normal shape: items array
            $items = $raw['tasks'][0]['result'][0]['items'] ?? null;

            // 2) flat shape: result is an array of keyword objects (no "items")
            if (!is_array($items)) {
                $flat = $raw['tasks'][0]['result'] ?? null;
                if (is_array($flat) && isset($flat[0]['keyword']) && !isset($flat[0]['items'])) {
                    Log::info('[DFS] keywords_for_keywords flat result detected', ['count' => count($flat)]);
                    $items = $flat;
                }
            }

            if (!is_array($items)) {
                Log::warning('[DFS] keywords_for_keywords no items', [
                    'status'         => $resp->status(),
                    'has_result'     => isset($raw['tasks'][0]['result'][0]),
                    'result_keys'    => array_keys($raw['tasks'][0]['result'][0] ?? []),
                    'status_code'    => $raw['tasks'][0]['status_code']    ?? null,
                    'status_message' => $raw['tasks'][0]['status_message'] ?? null,
                ]);
                return null;
            }

           
            
            if (!is_array($items)) return null;

            // Map → [{query, sv, cpc, href}]
            $rows = [];
            foreach ($items as $it) {
                $q  = $it['keyword'] ?? ($it['keyword_data']['keyword'] ?? null);
                $sv = $it['search_volume'] 
                    ?? ($it['keyword_info']['search_volume'] ?? ($it['metrics']['search_volume'] ?? null));
                $cpc = $it['cpc'] 
                    ?? ($it['keyword_info']['cpc'] ?? ($it['metrics']['cpc'] ?? null));
                if (!$q || !is_numeric($sv)) continue;

                $rows[] = [
                    'query' => $q,
                    'sv'    => (int)$sv,
                    'cpc'   => is_numeric($cpc) ? round((float)$cpc, 2) : null,
                    'href'  => 'https://www.google.com/search?q=' . urlencode($q),
                ];
            }

            // Sort by SV desc
            usort($rows, fn($a,$b) => $b['sv'] <=> $a['sv']);

            Log::info('[DFS] keywords_for_keywords mapped', [
                'count' => count($rows),
                'top'   => $rows[0] ?? null,
            ]);

            return $rows;
        } catch (\Throwable $e) {
            Log::error('[DFS] keywords_for_keywords exception', ['e' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * DataForSEO Labs: related_questions (optional)
     * Returns [{query, sv?, href}]
     */
    public function dfsRelatedQuestions(string $keyword, string $country): ?array
    {
        $body = [[
            'keyword'       => $keyword,
            'location_code' => $this->getLocationCode($country),
            'language_code' => 'en',
            'limit'         => 200,
        ]];

        Log::info('[DFS-Labs] related_questions request', [
            'endpoint' => 'dataforseo_labs/google/related_questions/live',
            'keyword'  => $keyword,
            'country'  => $country,
        ]);

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/dataforseo_labs/google/related_questions/live', $body);

            if (!$resp->successful()) {
                Log::warning('[DFS-Labs] related_questions not available', ['status' => $resp->status()]);
                return null; // fallback will kick in
            }

            $raw = $resp->json();

            Log::info('[DFS-Labs] related_questions response', [
                'status'      => $resp->status(),
                'successful'  => $resp->successful(),
                'task_count'  => isset($raw['tasks']) ? count($raw['tasks']) : 0,
                'has_result'  => isset($raw['tasks'][0]['result'][0]),
                'items_count' => isset($raw['tasks'][0]['result'][0]['items']) && is_array($raw['tasks'][0]['result'][0]['items'])
                    ? count($raw['tasks'][0]['result'][0]['items'])
                    : 0,
                'first_item'  => $raw['tasks'][0]['result'][0]['items'][0] ?? null,
            ]);

            $items = $resp->json()['tasks'][0]['result'][0]['items'] ?? null;
            if (!is_array($items)) return null;

            $rows = [];
            foreach ($items as $it) {
                $q = $it['keyword'] ?? ($it['keyword_data']['keyword'] ?? null);
                $sv = $it['search_volume'] ?? ($it['metrics']['search_volume'] ?? null);
                if (!$q) continue;

                $rows[] = [
                    'query' => $q,
                    'sv'    => is_numeric($sv) ? (int)$sv : null,
                    'href'  => 'https://www.google.com/search?q=' . urlencode($q),
                ];
            }
            Log::info('[DFS-Labs] related_questions mapped', ['count' => count($rows)]);
            return $rows;
        } catch (\Throwable $e) {
            Log::warning('[DFS-Labs] related_questions exception (will fallback)', ['e' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Split “variations” vs “related” using token containment.
     * Variations ≈ contains all important seed tokens.
     */
    public function splitVariationsVsRelated(string $seed, array $rows): array
    {
        $seedCore = $this->coreTokens($seed) ?: $this->importantTokens($seed);
        $variations = [];
        $related    = [];

        foreach ($rows as $r) {
            $toks = $this->importantTokens($r['query']);
            if ($this->containsAll($toks, $seedCore)) $variations[] = $r;
            else $related[] = $r;
        }
        return [$variations, $related];
    }


    public function importantTokens(string $s): array
    {
        $s = mb_strtolower($s);
        $s = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $s);
        $t = preg_split('/\s+/', trim($s)) ?: [];
        $stop = ['the','a','an','to','for','of','and','or','in','on','with','near','me','my','your'];
        $t = array_values(array_diff($t, $stop));
        return $t;
    }

    public function containsAll(array $candidate, array $needles): bool
    {
        $set = array_flip($candidate);
        foreach ($needles as $n) if (!isset($set[$n])) return false;
        return true;
    }

    public function looksLikeQuestion(string $q): bool
    {
        return (bool) preg_match('/^(who|what|how|where|why|when|which|can|do|does|is|are)\b/i', $q);
    }

    public function fmtCompact(int $n): string
    {
        if ($n >= 1000000) return round($n/1000000, 1) . 'M';
        if ($n >= 1000)    return round($n/1000, 1) . 'K';
        return (string) $n;
    }

    public function isGeoToken(string $t): bool {
        static $states2 = ['al','ak','az','ar','ca','co','ct','de','fl','ga','hi','id','il','in','ia','ks','ky','la','me','md','ma','mi','mn','ms','mo','mt','ne','nv','nh','nj','nm','ny','nc','nd','oh','ok','or','pa','ri','sc','sd','tn','tx','ut','vt','va','wa','wv','wi','wy','dc'];
        static $stateNames = ['alabama','alaska','arizona','arkansas','california','colorado','connecticut','delaware','florida','georgia','hawaii','idaho','illinois','indiana','iowa','kansas','kentucky','louisiana','maine','maryland','massachusetts','michigan','minnesota','mississippi','missouri','montana','nebraska','nevada','new','hampshire','new','jersey','new','mexico','new','york','north','carolina','north','dakota','ohio','oklahoma','oregon','pennsylvania','rhode','island','south','carolina','south','dakota','tennessee','texas','utah','vermont','virginia','washington','west','virginia','wisconsin','wyoming','district','of','columbia'];
        $t = mb_strtolower($t);
        return in_array($t, $states2, true) || in_array($t, $stateNames, true);
    }
    public function coreTokens(string $s): array {
        return array_values(array_filter($this->importantTokens($s), fn($w) => !$this->isGeoToken($w)));
    }

    public function dfsRelatedKeywords(string $keyword, string $country): ?array
    {
        // Labs expects singular "keyword" (string). Either language_code or language_name works.
        $body = [[
            'keyword'       => $keyword,
            'location_code' => $this->getLocationCode($country),
            'language_name' => 'English',
            'limit'         => 200,
        
        ]];

        Log::info('[DFS-Labs] related_keywords request', [
            'endpoint' => 'dataforseo_labs/google/related_keywords/live',
            'keyword'  => $keyword,
            'country'  => $country,
        ]);

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/dataforseo_labs/google/related_keywords/live', $body);

            if (!$resp->successful()) {
                Log::warning('[DFS-Labs] related_keywords not available', [
                    'status' => $resp->status(),
                    'json'   => $resp->json(),
                ]);
                return null;
            }

            $raw   = $resp->json();
            $items = $raw['tasks'][0]['result'][0]['items'] ?? null;

            // Some Labs endpoints occasionally return flat arrays; be defensive:
            if (!is_array($items)) {
                $flat = $raw['tasks'][0]['result'][0] ?? null;
                if (is_array($flat) && isset($flat[0]['keyword_data'])) {
                    $items = $flat;
                }
            }
            if (!is_array($items)) return null;

            $rows = [];
            foreach ($items as $it) {
                // Keyword
                $q = $it['keyword']
                    ?? ($it['keyword_data']['keyword'] ?? null);

                // Volume (prefer Labs location)
                $sv = $it['search_volume']
                    ?? ($it['metrics']['search_volume'] ?? null)
                    ?? ($it['keyword_data']['keyword_info']['search_volume'] ?? null);

                // CPC
                $cpc = $it['cpc']
                    ?? ($it['metrics']['cpc'] ?? null)
                    ?? ($it['keyword_data']['keyword_info']['cpc'] ?? null);

                if (!$q) continue;

                // Accept rows even if sv is missing; treat as 0 so UI can still show them
                $svNum = is_numeric($sv) ? (int)$sv : 0;

                $rows[] = [
                    'query' => $q,
                    'sv'    => $svNum,
                    'cpc'   => is_numeric($cpc) ? round((float)$cpc, 2) : null,
                    'href'  => 'https://www.google.com/search?q=' . urlencode($q),
                ];
            }

            // De-dupe & sort
            $uniq = [];
            foreach ($rows as $r) $uniq[mb_strtolower($r['query'])] = $r;
            $rows = array_values($uniq);
            usort($rows, fn($a,$b) => ($b['sv'] <=> $a['sv']) ?: strcmp($a['query'], $b['query']));

            Log::info('[DFS-Labs] related_keywords mapped', ['count' => count($rows)]);
            return $rows;
        } catch (\Throwable $e) {
            Log::error('[DFS-Labs] related_keywords exception', ['e' => $e->getMessage()]);
            return null;
        }
    }


    public function dfsPaaQuestions(string $keyword, string $country): ?array
    {
        $body = [[
            'keyword'       => $keyword,
            'location_code' => $this->getLocationCode($country),
            'language_code' => 'en',
            'device'        => 'desktop',
            'os'            => 'windows',
            'se_domain'     => $this->googleDomainForCountry($country),
        ]];

        Log::info('[DFS] PAA request', ['endpoint' => 'serp/google/organic/live/advanced', 'keyword' => $keyword, 'country' => $country]);

        try {
            $resp = Http::timeout(25)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', $body);

            if (!$resp->successful()) return null;

            $items = $resp->json()['tasks'][0]['result'][0]['items'] ?? null;
            if (!is_array($items)) return null;

            $out = [];
            foreach ($items as $it) {
                $type = $it['type'] ?? ($it['serp_item_type'] ?? '');
                if ($type === 'people_also_ask' && !empty($it['items']) && is_array($it['items'])) {
                    foreach ($it['items'] as $qa) {
                        $q = $qa['title'] ?? $qa['question'] ?? null;
                        if (!$q) continue;
                        $out[] = ['query' => $q, 'sv' => null, 'href' => 'https://www.google.com/search?q=' . urlencode($q)];
                    }
                }
            }
            // de-dupe
            $uniq = [];
            foreach ($out as $r) $uniq[mb_strtolower($r['query'])] = $r;
            $rows = array_values($uniq);

            Log::info('[DFS] PAA mapped', ['count' => count($rows)]);
            return $rows;
        } catch (\Throwable $e) {
            Log::error('[DFS] PAA exception', ['e' => $e->getMessage()]);
            return null;
        }
    }

    public function buildCompetition(array $items, string $keyword, ?int $searchVolume, ?float $cpc): array
    {
        $kw = mb_strtolower(trim($keyword));
        $isIn = fn($hay) => $hay !== null && mb_stripos(mb_strtolower($hay), $kw) !== false;

        $hosts = [];
        $homepages = 0;
        $govEdu   = 0;
        $kwInTitle = 0;
        $kwInUrl   = 0;

        foreach ($items as $it) {
            $url   = $it['url'] ?? '';
            $title = $it['title'] ?? '';
            $host  = $it['host'] ?? null;

            if ($host) {
                $hosts[] = $host;
                // homepage-ish if path is root or very short
                $path = parse_url($url, PHP_URL_PATH) ?? '/';
                if ($path === '/' || $path === '' || strlen($path) <= 1) $homepages++;
                // .gov / .edu
                if (preg_match('/\.(gov|edu)(?:$|\/)/i', $host)) $govEdu++;
            }

            if ($isIn($title)) $kwInTitle++;
            if ($isIn($url))   $kwInUrl++;
        }

        $uniqueDomains = count(array_unique($hosts));
        $total         = max(1, count($items));
        $domainDiversity = (int) round(($uniqueDomains / $total) * 100);

        // Estimate monthly clicks & “worth” (simple, conservative model)
        // Use rank-1 CTR ~ 28% (tune as you like)
        $ctr = 0.28;
        $sv  = is_numeric($searchVolume) ? (int)$searchVolume : null;
        $estClicks = $sv ? (int) round($sv * $ctr) : null;
        $worth = ($estClicks !== null && is_numeric($cpc)) ? (int) round($estClicks * max(0, (float)$cpc)) : null;

        // Social presence (mark active if any of these hosts appear)
        $present = array_flip(array_map('mb_strtolower', $hosts));
        $has = function(string $needle) use ($present) {
            foreach ($present as $h => $_) if (str_contains($h, $needle)) return true;
            return false;
        };

        $social = [
            [ 'name'=>'Wikipedia', 'slug'=>'wikipedia', 'active'=>$has('wikipedia.org') ],
            [ 'name'=>'Facebook',  'slug'=>'facebook',  'active'=>$has('facebook.com')  ],
            [ 'name'=>'Twitter',   'slug'=>'twitter',   'active'=>$has('twitter.com')   ],
            [ 'name'=>'YouTube',   'slug'=>'youtube',   'active'=>$has('youtube.com')   ],
            [ 'name'=>'Pinterest', 'slug'=>'pinterest', 'active'=>$has('pinterest.')    ],
            [ 'name'=>'Tumblr',    'slug'=>'tumblr',    'active'=>$has('tumblr.com')    ],
            [ 'name'=>'LinkedIn',  'slug'=>'linkedin',  'active'=>$has('linkedin.com')  ],
        ];

        // Live SVG URLs (brand colors) via cdn.simpleicons.org
        foreach ($social as &$s) {
            $colors = [
                'wikipedia' => null,         // monochrome
                'facebook'  => '1877F2',
                'twitter'   => '1DA1F2',
                'youtube'   => 'FF0000',
                'pinterest' => 'E60023',
                'tumblr'    => '36465D',
                'linkedin'  => '0A66C2',
            ];
            $hex = $colors[$s['slug']] ?? null;
            $s['icon'] = $hex
                ? "https://cdn.simpleicons.org/{$s['slug']}/{$hex}"
                : "https://cdn.simpleicons.org/{$s['slug']}";
        }
        unset($s);

        // Compose
        return [
            'homepages'       => $homepages,
            'govEduCount'     => $govEdu,

            'monthlyClicks'   => $estClicks,               // e.g. 49000
            'worthUsd'        => $worth,                   // e.g. 40000
            'positionText'    => 'For Position 1',        // keep static or make dynamic if you compute ranks

            'keywordsInTitle' => $kwInTitle,
            'keywordsInUrl'   => $kwInUrl,

            'domainDiversity' => $domainDiversity,
            'social'          => $social,
        ];
    }

    public function buildSerpTrendOneShot(array $items, int $months = 12, int $lines = 6): array
    {
       
        $organic = array_values(array_filter($items, fn($i) => ($i['type'] ?? '') === 'organic'));
        usort($organic, fn($a,$b) => ($a['rank'] ?? 9999) <=> ($b['rank'] ?? 9999));
        $top = array_slice($organic, 0, $lines);

        // 2) month scaffold
        $now = now()->startOfMonth();
        $monthsKeys = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthsKeys[] = $now->copy()->subMonths($i)->format('Y-m-01');
        }
        $currentKey = $now->format('Y-m-01');
        $prevKey    = $now->copy()->subMonth()->format('Y-m-01');

        // 3) build series (ensure >= 2 points)
        $palette = ['#8b5cf6','#f97316','#3b82f6','#14b8a6','#2563eb','#a3e635'];
        $record = [];

        foreach ($top as $idx => $row) {
            $rank = isset($row['rank']) && $row['rank'] > 0 ? (int)$row['rank'] : null;
            $data = [];
            foreach ($monthsKeys as $k) {
                $y = null;
                if ($k === $currentKey) $y = $rank;
                if ($k === $prevKey)    $y = $rank; // <— duplicate to make a short flat line
                $data[] = ['x' => $k, 'y' => $y];
            }
            $label = $row['host'] ?? ($row['title'] ?? 'competitor');
            $record[] = ['label'=>$label, 'color'=>$palette[$idx % count($palette)], 'data'=>$data];
        }

        return [
            'id'     => 'serp-multi-line',
            'type'   => 'line',
            'name'   => 'SERP Position Trend',
            'record' => $record,
        ];
    }

    /**
     * Build historical organic search results chart with horizontal lines
     * Similar to the second image showing domains at consistent ranks over time
     */
    public function buildHistoricalOrganicSearchResults(array $items, int $months = 12, int $lines = 6): array
    {
        $organic = array_values(array_filter($items, fn($i) => ($i['type'] ?? '') === 'organic'));
        usort($organic, fn($a,$b) => ($a['rank'] ?? 9999) <=> ($b['rank'] ?? 9999));
        $top = array_slice($organic, 0, $lines);

        // Generate month scaffold for the past 12 months
        $now = now()->startOfMonth();
        $monthsKeys = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthsKeys[] = $now->copy()->subMonths($i)->format('Y-m-01');
        }

        // Color palette for different domains
        $palette = ['#8b5cf6','#f97316','#3b82f6','#14b8a6','#2563eb','#a3e635','#ef4444','#f59e0b','#10b981','#6366f1'];
        $record = [];

        foreach ($top as $idx => $row) {
            $rank = isset($row['rank']) && $row['rank'] > 0 ? (int)$row['rank'] : null;
            if (!$rank) continue;

            // Create horizontal line data - same rank for all months
            $data = [];
            foreach ($monthsKeys as $monthKey) {
                $data[] = ['x' => $monthKey, 'y' => $rank];
            }

            $label = $row['host'] ?? ($row['title'] ?? 'competitor');
            $record[] = [
                'label' => $label,
                'color' => $palette[$idx % count($palette)],
                'data' => $data
            ];
        }

        return [
            'id'     => 'historical-organic-search-results',
            'type'   => 'line',
            'name'   => 'Historical Organic Search Results',
            'record' => $record,
        ];
    }

    public function buildSerpOverview(array $items, string $keyword = null, int $searchVolume = null): array
    {
        $organic = array_values(array_filter($items, fn($i) => ($i['type'] ?? '') === 'organic' && !empty($i['url'])));
        usort($organic, fn($a,$b) => ($a['rank'] ?? 999999) <=> ($b['rank'] ?? 999999));

        // Extract domains from URLs for batch domain metrics lookup
        $domains = [];
        foreach ($organic as $it) {
            if (!empty($it['url'])) {
                $host = parse_url($it['url'], PHP_URL_HOST);
                if ($host) {
                    // Remove www. prefix
                    $domain = preg_replace('/^www\./', '', $host);
                    $domains[] = $domain;
                }
            }
        }

        // Fetch domain metrics for all unique domains
        $domainMetrics = $this->getDomainMetricsBatch(array_unique($domains));

        $rows = [];
        foreach ($organic as $i => $it) {
            $host = parse_url($it['url'] ?? '', PHP_URL_HOST);
            $domain = $host ? preg_replace('/^www\./', '', $host) : null;
            $metrics = $domain ? ($domainMetrics[$domain] ?? []) : [];
            
            // No traffic calculation - only use real data from APIs
            $position = (int)($it['rank'] ?? ($i + 1));
            $trafficEstimate = null;

            $rows[] = [
                'pos'         => $position,
                'title'       => $it['title'] ?? ($it['host'] ?? $it['url']),
                'url'         => $it['url'] ?? null,
                'dr'          => isset($metrics['dr']) && is_numeric($metrics['dr']) ? (int)$metrics['dr'] : null,
                'da'          => isset($metrics['da']) && is_numeric($metrics['da']) ? (int)$metrics['da'] : null,
                'backlinks'   => isset($metrics['backlinks']) && is_numeric($metrics['backlinks']) ? (int)$metrics['backlinks'] : null,
                'refDomains'  => isset($metrics['refDomains']) && is_numeric($metrics['refDomains']) ? (int)$metrics['refDomains'] : null,
                'traffic'     => $trafficEstimate,
                'highlight'   => false,
            ];
        }
        return $rows;
    }


    /**
     * Fetch domain metrics for multiple domains using DataForSEO API and SEO Review Tools
     */
    private function getDomainMetricsBatch(array $domains): array
    {
        if (empty($domains)) {
            return [];
        }

        $login = (string) config('services.dataforseo.login');
        $password = (string) config('services.dataforseo.password');

        if (!$login || !$password) {
            Log::warning('DataForSEO credentials not configured for domain metrics');
            return [];
        }

        $results = [];
        $batchSize = 3; // Smaller batch size to avoid rate limits
        $domainsBatches = array_chunk($domains, $batchSize);

        foreach ($domainsBatches as $batch) {
            try {
                // Step 1: Get Domain Rating (DR) on 0-100 scale using bulk_ranks
                $bulkRanksPayload = [
                    [
                        'targets' => $batch,
                        'rank_scale' => 'one_hundred' // Returns rank on 0-100 scale (like Ahrefs DR)
                    ]
                ];

                Log::info('Fetching domain ratings (DR)', [
                    'domains' => $batch,
                    'endpoint' => 'v3/backlinks/bulk_ranks/live'
                ]);

                $bulkRanksResponse = Http::withBasicAuth($login, $password)
                    ->timeout(30)
                    ->post('https://api.dataforseo.com/v3/backlinks/bulk_ranks/live', $bulkRanksPayload);

                // Step 2: Get Backlinks, Referring Domains, and other metrics using summary
                $summaryPayload = [];
                foreach ($batch as $domain) {
                    $summaryPayload[] = [
                        'target' => $domain,
                    ];
                }

                Log::info('Fetching backlinks and referring domains', [
                    'domains' => $batch,
                    'endpoint' => 'v3/backlinks/summary/live'
                ]);

                $summaryResponse = Http::withBasicAuth($login, $password)
                    ->timeout(30)
                    ->post('https://api.dataforseo.com/v3/backlinks/summary/live', $summaryPayload);

                // Process bulk_ranks response for DR
                $drData = [];
                if ($bulkRanksResponse->successful()) {
                    $data = $bulkRanksResponse->json();
                    if (isset($data['tasks']) && is_array($data['tasks'])) {
                        foreach ($data['tasks'] as $task) {
                            if (isset($task['result']) && is_array($task['result']) && !empty($task['result'])) {
                                foreach ($task['result'] as $resultItem) {
                                    if (isset($resultItem['items']) && is_array($resultItem['items'])) {
                                        foreach ($resultItem['items'] as $domainData) {
                                            $target = $domainData['target'] ?? null;
                                            $domainRank = $domainData['rank'] ?? null;
                                            
                                            // Extract domain from URL
                                            $domain = $target;
                                            if ($target) {
                                                $domain = parse_url($target, PHP_URL_HOST) ?: $target;
                                                $domain = preg_replace('/^www\./', '', $domain);
                                            }
                                            
                                            if ($domain) {
                                                $drData[$domain] = is_numeric($domainRank) ? (int)$domainRank : null;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                // Process summary response for backlinks and referring domains
                if ($summaryResponse->successful()) {
                    $data = $summaryResponse->json();
                    
                    Log::info('Domain metrics summary response', [
                        'domains' => $batch,
                        'tasks_count' => isset($data['tasks']) ? count($data['tasks']) : 0
                    ]);
                    
                    if (isset($data['tasks']) && is_array($data['tasks'])) {
                        foreach ($data['tasks'] as $index => $task) {
                            if (isset($task['result']) && is_array($task['result']) && !empty($task['result'])) {
                                $domainData = $task['result'][0] ?? null;
                                $targetDomain = $batch[$index] ?? null;
                                
                                // Extract clean domain
                                $domain = $targetDomain;
                                if ($targetDomain) {
                                    $domain = parse_url($targetDomain, PHP_URL_HOST) ?: $targetDomain;
                                    $domain = preg_replace('/^www\./', '', $domain);
                                }
                                
                                if ($domain && $domainData) {
                                    // Convert DataForSEO rank (0-1000) to DA-like score (0-100)
                                    $dataForSeoRank = $domainData['rank'] ?? null;
                                    $daScore = null;
                                    if (is_numeric($dataForSeoRank)) {
                                        // Convert 0-1000 scale to 0-100 scale
                                        $daScore = min(100, round($dataForSeoRank / 10));
                                    }
                                    
                                    Log::info('Processing domain summary metrics', [
                                        'domain' => $domain,
                                        'dataforseo_rank' => $dataForSeoRank,
                                        'calculated_da' => $daScore,
                                        'backlinks' => $domainData['backlinks'] ?? null,
                                        'referring_domains' => $domainData['referring_domains'] ?? null,
                                        'data_keys' => array_keys($domainData)
                                    ]);
                                    
                                    $results[$domain] = [
                                        'dr' => $drData[$domain] ?? null, // From bulk_ranks (0-100 scale)
                                        'da' => $daScore, // Domain Authority approximation from DataForSEO rank
                                        'backlinks' => isset($domainData['backlinks']) && is_numeric($domainData['backlinks']) ? (int)$domainData['backlinks'] : null,
                                        'refDomains' => isset($domainData['referring_domains']) && is_numeric($domainData['referring_domains']) ? (int)$domainData['referring_domains'] : null,
                                        'traffic' => null, // Organic traffic - not available in these endpoints
                                    ];
                                }
                            } else {
                                Log::warning('No result data for domain', [
                                    'domain' => $batch[$index] ?? 'unknown',
                                    'task_status' => $task['status_code'] ?? 'unknown',
                                    'task_message' => $task['status_message'] ?? 'unknown'
                                ]);
                            }
                        }
                    }
                } else {
                    Log::warning('Domain summary API request failed', [
                        'status' => $summaryResponse->status(),
                        'domains' => $batch,
                        'response' => $summaryResponse->json()
                    ]);
                }

                // Small delay between batches to respect rate limits
                if (count($domainsBatches) > 1) {
                    usleep(1000000); // 1 second delay
                }

            } catch (\Throwable $e) {
                Log::error('Domain metrics batch error', [
                    'domains' => $batch,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        // Fetch Domain Authority from SEO Review Tools
        $daResults = $this->getDomainAuthorityFromSRT($domains);
        
        // Merge DA results with existing results
        foreach ($daResults as $domain => $daScore) {
            if (isset($results[$domain])) {
                $results[$domain]['da'] = $daScore;
            } else {
                // If domain wasn't found in DataForSEO results, create entry with just DA
                $results[$domain] = [
                    'dr' => null,
                    'da' => $daScore,
                    'backlinks' => null,
                    'refDomains' => null,
                    'traffic' => null,
                ];
            }
        }

        Log::info('Domain metrics batch completed', [
            'requested_domains' => count($domains),
            'successful_domains' => count($results),
            'da_successful' => count($daResults),
            'results' => $results
        ]);

        return $results;
    }

    /**
     * Fetch Domain Authority (DA) from SEO Review Tools API
     */
    private function getDomainAuthorityFromSRT(array $domains): array
    {
        if (empty($domains) || !$this->hasSrtKey()) {
            return [];
        }

        $results = [];
        $apiKey = $this->seoReviewToolApiKey;

        Log::info('Fetching Domain Authority from SEO Review Tools', [
            'domains_count' => count($domains),
            'api_key_configured' => !empty($apiKey)
        ]);

        foreach ($domains as $domain) {
            try {
                $url = "https://{$domain}";
                $apiUrl = "https://api.seoreviewtools.com/authority-score/?url={$url}&metrics=da&key={$apiKey}";

                Log::info('SRT DA API request', [
                    'domain' => $domain,
                    'url' => $url
                ]);

                $response = Http::timeout(20)->get($apiUrl);
                $data = $response->json();

                Log::info('SRT DA API response', [
                    'domain' => $domain,
                    'status' => $response->status(),
                    'successful' => $response->successful(),
                    'response_data' => $data
                ]);

                if ($response->successful() && isset($data['status']) && $data['status'] === 'ok') {
                    $daData = $data['data']['data'][0] ?? null;
                    if ($daData && isset($daData['Domain Authority Score'])) {
                        $results[$domain] = (int) $daData['Domain Authority Score'];
                        Log::info('SRT DA fetched successfully', [
                            'domain' => $domain,
                            'da_score' => $results[$domain]
                        ]);
                    }
                } else {
                    Log::warning('SRT DA API failed', [
                        'domain' => $domain,
                        'status' => $response->status(),
                        'error' => $data['error message'] ?? 'Unknown error'
                    ]);
                }

                // Small delay to respect rate limits
                usleep(500000); // 0.5 second delay

            } catch (\Throwable $e) {
                Log::error('SRT DA API exception', [
                    'domain' => $domain,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('SRT DA batch completed', [
            'requested_domains' => count($domains),
            'successful_domains' => count($results),
            'results' => $results
        ]);

        return $results;
    }


    /**
     * DataForSEO SERP — Google Ads Advertisers (by keyword)
     * Docs: /v3/serp/google/ads_advertisers/live/advanced
     */
    private function getDataForSeoAdsCompetitors(string $keyword, string $country): ?array
    {
        try {
            $locationCode = $this->getLocationCode($country);

            $body = [[
                'keyword'        => $keyword,
                // Either location_code or location_name is fine per docs
                'location_code'  => $locationCode ?: null,
                'location_name'  => $locationCode ? null : strtoupper($country),
                'language_code'  => 'en',
                'device'         => 'desktop', // Add device parameter
                'os'             => 'windows', // Add OS parameter
                // you can add 'se_domain' if you need a specific Google ccTLD
            ]];

            Log::info('DFS Ads advertisers API request', [
                'keyword' => $keyword,
                'country' => $country,
                'location_code' => $locationCode,
                'body' => $body
            ]);

            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/serp/google/ads_advertisers/live/advanced', $body);

            if (!$resp->successful()) {
                Log::warning('DFS Ads advertisers failed', [
                    'status' => $resp->status(),
                    'keyword' => $keyword,
                    'country' => $country,
                    'response' => $resp->json(),
                ]);
                return null; // hard failure
            }

            $json  = $resp->json();
            
            // Enhanced logging to understand the response structure
            Log::info('DFS Ads advertisers API response', [
                'keyword' => $keyword,
                'country' => $country,
                'response_structure' => array_keys($json),
                'has_tasks' => isset($json['tasks']),
                'tasks_count' => isset($json['tasks']) ? count($json['tasks']) : 0,
            ]);

            $items = $json['tasks'][0]['result'][0]['items'] ?? [];

            Log::info('DFS Ads advertisers ok', [
                'keyword' => $keyword,
                'country' => $country,
                'count'   => is_array($items) ? count($items) : 0,
                'items_preview' => is_array($items) && !empty($items) ? array_slice($items, 0, 2) : 'No items',
            ]);

            if (!is_array($items) || empty($items)) {
                Log::info('No ads found for keyword', [
                    'keyword' => $keyword,
                    'country' => $country,
                    'reason' => 'No active advertisers or keyword restricted by Google Ads policies'
                ]);
                return []; // valid call but nothing found
            }

            // Normalize for your UI (budget not provided here; leave as $0)
            $out = [];
            foreach ($items as $it) {
                $type = $it['type'] ?? '';
                if (!in_array($type, ['ads_advertiser', 'ads_domain', 'ads_multi_account_advertiser'])) {
                    continue;
                }

                // best available label/domain
                $title  = $it['title']    ?? null;        // advertiser name
                $domain = $it['domain']   ?? null;        // when type=ads_domain
                $label  = $domain ?: $title;
                if (!$label) continue;

                $approx = $it['approx_ads_count'] ?? null;
                $verified = $it['verified'] ?? null;

                // No historical data - only use real data from APIs
                $historicalData = [];
                
                // Create full URL from domain
                $url = null;
                if ($domain) {
                    // Ensure domain has protocol
                    $url = (str_starts_with($domain, 'http://') || str_starts_with($domain, 'https://')) 
                        ? $domain 
                        : 'https://' . $domain;
                }
                
                $out[] = [
                    'domain'    => $label,
                    'url'       => $url, // Full URL for linking
                    'ads'       => is_numeric($approx) ? (int)$approx : 0,
                    'verified'  => $verified === true,
                    'type'      => $type,
                    // Only include real data from APIs
                ];
            }

            Log::info('DFS Ads advertisers processed', [
                'keyword' => $keyword,
                'country' => $country,
                'processed_count' => count($out),
                'advertisers' => array_column($out, 'domain')
            ]);

            return $out;
        } catch (\Throwable $e) {
            Log::error('DFS Ads advertisers exception', [
                'error' => $e->getMessage(),
                'keyword' => $keyword,
                'country' => $country,
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }


    


    /**
     * Get current ads from SERP using DataForSEO
     * Returns actual ad listings with titles, URLs, descriptions, etc.
     */
    private function getCurrentAdsFromSerp(string $keyword, string $country): ?array
    {
        try {
            $body = [[
                'keyword'       => $keyword,
                'location_code' => $this->getLocationCode($country),
                'language_code' => 'en',
                'device'        => 'desktop',
                'os'            => 'windows',
                'se_domain'     => $this->googleDomainForCountry($country),
            ]];

            Log::info('DFS Current Ads API request', [
                'keyword' => $keyword,
                'country' => $country,
                'endpoint' => 'v3/serp/google/organic/live/advanced'
            ]);

            $resp = Http::timeout(25)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', $body);

            if (!$resp->successful()) {
                Log::warning('DFS Current Ads failed', [
                    'status' => $resp->status(),
                    'keyword' => $keyword,
                    'country' => $country
                ]);
                return null;
            }

            $data = $resp->json();
            $items = $data['tasks'][0]['result'][0]['items'] ?? [];

            if (!is_array($items) || empty($items)) {
                Log::info('No SERP items found for current ads', [
                    'keyword' => $keyword,
                    'country' => $country
                ]);
                return null;
            }

            // Extract ads from SERP items
            $ads = [];
            foreach ($items as $item) {
                $type = $item['type'] ?? ($item['serp_item_type'] ?? '');
                
                // Look for ad types
                if (in_array($type, ['ads', 'ad', 'paid', 'sponsored', 'shopping', 'shopping_paid'])) {
                    $ad = $this->extractAdData($item);
                    if ($ad) {
                        $ads[] = $ad;
                    }
                }
            }

            // Only return real ads, no sample data

            Log::info('Current ads extracted', [
                'keyword' => $keyword,
                'country' => $country,
                'ads_count' => count($ads)
            ]);

            return $ads;

        } catch (\Throwable $e) {
            Log::error('DFS Current Ads exception', [
                'error' => $e->getMessage(),
                'keyword' => $keyword,
                'country' => $country
            ]);
            return null;
        }
    }

    /**
     * Extract ad data from SERP item
     */
    private function extractAdData(array $item): ?array
    {
        $title = $item['title'] ?? null;
        $url = $item['url'] ?? null;
        $description = $item['description'] ?? $item['snippet'] ?? null;
        
        if (!$title || !$url) {
            return null;
        }

        // Extract domain for favicon
        $domain = parse_url($url, PHP_URL_HOST);
        $domain = $domain ? preg_replace('/^www\./', '', $domain) : 'unknown.com';

        return [
            'title' => $title,
            'url' => $url,
            'description' => $description ?: $title,
            'domain' => $domain,
            'favicon' => "https://www.google.com/s2/favicons?domain={$domain}",
            'source' => $this->getSourceName($domain)
            // Only include real data from APIs - no generated dates
        ];
    }


    /**
     * Get source name from domain
     */
    private function getSourceName(string $domain): string
    {
        $domain = strtolower($domain);
        
        $mapping = [
            'forbes.com' => 'Forbes',
            'fidelity.com' => 'Fidelity',
            'bestmoney.com' => 'Best Money',
            'progressive.com' => 'Progressive',
            'geico.com' => 'GEICO',
            'statefarm.com' => 'State Farm',
            'allstate.com' => 'Allstate'
        ];

        return $mapping[$domain] ?? ucfirst(explode('.', $domain)[0]);
    }

    /**
     * Get Google Ads buy recommendations based on keyword
     * Only returns real data from DataForSEO API, no sample data fallback
     */
    private function getGoogleAdsBuyRecommendations(string $keyword, string $country): array
    {
        try {
            // Only get real data from DataForSEO
            return $this->getRealBuyRecommendations($keyword, $country);
        } catch (\Throwable $e) {
            Log::error('Google Ads buy recommendations error', [
                'error' => $e->getMessage(),
                'keyword' => $keyword,
                'country' => $country
            ]);
            return [];
        }
    }

    /**
     * Get real buy recommendations from DataForSEO
     */
    private function getRealBuyRecommendations(string $keyword, string $country): array
    {
        try {
            $body = [[
                'keywords'        => [$keyword],
                'location_code'   => $this->getLocationCode($country),
                'language_code'   => 'en',
                'include_serp_info' => false,
                'limit'           => 20,
            ]];

            $resp = Http::timeout(30)
                ->withBasicAuth($this->dataForSeoLogin, $this->dataForSeoPassword)
                ->post('https://api.dataforseo.com/v3/keywords_data/google_ads/keywords_for_keywords/live', $body);

            if (!$resp->successful()) {
                return [];
            }

            $data = $resp->json();
            $items = $data['tasks'][0]['result'][0]['items'] ?? [];

            if (empty($items)) {
                return [];
            }

            $recommendations = [];
            foreach (array_slice($items, 0, 10) as $item) {
                $keywordText = $item['keyword'] ?? null;
                $searchVolume = $item['search_volume'] ?? 0;
                $cpc = $item['cpc'] ?? 0;

                if (!$keywordText) continue;

                $recommendations[] = [
                    'keyword' => $keywordText,
                    'monthly_search_volume' => $this->formatSearchVolume($searchVolume),
                    'cpc' => '$' . number_format($cpc),
                    // Only include data that comes from real APIs
                ];
            }

            return $recommendations;

        } catch (\Throwable $e) {
            Log::error('Real buy recommendations error', [
                'error' => $e->getMessage(),
                'keyword' => $keyword
            ]);
            return [];
        }
    }



    /**
     * Format search volume for display
     */
    private function formatSearchVolume(int $volume): string
    {
        if ($volume >= 1000) {
            return number_format($volume / 1000, 1) . 'K';
        }
        return (string) $volume;
    }

}
