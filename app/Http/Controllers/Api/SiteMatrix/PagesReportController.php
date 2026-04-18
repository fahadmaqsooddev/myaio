<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Models\PagesReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PagesReportController extends Controller
{
    /**
     * POST /api/site_metrics/pages
     *
     * Body:
     * {
     *   "domain": "podium.com",
     *   "location_code": 2840,
     *   "language_name": "English",
     *   "limit": 50,
     *
     *   // --- organic enrichment (optional) ---
     *   "include_keywords_detail": false,
     *   "intent_pages": 10,
     *   "keywords_per_page": 200,
     *
     *   // --- paid enrichment (optional) ---
     *   "include_paid_keywords_detail": false,
     *   "paid_intent_pages": 10,
     *   "paid_keywords_per_page": 200,
     *   "include_paid_ads_keywords": false,
     *   "ads_keywords_per_page": 50,
     *
     *   // --- thresholds (optional) ---
     *   "min_etv": 0,
     *   "min_keywords": 0,
     *
     *   // --- debug switches (optional) ---
     *   "debug": false
     * }
     */

    private int $ttlMinutes = 60 * 24 * 7;

    public function pages(Request $req, DataForSeoClient $dfs)
    {   
        $t0 = microtime(true);
        $data = $req->validate([
            'user_id'                       => 'required|integer',
            'domain'                        => 'required|string',
            'location_code'                 => 'integer',
            'language_name'                 => 'string',
            'limit'                         => 'integer|min:1|max:200',

            // organic enrichment
            'include_keywords_detail'       => 'boolean',
            'intent_pages'                  => 'integer|min:1|max:100',
            'keywords_per_page'             => 'integer|min:1|max:1000',

            // paid enrichment
            'include_paid_keywords_detail'  => 'boolean',
            'paid_intent_pages'             => 'integer|min:1|max:100',
            'paid_keywords_per_page'        => 'integer|min:1|max:1000',
            'include_paid_ads_keywords'     => 'boolean',
            'ads_keywords_per_page'         => 'integer|min:1|max:1000',

            // thresholds & debug
            'min_etv'                       => 'numeric|min:0',
            'min_keywords'                  => 'integer|min:0',
            'debug'                         => 'boolean',
            // Optional override to bypass cache on demand:
            'refresh'                       => 'boolean',
        ]);

        // ---------- normalize inputs ----------
        $userid    = $data['user_id'];
        $domain    = strtolower(trim($data['domain']));
        $domain    = preg_replace('~^https?://~i', '', $domain);
        $domain    = explode('/', $domain)[0];
        $brandStem = explode('.', $domain)[0];
        $refresh   = $data['refresh']?? 'false';

        $locationCode = $data['location_code'] ?? 2840;   // US
        $languageName = $data['language_name'] ?? 'English';
        $limit        = $data['limit'] ?? 50;

        $minEtv = array_key_exists('min_etv', $data) ? (float)$data['min_etv'] : null;
        $minKw  = array_key_exists('min_keywords', $data) ? (int)$data['min_keywords'] : null;
        $debug  = (bool)($data['debug'] ?? false);

        // ---------- toggles (single source of truth) ----------
        // Organic
        $includeOrgIntent = (bool)($data['include_keywords_detail'] ?? false);
        $orgIntentPages   = max(1, min((int)($data['intent_pages'] ?? 10), 100));
        $orgKwPerPage     = max(1, min((int)($data['keywords_per_page'] ?? 200), 1000));

        // Paid
        $includePaidKw    = (bool)($data['include_paid_keywords_detail'] ?? false);
        $includePaidAds   = (bool)($data['include_paid_ads_keywords'] ?? false);
        $paidIntentPages  = max(1, min((int)($data['paid_intent_pages'] ?? 10), 100));
        $paidKwPerPage    = max(1, min((int)($data['paid_keywords_per_page'] ?? 200), 1000));
        $adsKwPerPage     = max(1, min((int)($data['ads_keywords_per_page'] ?? 50), 1000));
        



        // ---------------- build a deterministic params hash ----------------
        $requestKey = [
            'user_id' => $userid,
            'domain'  => $domain,
            'loc'     => $locationCode,
            'lang'    => $languageName,
            'limit'   => $limit,

            'minEtv'  => $minEtv,
            'minKw'   => $minKw,

            'org' => [
                'includeIntent' => $includeOrgIntent,
                'intentPages'   => $orgIntentPages,
                'kwPerPage'     => $orgKwPerPage,
            ],
            'paid' => [
                'includePaidKw'  => $includePaidKw,
                'includePaidAds' => $includePaidAds,
                'intentPages'    => $paidIntentPages,
                'kwPerPage'      => $paidKwPerPage,
                'adsKwPerPage'   => $adsKwPerPage,
            ],
            // if you ever add new knobs, include them here to avoid cross-talk
        ];
        $paramsHash = hash('sha256', json_encode($requestKey));


        // ---------------- fetch from DB if fresh and not forcing refresh ----------------
        if (!$refresh) {
            $freshCutoff = Carbon::now()->subMinutes($this->ttlMinutes);
            $cached = PagesReport::where([
                    'user_id'       => $userid,
                    'domain'        => $domain,
                    'location_code' => $locationCode,
                    'language_name' => $languageName,
                    'params_hash'   => $paramsHash,
                    'version'       => 'v1',
                ])
                ->where(function ($q) use ($freshCutoff) {
                    $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>', Carbon::now());
                })
                ->where('fetched_at', '>=', $freshCutoff)
                ->first();

            if ($cached) {
                // Optional: include a header or flag that says “from_cache”
                $resp = $cached->response_json;
                if ($debug) {
                    $resp['_meta'] = [
                        'cache' => 'hit',
                        'id'    => $cached->id,
                        'fetched_at' => $cached->fetched_at?->toIso8601String(),
                    ];
                }
                return response()->json($resp);
            }
        }
        // ---------- 1) relevant pages (split calls) ----------
        // Organic pages
        $orgPayload = [[
            'target'             => $domain,
            'target_type'        => 'domain',
            'include_subdomains' => true,
            'location_code'      => $locationCode,
            'language_name'      => $languageName,
            'order_by'           => ['metrics.organic.etv,desc'],
            'limit'              => $limit,
        ]];
        $orgJson   = $dfs->postRaw('/v3/dataforseo_labs/google/relevant_pages/live', json_encode($orgPayload))->json();
        $orgItems0 = Arr::get($orgJson, 'tasks.0.result.0.items', []);
        $orgItems  = $this->uniqByUrlHighestEtv(is_array($orgItems0) ? $orgItems0 : [], 'organic');

        // Paid pages
        $paidPayload = [[
            'target'             => $domain,
            'target_type'        => 'domain',
            'include_subdomains' => true,
            'location_code'      => $locationCode,
            'language_name'      => $languageName,
            'order_by'           => ['metrics.paid.count,desc', 'metrics.paid.etv,desc'],
            'limit'              => $limit,
            'filters'            => [['metrics.paid.count','>',0]],
        ]];
        $paidJson   = $dfs->postRaw('/v3/dataforseo_labs/google/relevant_pages/live', json_encode($paidPayload))->json();
        $paidItems0 = Arr::get($paidJson, 'tasks.0.result.0.items', []);
        $paidItems  = $this->uniqByUrlHighestEtv(is_array($paidItems0) ? $paidItems0 : [], 'paid');

        // ---------- 2) backlinks summary (union of URLs) ----------
        $orgUrls  = $this->urlsFromItems($orgItems);
        $paidUrls = $this->urlsFromItems($paidItems);
        $bkMap    = $this->fetchBacklinksMap($dfs, array_values(array_unique(array_merge($orgUrls, $paidUrls))));

        // ---------- 3) enrichment ----------
        // 3a) Organic (intent + top keywords)
        $orgIntentMap = [];
        if ($includeOrgIntent && $orgUrls) {
            $urlsToEnrich = array_slice($orgUrls, 0, min($orgIntentPages, count($orgUrls)));
            $tasks        = $this->buildRankedKeywordsTasks($urlsToEnrich, $locationCode, $languageName, ['organic'], $orgKwPerPage);
            foreach (array_chunk($tasks, 100) as $chunk) {
                $rk = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($chunk))->json();
                foreach (Arr::get($rk, 'tasks', []) as $t) {
                    $u  = rtrim(Arr::get($t, 'data.target', ''), '/');
                    $it = $this->rkItemsOrEmpty($t);
                    if (!$u) continue;
                    $orgIntentMap[$u] = $this->aggregateIntent($it, $brandStem)
                                      + ['top_keywords' => $this->topKeywords($it, 10, $u)];
                }
            }
        }

        // 3b) Paid: combine intent and ads keywords in one sweep
        $paidIntentMap = [];
        $adsKwMap      = [];
        if (($includePaidKw || $includePaidAds) && $paidUrls) {
            $intentUrls   = $includePaidKw ? array_slice($paidUrls, 0, min($paidIntentPages, count($paidUrls))) : [];
            $limitIntent  = $includePaidKw  ? $paidKwPerPage : 0;
            $limitAds     = $includePaidAds ? $adsKwPerPage  : 0;
            $limitPerPage = max($limitIntent, $limitAds, 1);

            $targets = $includePaidKw ? $intentUrls : ($includePaidAds ? $paidUrls : []);
            $tasks   = $this->buildRankedKeywordsTasks($targets, $locationCode, $languageName, ['paid'], $limitPerPage);

            foreach (array_chunk($tasks, 100) as $chunk) {
                $rk = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($chunk))->json();
                foreach (Arr::get($rk, 'tasks', []) as $t) {
                    $u  = rtrim(Arr::get($t, 'data.target', ''), '/');
                    $it = $this->rkItemsOrEmpty($t);
                    if (!$u) continue;

                    if ($includePaidKw && in_array($u, $intentUrls, true)) {
                        $paidIntentMap[$u] = $this->aggregateIntent($it, $brandStem)
                                            + ['top_keywords' => $this->topKeywords($it, 10, $u)];
                    }
                    if ($includePaidAds) {
                        $adsKwMap[$u] = $this->extractPaidKeywords($it, $adsKwPerPage, $u);
                    }
                }
            }
        }

        // ---------- 4) build rows (apply thresholds), sort & totals ----------
        // Organic rows
        $organicRows = [];
        foreach ($orgItems as $i) {
            $url = rtrim($i['page_address'] ?? '', '/'); if (!$url) continue;
            $org = Arr::get($i, 'metrics.organic', []);
            $row = [
                'url'              => $url,
                'organic_keywords' => (int)($org['count'] ?? 0),
                'traffic'          => round((float)($org['etv'] ?? 0), 1),
                'backlinks'        => $bkMap[$url] ?? 0,
            ];
            if ($includeOrgIntent && isset($orgIntentMap[$url])) {
                $row['organic_keywords_detail'] = $orgIntentMap[$url];
            }

            // thresholds
            if ($minEtv !== null && ($row['traffic'] ?? 0) < $minEtv) continue;
            if ($minKw  !== null && ($row['organic_keywords'] ?? 0) < $minKw) continue;

            $organicRows[] = $row;
        }
        usort($organicRows, fn($a,$b) => ($b['traffic'] ?? 0) <=> ($a['traffic'] ?? 0));
        $orgTotal = round(array_sum(array_map(fn($r) => $r['traffic'] ?? 0, $organicRows)), 1);

        // Paid rows
        $paidRows = [];
        foreach ($paidItems as $i) {
            $url  = rtrim($i['page_address'] ?? '', '/'); if (!$url) continue;
            $paid = Arr::get($i, 'metrics.paid', []);
            $row = [
                'url'           => $url,
                'paid_keywords' => (int)($paid['count'] ?? 0),
                'traffic_paid'  => round((float)($paid['etv'] ?? 0), 1),
                'backlinks'     => $bkMap[$url] ?? 0,
            ];
            if ($includePaidKw  && isset($paidIntentMap[$url])) $row['paid_keywords_detail'] = $paidIntentMap[$url];
            if ($includePaidAds && !empty($adsKwMap[$url]))     $row['ads_keywords']         = $adsKwMap[$url];

            if ($minEtv !== null && ($row['traffic_paid'] ?? 0) < $minEtv) continue;
            if ($minKw  !== null && ($row['paid_keywords'] ?? 0) < $minKw) continue;

            $paidRows[] = $row;
        }
        usort($paidRows, fn($a,$b) => ($b['traffic_paid'] ?? 0) <=> ($a['traffic_paid'] ?? 0));
        $paidTotal = round(array_sum(array_map(fn($r) => $r['traffic_paid'] ?? 0, $paidRows)), 1);

        // ---------- 5) response ----------
        $resp = [
            'domain'        => $domain,
            'location_code' => $locationCode,
            'language_name' => $languageName,
            'organic' => [
                'count'         => count($organicRows),
                'total_traffic' => $orgTotal,
                'pages'         => $organicRows,
            ],
            'paid' => [
                'count'         => count($paidRows),
                'total_traffic' => $paidTotal,
                'pages'         => $paidRows,
            ],
        ];

        if ($debug) {
            $resp['debug_payloads'] = [
                'organic_relevant_pages' => $orgPayload,
                'paid_relevant_pages'    => $paidPayload,
            ];
            $resp['raw'] = [
                'org_relevant_pages'  => $orgJson,
                'paid_relevant_pages' => $paidJson,
            ];
        }
        // ---------------- persist to DB (UPSERT) ----------------
        $t1 = microtime(true);
        $generationMs = (int) round(($t1 - $t0) * 1000);

        // choose a TTL; you can also derive from request or env
        $validUntil = Carbon::now()->addMinutes($this->ttlMinutes);

        $row = PagesReport::updateOrCreate(
            [
                'user_id'       => $userid,
                'domain'        => $domain,
                'location_code' => $locationCode,
                'language_name' => $languageName,
                'params_hash'   => $paramsHash,
                'version'       => 'v1',
            ],
            [
                'request_json'  => $requestKey,
                'response_json' => $resp,
                'generation_ms' => $generationMs,
                'fetched_at'    => Carbon::now(),
                'valid_until'   => $validUntil,
            ]
        );

        if ($debug) {
            $resp['_meta'] = [
                'cache' => 'miss',
                'id'    => $row->id,
                'generation_ms' => $generationMs,
                'valid_until'   => $validUntil->toIso8601String(),
            ];
        }

        return response()->json($resp);
    }

    // ================= helpers =================

    /** Keep one record per URL with the highest channel ETV. */
    private function uniqByUrlHighestEtv(array $items, string $channel): array
    {
        $out = [];
        foreach ($items as $it) {
            $u = rtrim($it['page_address'] ?? '', '/');
            if (!$u) continue;
            $etv = (float)Arr::get($it, "metrics.$channel.etv", 0);
            if (!isset($out[$u]) || $etv > (float)Arr::get($out[$u], "metrics.$channel.etv", 0)) {
                $out[$u] = $it;
            }
        }
        return array_values($out);
    }

    /** Extract unique normalized URLs from relevant_pages items. */
    private function urlsFromItems(array $items): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn($i) => rtrim($i['page_address'] ?? '', '/'),
            $items
        ))));
    }

    /** Batch-fetch backlinks summary. */
    private function fetchBacklinksMap(DataForSeoClient $dfs, array $urls): array
    {
        $map = [];
        if (!$urls) return $map;

        foreach (array_chunk(array_map(fn($u) => ['target' => $u], $urls), 100) as $chunk) {
            $bkJson = $dfs->postRaw('/v3/backlinks/summary/live', json_encode($chunk))->json();
            foreach (Arr::get($bkJson, 'tasks', []) as $t) {
                $r = Arr::get($t, 'result.0', []);
                $u = rtrim($r['target'] ?? Arr::get($t, 'data.target', ''), '/');
                if ($u) $map[$u] = (int)($r['backlinks'] ?? 0);
            }
        }
        return $map;
    }

    /** Build ranked_keywords tasks for a set of URLs. */
    private function buildRankedKeywordsTasks(array $urls, int $loc, string $lang, array $itemTypes, int $limit): array
    {
        $tasks = [];
        foreach ($urls as $u) {
            $tasks[] = [
                'target'        => $u,
                'target_type'   => 'url',
                'location_code' => $loc,
                'language_name' => $lang,
                'item_types'    => $itemTypes,
                'limit'         => $limit,
                'order_by'      => ['keyword_data.keyword_info.search_volume,desc'],
            ];
        }
        return $tasks;
    }

    /** Safe getter for items under a ranked_keywords task. */
    private function rkItemsOrEmpty(array $task): array
    {
        $items = Arr::get($task, 'result.0.items', []);
        return is_array($items) ? $items : [];
    }

    /** Count keywords & sum ETV by intent; also compute percentages. */
    private function aggregateIntent(array $rkItems, string $brandStem): array
    {
        $buckets = [
            'informational' => ['keywords'=>0,'traffic'=>0.0],
            'navigational'  => ['keywords'=>0,'traffic'=>0.0],
            'commercial'    => ['keywords'=>0,'traffic'=>0.0],
            'transactional' => ['keywords'=>0,'traffic'=>0.0],
            'other'         => ['keywords'=>0,'traffic'=>0.0],
        ];
        $total = 0;

        foreach ($rkItems as $it) {
            $kw = (string) Arr::get($it, 'keyword_data.keyword', '');
            if ($kw === '') continue;

            $etv = Arr::get($it, 'ranked_serp_element.etv')
                ?? Arr::get($it, 'etv')
                ?? 0.0;

            $intent = $this->classifyIntent($kw, $brandStem);
            $buckets[$intent]['keywords'] += 1;
            $buckets[$intent]['traffic']  += (float)$etv;
            $total++;
        }

        $percentages = [];
        foreach ($buckets as $k => $v) {
            $buckets[$k]['traffic'] = round($v['traffic'], 1);
            $percentages[$k] = $total ? round(($v['keywords'] / $total) * 100, 1) : 0.0;
        }

        return ['total' => $total, 'by_intent' => $buckets, 'percentages' => $percentages];
    }

    /** Very light N/I/C/T classifier. */
    private function classifyIntent(string $kw, string $brandStem): string
    {
        $s = mb_strtolower($kw);

        foreach (['login','log in','signin','sign in','dashboard','pricing','support','contact'] as $t)
            if (str_contains($s, $t)) return 'navigational';
        if ($brandStem && str_contains($s, $brandStem)) return 'navigational';

        foreach (['buy','price','pricing','quote','download','hire','get','near me'] as $t)
            if (str_contains($s, $t)) return 'transactional';

        foreach (['best','top','vs','versus','compare','alternatives','reviews','software','tools','companies'] as $t)
            if (str_contains($s, $t)) return 'commercial';

        foreach (['how','what','why','guide','tips','ideas','examples','meaning','definition'] as $t)
            if (str_contains($s, $t)) return 'informational';

        return 'informational';
    }

    /** Top keywords (by volume, tie-break by traffic). */
    private function topKeywords(array $rkItems, int $take = 10, ?string $pageUrl = null): array
    {
        $rows = [];
        foreach ($rkItems as $it) {
            $kw = Arr::get($it, 'keyword_data.keyword');
            if ($kw === null) continue;
            $rows[] = [
                'keyword'        => $kw,
                'search_volume'  => Arr::get($it, 'keyword_data.keyword_info.search_volume'),
                'traffic'        => Arr::get($it, 'ranked_serp_element.etv') ?? Arr::get($it, 'etv'),
                'rank'           => Arr::get($it, 'ranked_serp_element.serp_item.rank_group'),
                'url'            => Arr::get($it, 'ranked_serp_element.serp_item.url') ?: $pageUrl,
            ];
        }
        usort($rows, fn($a,$b) =>
            (($b['search_volume'] ?? 0) <=> ($a['search_volume'] ?? 0))
            ?: (($b['traffic'] ?? 0) <=> ($a['traffic'] ?? 0))
        );
        return array_slice($rows, 0, $take);
    }

    /** Extract paid (ads) keywords with CPC/competition/ad rank. */
    private function extractPaidKeywords(array $rkItems, int $take = 50, ?string $pageUrl = null): array
    {
        $rows = [];
        foreach ($rkItems as $it) {
            $kw = Arr::get($it, 'keyword_data.keyword');
            if ($kw === null) continue;
            $rows[] = [
                'keyword'       => $kw,
                'search_volume' => Arr::get($it, 'keyword_data.keyword_info.search_volume'),
                'cpc'           => Arr::get($it, 'keyword_data.keyword_info.cpc'),
                'competition'   => Arr::get($it, 'keyword_data.keyword_info.competition'),
                'ad_rank'       => Arr::get($it, 'ranked_serp_element.serp_item.rank_group'),
                'url'           => Arr::get($it, 'ranked_serp_element.serp_item.url') ?: $pageUrl,
            ];
        }
        // Sort: higher volume first; tie-break by better (lower) ad_rank
        usort($rows, function ($a, $b) {
            $v = (($b['search_volume'] ?? 0) <=> ($a['search_volume'] ?? 0));
            return $v !== 0 ? $v : (($a['ad_rank'] ?? PHP_INT_MAX) <=> ($b['ad_rank'] ?? PHP_INT_MAX));
        });
        return array_slice($rows, 0, $take);
    }
}
