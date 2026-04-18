<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class KeywordsSplitReportController extends Controller
{
    /**
     * POST /api/site_metrics/keywords
     *
     * See request shape in your current code (unchanged).
     */
    public function keywords(Request $req, DataForSeoClient $dfs)
    {
        $data = $req->validate([
            'domain'           => 'required|string',
            'location_code'    => 'integer',
            'language_name'    => 'string',

            'organic_limit'    => 'integer|min:1|max:1000',
            'organic_offset'   => 'integer|min:0',
            'paid_limit'       => 'integer|min:1|max:1000',
            'paid_offset'      => 'integer|min:0',

            'organic_page'     => 'integer|min:1',
            'paid_page'        => 'integer|min:1',

            'min_volume'       => 'integer|min:0',
            'max_rank'         => 'integer|min:1|max:100',
            'brand_terms'      => 'array',
            'brand_terms.*'    => 'string',
            'branded_mode'     => 'in:any,branded,non_branded',

            'order_by_organic' => 'string|in:rank_asc,rank_desc,volume_desc,volume_asc,cpc_desc,cpc_asc',
            'order_by_paid'    => 'string|in:rank_asc,rank_desc,volume_desc,volume_asc,cpc_desc,cpc_asc',

            'include_kd'       => 'boolean',
            'kd_max'           => 'integer|min:1|max:200',
            'history_days'     => 'integer|min:7|max:90',

            'debug'            => 'boolean',
        ]);

        // ---- normalize target & defaults
        $target = strtolower(trim($data['domain']));
        $target = preg_replace('~^https?://~i', '', $target);
        $target = rtrim($target, '/');
        $brandStem = explode('.', $target)[0];

        $locationCode = $data['location_code'] ?? 2840; // US
        $languageName = $data['language_name'] ?? 'English';

        $orgLimit  = $data['organic_limit'] ?? 200;
        $paidLimit = $data['paid_limit']    ?? 200;

        $orgOffset  = $data['organic_offset'] ?? (isset($data['organic_page']) ? ($data['organic_page'] - 1) * $orgLimit : 0);
        $paidOffset = $data['paid_offset']    ?? (isset($data['paid_page'])    ? ($data['paid_page']    - 1) * $paidLimit : 0);

        $orgOffset  = max(0, (int)$orgOffset);
        $paidOffset = max(0, (int)$paidOffset);

        $minVol    = $data['min_volume'] ?? null;
        $maxRank   = $data['max_rank']   ?? null;

        $brandTerms = array_values(array_filter($data['brand_terms'] ?? []));
        if (!$brandTerms) $brandTerms = [$brandStem];
        $brandMode  = $data['branded_mode'] ?? 'any';

        $includeKd  = (bool)($data['include_kd'] ?? true);
        $kdMax      = (int)($data['kd_max'] ?? 200);
        $windowDays = (int)($data['history_days'] ?? 30);
        $debug      = (bool)($data['debug'] ?? false);

        // Current window: [fromCur, toCur]
        $toCur   = Carbon::now()->subDay()->toDateString();
        $fromCur = Carbon::now()->subDays($windowDays)->toDateString();
        // Previous window: immediately preceding $windowDays
        $prevTo   = Carbon::parse($fromCur)->subDay()->toDateString();
        $prevFrom = Carbon::parse($fromCur)->subDays($windowDays)->toDateString();

        // DFS order_by mapping
        $orderByMap = [
            'rank_asc'    => 'ranked_serp_element.serp_item.rank_group,asc',
            'rank_desc'   => 'ranked_serp_element.serp_item.rank_group,desc',
            'volume_desc' => 'keyword_data.keyword_info.search_volume,desc',
            'volume_asc'  => 'keyword_data.keyword_info.search_volume,asc',
            'cpc_desc'    => 'keyword_data.keyword_info.cpc,desc',
            'cpc_asc'     => 'keyword_data.keyword_info.cpc,asc',
        ];
        $orderByOrg  = isset($data['order_by_organic']) ? [$orderByMap[$data['order_by_organic']]] : null;
        $orderByPaid = isset($data['order_by_paid'])    ? [$orderByMap[$data['order_by_paid']]]    : null;

        // Build filters
        $filtersExpr = $this->buildFilterExpr($minVol, $maxRank, $brandTerms, $brandMode);

        try {
            // ---- fetch current organic & paid
            $orgFetch  = $this->fetchRanked(
                $dfs, $target, $locationCode, $languageName, ['organic'],
                $orgLimit, $orgOffset, $orderByOrg, $filtersExpr, $fromCur, $toCur
            );
            $paidFetch = $this->fetchRanked(
                $dfs, $target, $locationCode, $languageName, ['paid'],
                $paidLimit, $paidOffset, $orderByPaid, $filtersExpr, $fromCur, $toCur
            );

            $orgItems  = $orgFetch['items'];
            $paidItems = $paidFetch['items'];

            // ---- optional KD enrichment (union)
            $kdMap = [];
            if ($includeKd) {
                $kwList = [];
                foreach ([$orgItems, $paidItems] as $set) {
                    foreach ($set as $it) {
                        $kw = Arr::get($it, 'keyword_data.keyword');
                        if ($kw !== null) $kwList[] = $kw;
                    }
                }
                $kwList = array_values(array_unique($kwList));
                if ($kwList) {
                    try {
                        $kdMap = $this->enrichKeywordDifficulty($dfs, $kwList, $locationCode, $languageName, $kdMax);
                    } catch (\Throwable $e) {
                        $kdMap = []; // non-fatal
                    }
                }
            }

            // ---- build prev maps from the *earlier* window for current keywords
            $orgKw  = array_slice(array_values(array_unique(array_column($orgItems,  'keyword_data.keyword'))), 0, 1000);
            $paidKw = array_slice(array_values(array_unique(array_column($paidItems, 'keyword_data.keyword'))), 0, 1000);

            $orgPrevFilters  = $this->addInKeywordFilter($filtersExpr, $orgKw);
            $paidPrevFilters = $this->addInKeywordFilter($filtersExpr, $paidKw);

            $orgPrev  = $this->fetchRanked($dfs, $target, $locationCode, $languageName, ['organic'], 1000, 0, null, $orgPrevFilters, $prevFrom, $prevTo);
            $paidPrev = $this->fetchRanked($dfs, $target, $locationCode, $languageName, ['paid'],    1000, 0, null, $paidPrevFilters, $prevFrom, $prevTo);

            $orgPrevMap  = $this->buildPrevMap($orgPrev['items']);
            $paidPrevMap = $this->buildPrevMap($paidPrev['items']);

            // ---- shape rows
            $orgShaped  = $this->shapeRows($orgItems,  $target, $brandStem, $kdMap, $kdMax, $locationCode, $languageName, $orgPrevMap);
            $paidShaped = $this->shapeRows($paidItems, $target, $brandStem, $kdMap, $kdMax, $locationCode, $languageName, $paidPrevMap);

            // ---- pagination meta
            $orgMeta  = $this->pageMeta($orgLimit,  $orgOffset,  count($orgShaped['rows']), $orgFetch['total']);
            $paidMeta = $this->pageMeta($paidLimit, $paidOffset, count($paidShaped['rows']), $paidFetch['total']);

            // ---- response (single organic/paid keys)
            $resp = [
                'domain'        => $target,
                'location_code' => $locationCode,
                'language_name' => $languageName,

                'organic' => array_merge($orgMeta, [
                    'next_cursor' => $orgMeta['next_offset'] ? base64_encode("o:{$orgMeta['next_offset']}") : null,
                    'prev_cursor' => $orgMeta['prev_offset'] ? base64_encode("o:{$orgMeta['prev_offset']}") : null,
                    'metrics'     => [
                        'organic_keywords'     => (int)$orgFetch['total'],
                        'organic_traffic'      => round($orgShaped['traffic_sum'], 1),
                        'organic_traffic_cost' => round($orgShaped['traffic_cost_sum'], 2),
                    ],
                    'keywords'    => $orgShaped['rows'],
                ]),

                'paid' => array_merge($paidMeta, [
                    'next_cursor' => $paidMeta['next_offset'] ? base64_encode("p:{$paidMeta['next_offset']}") : null,
                    'prev_cursor' => $paidMeta['prev_offset'] ? base64_encode("p:{$paidMeta['prev_offset']}") : null,
                    'metrics'     => [
                        'paid_keywords'     => (int)$paidFetch['total'],
                        'paid_traffic'      => round($paidShaped['traffic_sum'], 1),
                        'paid_traffic_cost' => round($paidShaped['traffic_cost_sum'], 2),
                    ],
                    'keywords'    => $paidShaped['rows'],
                ]),
            ];

            if ($debug) {
                $resp['_debug'] = [
                    'windows'  => [
                        'current'  => [$fromCur, $toCur],
                        'previous' => [$prevFrom, $prevTo],
                    ],
                    'payloads' => ['organic' => $orgFetch['payload'], 'paid' => $paidFetch['payload']],
                    'upstream' => ['organic' => $orgFetch['upstream'], 'paid' => $paidFetch['upstream']],
                ];
            }

            return response()->json($resp);

        } catch (\Throwable $e) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'type'    => class_basename($e),
                ],
            ], 502);
        }
    }

    // -------------------- helpers --------------------

    private function buildFilterExpr(?int $minVol, ?int $maxRank, array $brandTerms, string $brandMode)
    {
        $expr = [];
        $and = function ($clause) use (&$expr) {
            if ($expr) $expr[] = 'and';
            $expr[] = $clause;
        };

        if ($minVol !== null)  $and(['keyword_data.keyword_info.search_volume', '>', (int)$minVol]);
        if ($maxRank !== null) $and(['ranked_serp_element.serp_item.rank_group', '<=', (int)$maxRank]);

        if ($brandTerms && $brandMode !== 'any') {
            $brandTerms = array_values(array_filter(array_map('trim', $brandTerms)));
            if ($brandTerms) {
                $pattern = '(?i)(' . implode('|', array_map(static fn($t) => preg_quote($t, '/'), $brandTerms)) . ')';
                $cond = ['keyword_data.keyword', 'regexp', $pattern];
                $and($brandMode === 'branded' ? $cond : ['not', $cond]);
            }
        }
        return $expr ?: null;
    }

    private function fetchRanked(
        DataForSeoClient $dfs,
        string $target,
        int $locationCode,
        string $languageName,
        array $itemTypes,
        int $limit,
        int $offset,
        ?array $orderBy,
        $filtersExpr,
        ?string $dateFrom = null,
        ?string $dateTo   = null
    ): array {
        $task = [
            'target'                   => $target,
            'location_code'            => $locationCode,
            'language_name'            => $languageName,
            'item_types'               => $itemTypes,
            'limit'                    => $limit,
            'offset'                   => $offset,
            'include_clickstream_data' => true,
            'include_serp_info'        => true,
        ];
        if ($orderBy)     $task['order_by'] = $orderBy;
        if ($filtersExpr) $task['filters']  = $filtersExpr;
        if ($dateFrom)    $task['date_from'] = $dateFrom;
        if ($dateTo)      $task['date_to']   = $dateTo;

        $payload = [$task];
        $json    = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/live', json_encode($payload))->json();

        $task0 = Arr::get($json, 'tasks.0', []);
        $res0  = Arr::get($task0, 'result.0', []);
        $items = Arr::get($res0, 'items');
        $items = is_array($items) ? $items : [];
        $total = (int) Arr::get($res0, 'total_count', 0);

        return [
            'items'   => $items,
            'total'   => $total,
            'payload' => $payload,
            'upstream'=> [
                'status_code'    => Arr::get($json,  'status_code'),
                'status_message' => Arr::get($json,  'status_message'),
                'task_code'      => Arr::get($task0, 'status_code'),
                'task_message'   => Arr::get($task0, 'status_message'),
            ],
        ];
    }

    private function shapeRows(
        array $items,
        string $target,
        string $brandStem,
        array $kdMap,
        int $kdMax,
        int $locationCode,
        string $languageName,
        array $prevMap = []
    ): array {
        $rows = [];
        $trafficSum = 0.0;
        $trafficCostSum = 0.0;

        foreach ($items as $it) {
            $kw = Arr::get($it, 'keyword_data.keyword');
            if ($kw === null) continue;

            $vol  = Arr::get($it, 'keyword_data.keyword_info.search_volume');
            $cpc  = (float) Arr::get($it, 'keyword_data.keyword_info.cpc', 0);
            $comp = Arr::get($it, 'keyword_data.keyword_info.competition');

            $rank = Arr::get($it, 'ranked_serp_element.serp_item.rank_group');
            $urlRel = Arr::get($it, 'ranked_serp_element.serp_item.relative_url');
            $urlAbs = Arr::get($it, 'ranked_serp_element.serp_item.url');
            $url    = $urlAbs ?: ($urlRel ? "https://{$target}{$urlRel}" : null);

            // previous rank: prefer prevMap, then fall back to inline previous_* or derived from delta
            $prev = null;
            if ($kw !== null) {
                $key1 = $kw . '|' . ($urlAbs ?? $urlRel ?? '');
                $prev = $prevMap[$key1] ?? ($prevMap[$kw] ?? null);
            }
            if ($prev === null) {
                $prev = $this->extractPrevRank($it);
            }

            $diff = $this->extractDiff($it);
            if ($diff === null && $prev !== null && $rank !== null) {
                $diff = (int)$rank - (int)$prev; // negative = improved
            }

            $etv = (float) (
                Arr::get($it, 'ranked_serp_element.etv')
                ?? Arr::get($it, 'etv')
                ?? 0
            );
            if ($etv <= 0) {
                $etv = $this->estimateEtv($vol ? (int)$vol : null, $rank ? (int)$rank : null);
            }

            $trafficSum     += $etv;
            $trafficCostSum += $etv * $cpc;

            // serp features
            $features = [];
            $featuresRaw = Arr::get($it, 'ranked_serp_element.serp_item.serp_features', []);
            if (is_array($featuresRaw)) {
                foreach ($featuresRaw as $k => $v) {
                    if (is_string($v)) $features[] = $v;
                    elseif ($v === true && is_string($k)) $features[] = $k;
                }
            }

            $intent = $this->classifyIntent((string)$kw, $brandStem);
            $kd     = isset($kdMap[$kw]) ? min((int)$kdMap[$kw], $kdMax) : null;

            $rows[] = [
                'keyword'        => $kw,
                'intent_code'    => $intent['code'],
                'intent_label'   => $intent['label'],
                'prev'           => $prev,
                'curr'           => $rank,
                'diff'           => $diff,
                'traffic'        => $etv,
                'search_volume'  => $vol,
                'cpc'            => $cpc,
                'competition'    => $comp,
                'kd'             => $kd,
                'url'            => $url,
                'serp_features'  => $features,
                'serp_link'      => $this->serpUrl($kw, $locationCode, $languageName),
            ];
        }

        return [
            'rows'              => $rows,
            'traffic_sum'       => $trafficSum,
            'traffic_cost_sum'  => $trafficCostSum,
        ];
    }

    private function classifyIntent(string $kw, string $brandStem): array
    {
        $s = mb_strtolower($kw);

        foreach (['login','log in','signin','sign in','dashboard','pricing','support','contact'] as $t)
            if (str_contains($s, $t)) return ['code' => 'N', 'label' => 'Navigational'];
        if ($brandStem && str_contains($s, $brandStem))
            return ['code' => 'N', 'label' => 'Navigational'];

        foreach (['buy','price','pricing','quote','download','hire','get','near me'] as $t)
            if (str_contains($s, $t)) return ['code' => 'T', 'label' => 'Transactional'];

        foreach (['best','top','vs','versus','compare','alternatives','reviews','software','tools','companies'] as $t)
            if (str_contains($s, $t)) return ['code' => 'C', 'label' => 'Commercial'];

        foreach (['how','what','why','guide','tips','ideas','examples','meaning','definition'] as $t)
            if (str_contains($s, $t)) return ['code' => 'I', 'label' => 'Informational'];

        return ['code' => 'I', 'label' => 'Informational'];
    }

    private function extractPrevRank(array $it)
    {
        $rank = Arr::get($it, 'ranked_serp_element.serp_item.rank_group');

        $prev =
            Arr::get($it, 'ranked_serp_element.serp_item.previous_rank_group') ??
            Arr::get($it, 'ranked_serp_element.previous_serp_item.rank_group') ??
            Arr::get($it, 'ranked_serp_element.previous_rank_group') ??
            Arr::get($it, 'previous_rank_group');

        if ($prev === null) {
            $chg = $this->extractDiff($it);
            if (is_numeric($rank) && is_numeric($chg)) {
                $prev = (int)$rank - (int)$chg;
            }
        }
        return $prev;
    }

    private function extractDiff(array $it)
    {
        $diff =
            Arr::get($it, 'ranked_serp_element.serp_item.rank_changes') ??
            Arr::get($it, 'ranked_serp_element.rank_changes') ??
            Arr::get($it, 'ranked_serp_element.serp_item.position_difference') ??
            Arr::get($it, 'position_difference') ??
            Arr::get($it, 'rank_difference');

        return is_numeric($diff) ? (int)$diff : null;
    }

    private function serpUrl(string $kw, int $locationCode, string $languageName): string
    {
        $gl = ($locationCode === 2840) ? 'us' : 'us';
        $hl = (str_starts_with(strtolower($languageName), 'en')) ? 'en' : 'en';
        return 'https://www.google.com/search?q=' . urlencode($kw) . "&num=100&pws=0&gl={$gl}&hl={$hl}";
    }

    private function enrichKeywordDifficulty(
        DataForSeoClient $dfs, array $keywords, int $locationCode, string $languageName, int $max = 200
    ): array {
        $keywords = array_values(array_unique($keywords));
        if ($max > 0) $keywords = array_slice($keywords, 0, $max);
        if (!$keywords) return [];

        $map = [];
        foreach (array_chunk($keywords, 800) as $kwChunk) {
            $tasks = [[
                'location_code' => $locationCode,
                'language_name' => $languageName,
                'keywords'      => array_values($kwChunk),
            ]];

            $res = $dfs->postRaw('/v3/dataforseo_labs/google/bulk_keyword_difficulty/live', json_encode($tasks))->json();

            foreach (Arr::get($res, 'tasks', []) as $t) {
                foreach (Arr::get($t, 'result', []) as $r) {
                    foreach ((array) Arr::get($r, 'items', []) as $item) {
                        $kw = Arr::get($item, 'keyword');
                        $kd = Arr::get($item, 'keyword_difficulty');
                        if ($kw !== null && $kd !== null) $map[$kw] = $kd;
                    }
                }
            }
        }
        return $map;
    }

    private function extractRank(array $it)
    {
        return Arr::get($it, 'ranked_serp_element.serp_item.rank_group')
            ?? Arr::get($it, 'ranked_serp_element.serp_item.rank_absolute')
            ?? Arr::get($it, 'ranked_serp_element.rank_group')
            ?? Arr::get($it, 'ranked_serp_element.rank_absolute')
            ?? Arr::get($it, 'ranked_serp_element.serp_item.ad_position')
            ?? Arr::get($it, 'ranked_serp_element.ad_position');
    }

    private function estimateEtv(?int $sv, ?int $rank): float
    {
        if (!$sv || !$rank) return 0.0;
        static $ctr = [1=>0.315,2=>0.241,3=>0.181,4=>0.125,5=>0.10,6=>0.073,7=>0.053,8=>0.044,9=>0.037,10=>0.028];
        $r = max(1, min((int)$rank, 10));
        $rate = $ctr[$r] ?? 0.01;
        return round($sv * $rate, 2);
        }

    private function addInKeywordFilter($filtersExpr, array $keywords)
    {
        $keywords = array_values(array_unique(array_filter($keywords, fn($s) => $s !== null && $s !== '')));
        if (!$keywords) return $filtersExpr;
        $cond = ['keyword_data.keyword', 'in', $keywords];
        return $filtersExpr ? array_merge($filtersExpr, ['and', $cond]) : [$cond];
    }

    private function buildPrevMap(array $items): array
    {
        $map = [];
        foreach ($items as $it) {
            $kw  = Arr::get($it, 'keyword_data.keyword');
            if (!$kw) continue;
            $url = Arr::get($it, 'ranked_serp_element.serp_item.url')
                ?? Arr::get($it, 'ranked_serp_element.serp_item.relative_url')
                ?? '';
            $rank = $this->extractRank($it);
            if ($rank !== null) {
                $map[$kw]          = $map[$kw]          ?? (int)$rank;
                $map[$kw.'|'.$url] = (int)$rank;
            }
        }
        return $map;
    }

    private function pageMeta(int $limit, int $offset, int $count, int $total): array
    {
        $hasMore    = ($offset + $limit) < $total;
        $nextOffset = $hasMore ? $offset + $limit : null;
        $prevOffset = $offset > 0 ? max(0, $offset - $limit) : null;
        $page       = intdiv($offset, max(1, $limit)) + 1;
        $pages      = (int) ceil(($total ?: 0) / max(1, $limit));

        return [
            'limit'        => $limit,
            'offset'       => $offset,
            'count'        => $count,
            'total_count'  => $total,
            'has_more'     => $hasMore,
            'next_offset'  => $nextOffset,
            'prev_offset'  => $prevOffset,
            'page'         => $page,
            'pages'        => $pages,
            'next_page'    => $hasMore ? $page + 1 : null,
            'prev_page'    => $prevOffset !== null ? $page - 1 : null,
        ];
    }
}
