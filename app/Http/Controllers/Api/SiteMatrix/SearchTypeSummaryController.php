<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SearchTypeSummaryController extends Controller
{
    /**
     * POST /api/site_metrics/search_type_summary
     *
     * Body (example):
     * {
     *   "domain": "podium.com",
     *   "location_code": 2840,
     *   "language_name": "English",
     *
     *   // optional time window (defaults to latest 2 months)
     *   "month_to": "2025-09-01",   // first day of the most recent month to report; default = current month
     *
     *   // filters (optional)
     *   "min_volume": 0,
     *   "brand_terms": ["podium"],
     *   "branded_mode": "any" | "branded" | "non_branded",
     *
     *   // traffic sampling controls (optional, to avoid very large payloads)
     *   "traffic_sample_limit": 2000,  // fetch up to this many keywords when summing ETV/CPC
     *   "traffic_page_size": 1000,     // page size per request
     *
     *   // cache controls (optional)
     *   "bypass_cache": false,
     *   "cache_ttl_minutes": 720,
     *
     *   "debug": false
     * }
     *
     * Response (shape):
     * {
     *   "domain": "podium.com",
     *   "location_code": 2840,
     *   "language_name": "English",
     *   "current_month": "2025-09-01",
     *   "previous_month": "2025-08-01",
     *   "organic": {
     *     "keywords": { "total": 41600, "diff": +2000, "top3": 928, "top3_diff": +73 },
     *     "traffic":  { "total": 145600, "diff": -44800, "value": 796800, "value_diff": -21600 }
     *   },
     *   "paid": {
     *     "keywords": { "total": 37, "diff": +15, "top3": 20, "top3_diff": +5 },
     *     "traffic":  { "total": 17300, "diff": +1500, "value": 102700, "value_diff": +9000 }
     *   }
     * }
     */
    public function summary(Request $req, DataForSeoClient $dfs)
    {
        $v = $req->validate([
            'domain'             => 'required|string',
            'location_code'      => 'integer',
            'language_name'      => 'string',
            'month_to'           => 'date',                   // first day of current month window

            'min_volume'         => 'integer|min:0',
            'brand_terms'        => 'array',
            'brand_terms.*'      => 'string',
            'branded_mode'       => 'in:any,branded,non_branded',

            'traffic_sample_limit'=> 'integer|min:100|max:20000',
            'traffic_page_size'  => 'integer|min:100|max:2000',

            'bypass_cache'       => 'boolean',
            'cache_ttl_minutes'  => 'integer|min:1|max:1440',
            'debug'              => 'boolean',
        ]);

        // -------- normalize target --------
        $domain = strtolower(trim($v['domain']));
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = rtrim(explode('/', $domain)[0], '/');

        $loc   = $v['location_code'] ?? 2840;   // US
        $lang  = $v['language_name'] ?? 'English';
        $debug = (bool)($v['debug'] ?? false);

        // -------- months (current & previous) --------
        $curMonth = isset($v['month_to'])
            ? Carbon::parse($v['month_to'])->startOfMonth()
            : now()->startOfMonth();
        $prevMonth = $curMonth->copy()->subMonth();

        $curFrom  = $curMonth->toDateString();
        $curTo    = $curMonth->copy()->addMonth()->toDateString();
        $prevFrom = $prevMonth->toDateString();
        $prevTo   = $prevMonth->copy()->addMonth()->toDateString();

        // -------- filters (volume + branded) --------
        $brandStem  = explode('.', $domain)[0];
        $minVol     = Arr::get($v, 'min_volume');
        $brandTerms = Arr::get($v, 'brand_terms', []);
        if (!$brandTerms) $brandTerms = [$brandStem];
        $brandMode  = Arr::get($v, 'branded_mode', 'any');

        $baseFilters = $this->buildBaseFilters($minVol, $brandTerms, $brandMode);

        // -------- sampling controls --------
        $sampleLimit = (int)($v['traffic_sample_limit'] ?? 2000);
        $pageSize    = (int)($v['traffic_page_size'] ?? 1000);

        // -------- cache key --------
        $cacheKey = sprintf(
            'searchtype:%s:%s:%s:%s:%s:%s',
            $domain, $loc, $lang,
            $curFrom, md5(json_encode([$baseFilters, $sampleLimit, $pageSize])),
            'v1'
        );
        $bypass  = (bool)($v['bypass_cache'] ?? false);
        $ttlMin  = (int)($v['cache_ttl_minutes'] ?? 12*60);
        if ($bypass) Cache::forget($cacheKey);
        $cacheHitBefore = Cache::has($cacheKey);

        $out = Cache::remember($cacheKey, now()->addMinutes($ttlMin), function () use ($dfs, $domain, $loc, $lang, $baseFilters, $curFrom, $curTo, $prevFrom, $prevTo, $sampleLimit, $pageSize) {

            $channels = ['organic', 'paid'];
            $result = [];

            foreach ($channels as $ch) {
                // counts
                $totalCur = $this->countRanked($dfs, $domain, $loc, $lang, $ch, $this->bucketFilters($baseFilters, 1, 100), $curFrom,  $curTo);
                $totalPrev= $this->countRanked($dfs, $domain, $loc, $lang, $ch, $this->bucketFilters($baseFilters, 1, 100), $prevFrom, $prevTo);

                $top3Cur  = $this->countRanked($dfs, $domain, $loc, $lang, $ch, $this->bucketFilters($baseFilters, 1, 3),   $curFrom,  $curTo);
                $top3Prev = $this->countRanked($dfs, $domain, $loc, $lang, $ch, $this->bucketFilters($baseFilters, 1, 3),   $prevFrom, $prevTo);

                // traffic sums (sampled)
                $curAgg   = $this->sumTraffic($dfs, $domain, $loc, $lang, $ch, $baseFilters, $curFrom,  $curTo,  $sampleLimit, $pageSize);
                $prevAgg  = $this->sumTraffic($dfs, $domain, $loc, $lang, $ch, $baseFilters, $prevFrom, $prevTo, $sampleLimit, $pageSize);

                $result[$ch] = [
                    'keywords' => [
                        'total'     => (int)$totalCur,
                        'diff'      => (int)$totalCur - (int)$totalPrev,
                        'top3'      => (int)$top3Cur,
                        'top3_diff' => (int)$top3Cur - (int)$top3Prev,
                    ],
                    'traffic' => [
                        // totals are integers for easy formatting; keep precision 1 if you prefer
                        'total'      => (int) round($curAgg['etv']),
                        'diff'       => (int) round($curAgg['etv'] - $prevAgg['etv']),
                        'value'      => (int) round($curAgg['value']),
                        'value_diff' => (int) round($curAgg['value'] - $prevAgg['value']),
                        'sampled'    => [
                            'current_fetched' => $curAgg['fetched'],
                            'prev_fetched'    => $prevAgg['fetched'],
                            'total_count_current' => $curAgg['total'],
                            'total_count_prev'    => $prevAgg['total'],
                        ],
                    ],
                ];
            }

            return $result;
        });

        $resp = [
            'domain'         => $domain,
            'location_code'  => $loc,
            'language_name'  => $lang,
            'current_month'  => $curFrom,
            'previous_month' => $prevFrom,
            'organic'        => $out['organic'],
            'paid'           => $out['paid'],
        ];

        if ($debug) {
            $resp['_debug'] = [
                'cache' => $cacheHitBefore ? 'HIT' : 'MISS',
                'base_filters' => $baseFilters,
                'sample_limit' => $sampleLimit,
                'page_size'    => $pageSize,
            ];
        }

        return response()->json($resp)->header('X-Cache', $cacheHitBefore ? 'HIT' : 'MISS');
    }

    // =============== helpers ===============

    private function buildBaseFilters(?int $minVol, array $brandTerms, string $brandMode)
    {
        $expr = [];
        $and = function ($clause) use (&$expr) {
            if ($expr) $expr[] = 'and';
            $expr[] = $clause;
        };

        if ($minVol !== null) $and(['keyword_data.keyword_info.search_volume', '>', (int)$minVol]);

        $brandTerms = array_values(array_filter(array_map('trim', $brandTerms)));
        if ($brandTerms && $brandMode !== 'any') {
            $pattern = '(?i)(' . implode('|', array_map(static fn($t) => preg_quote($t, '/'), $brandTerms)) . ')';
            $cond = ['keyword_data.keyword', 'regexp', $pattern];
            $and($brandMode === 'branded' ? $cond : ['not', $cond]);
        }
        return $expr ?: null;
    }

    private function bucketFilters($baseFilters, int $min, int $max)
    {
        $clause = [
            ['ranked_serp_element.serp_item.rank_group', '>=', $min],
            'and',
            ['ranked_serp_element.serp_item.rank_group', '<=', $max],
        ];
        return $baseFilters ? array_merge($baseFilters, ['and'], $clause) : $clause;
    }

    /** Count only using total_count */
    private function countRanked(
        DataForSeoClient $dfs,
        string $target,
        int $loc,
        string $lang,
        string $channel,
        $filters,
        string $from,
        string $to
    ): int {
        $task = [[
            'target'        => $target,
            'location_code' => $loc,
            'language_name' => $lang,
            'item_types'    => [$channel],
            'limit'         => 1,
            'offset'        => 0,
            'filters'       => $filters,
            'date_from'     => $from,
            'date_to'       => $to,
            'include_clickstream_data' => false,
            'include_serp_info'        => false,
        ]];
        $json = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($task))->json();
        return (int) Arr::get($json, 'tasks.0.result.0.total_count', 0);
    }

    /** Sum ETV and Value (= ETV × CPC) with a capped sample, ordered by ETV desc. */
    private function sumTraffic(
        DataForSeoClient $dfs,
        string $target,
        int $loc,
        string $lang,
        string $channel,
        $baseFilters,
        string $from,
        string $to,
        int $sampleLimit,
        int $pageSize
    ): array {
        $filters = $this->bucketFilters($baseFilters, 1, 100);

        $offset = 0;
        $fetched = 0;
        $etvSum = 0.0;
        $valueSum = 0.0;
        $total = null;

        while ($fetched < $sampleLimit) {
            $limit = min($pageSize, $sampleLimit - $fetched);
            if ($limit <= 0) break;

            $task = [[
                'target'        => $target,
                'location_code' => $loc,
                'language_name' => $lang,
                'item_types'    => [$channel],
                'limit'         => $limit,
                'offset'        => $offset,
                'filters'       => $filters,
                'date_from'     => $from,
                'date_to'       => $to,
                'order_by'      => ['ranked_serp_element.etv,desc', 'keyword_data.keyword_info.search_volume,desc'],
                'include_clickstream_data' => true,
                'include_serp_info'        => true,
            ]];

            $json = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($task))->json();

            $res   = Arr::get($json, 'tasks.0.result.0', []);
            $items = Arr::get($res, 'items', []);
            $items = is_array($items) ? $items : [];

            if ($total === null) $total = (int) Arr::get($res, 'total_count', 0);

            foreach ($items as $it) {
                $etv = (float) (Arr::get($it, 'ranked_serp_element.etv') ?? Arr::get($it, 'etv') ?? 0);
                $cpc = (float) (Arr::get($it, 'keyword_data.keyword_info.cpc') ?? 0);
                $etvSum   += $etv;
                $valueSum += $etv * $cpc;
            }

            $cnt = count($items);
            $fetched += $cnt;
            if ($cnt < $limit) break;           // no more pages
            $offset += $cnt;
        }

        return ['etv' => $etvSum, 'value' => $valueSum, 'fetched' => $fetched, 'total' => $total ?? 0];
    }
}
