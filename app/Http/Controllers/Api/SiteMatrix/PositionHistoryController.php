<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class PositionHistoryController extends Controller
{
    /**
     * POST /api/site_metrics/position_history
     *
     * Accepts either the legacy single "channel": "organic|paid"
     * or the new "channels": ["organic","paid"] form (preferred).
     */
    public function positionHistory(Request $req, DataForSeoClient $dfs)
    {
        $v = $req->validate([
            'domain'                        => 'required|string',
            'location_code'                 => 'integer',
            'language_name'                 => 'string',
            'interval'                      => 'in:month',
            'bypass_cache' => 'boolean',
            'cache_ttl_minutes' => 'integer|min:1|max:1440',

            // legacy single-channel (optional)
            'channel'                       => 'in:organic,paid',

            // new multi-channel
            'channels'                      => 'array',
            'channels.*'                    => 'in:organic,paid',

            'date_preset'                   => 'in:3M,6M,1Y,2Y,ALL',
            'date_from'                     => 'date',
            'date_to'                       => 'date',

            'rank_buckets'                  => 'array',
            'rank_buckets.*.label'          => 'required_with:rank_buckets|string',
            'rank_buckets.*.min'            => 'required_with:rank_buckets|integer|min:1',
            'rank_buckets.*.max'            => 'required_with:rank_buckets|integer|min:1',

            'filters.min_volume'            => 'integer|min:0',
            'filters.brand_terms'           => 'array',
            'filters.brand_terms.*'         => 'string',
            'filters.branded_mode'          => 'in:any,branded,non_branded',

            'include.totals_panel'          => 'boolean',
            'include.serp_features_count'   => 'boolean',

            'debug'                         => 'boolean',
        ]);

        try {
            // ---------- normalize target ----------
            $domain = strtolower(trim($v['domain']));
            $domain = preg_replace('~^https?://~i', '', $domain);
            $domain = rtrim(explode('/', $domain)[0], '/');

            $loc   = $v['location_code'] ?? 2840;          // US
            $lang  = $v['language_name'] ?? 'English';
            $intrv = $v['interval'] ?? 'month';
            $debug = (bool)($v['debug'] ?? false);

            $ttlMinutes = (int)($v['cache_ttl_minutes'] ?? 12 * 60);
            $bypass     = (bool)($v['bypass_cache'] ?? false);
            // channels (multi first; fallback to legacy single; default organic)
            $channels = $v['channels'] ?? (isset($v['channel']) ? [$v['channel']] : ['organic']);
            $channels = array_values(array_unique($channels));

            // ---------- date range ----------
            [$from, $to] = $this->resolveRange($v['date_preset'] ?? null, $v['date_from'] ?? null, $v['date_to'] ?? null);
            $from = $from->startOfMonth();
            $to   = $to->startOfMonth();

            // guardrail: max 72 points (6 years)
            $points = $this->monthsBetween($from, $to) + 1;
            if ($points > 72) {
                $from = (clone $to)->subMonths(71)->startOfMonth();
                $points = 72;
            }

            // ---------- buckets ----------
            $buckets = $v['rank_buckets'] ?? [
                ['label' => 'Top 3',             'min' => 1,  'max' => 3],
                ['label' => 'Position 4 - 10',   'min' => 4,  'max' => 10],
                ['label' => 'Position 11 - 20',  'min' => 11, 'max' => 20],
                ['label' => 'Position 21 - 50',  'min' => 21, 'max' => 50],
                ['label' => 'Position 51 - 100', 'min' => 51, 'max' => 100],
            ];

            // ---------- base filters (volume + branded) ----------
            $brandStem   = explode('.', $domain)[0];
            $minVol      = Arr::get($v, 'filters.min_volume');
            $brandTerms  = Arr::get($v, 'filters.brand_terms', []);
            if (!$brandTerms) $brandTerms = [$brandStem];
            $brandMode   = Arr::get($v, 'filters.branded_mode', 'any');
            $baseFilters = $this->buildBaseFilters($minVol, $brandTerms, $brandMode);

            //---------- caching key (includes channels) ----------
            $cacheKey = sprintf(
                'poshist2:%s:%s:%s:%s:%s:%s:%s',
                $domain, $loc, $lang, implode(',', $channels),
                $from->toDateString(), $to->toDateString(),
                md5(json_encode([$buckets, $baseFilters]))
            );
            // ---------- caching key (includes channels) ----------
            //$cacheKey = /* existing key */

            if ($bypass) {
                \Cache::forget($cacheKey);
            }
            $had = \Cache::has($cacheKey); // to report HIT/MISS

            $payload = Cache::remember($cacheKey, now()->addHours(12), function () use ($dfs, $domain, $loc, $lang, $channels, $from, $to, $buckets, $baseFilters) {
                // month windows
                $months = [];
                for ($d = $from->copy(); $d->lte($to); $d->addMonth()) {
                    $mFrom = $d->toDateString();
                    $mTo   = $d->copy()->addMonth()->toDateString(); // exclusive
                    $months[] = [$mFrom, $mTo, substr($mFrom, 0, 7)];
                }

                // Build tasks: per channel × month × bucket
                $tasks = [];
                foreach ($channels as $chan) {
                    foreach ($months as [$mFrom, $mTo, $ym]) {
                        foreach ($buckets as $b) {
                            $tasks[] = [
                                'tag'                      => $chan . '|' . $ym . '|' . $b['label'],
                                'target'                   => $domain,
                                'target_type'              => 'domain',
                                'include_subdomains'       => true,
                                'location_code'            => $loc,
                                'language_name'            => $lang,
                                'item_types'               => [$chan],      // ['organic'] | ['paid']
                                'limit'                    => 1,
                                'offset'                   => 0,
                                'filters'                  => $this->bucketFiltersForChannel($chan, $baseFilters, (int)$b['min'], (int)$b['max']),
                                'date_from'                => $mFrom,
                                'date_to'                  => $mTo,
                                'include_serp_info'        => false,
                                'include_clickstream_data' => false,
                                // 'tag'                     => $chan . '|' . $ym . '|' . $b['label'],
                                // 'target'                 => $domain,
                                // 'location_code'          => $loc,
                                // 'language_name'          => $lang,
                                // 'item_types'             => [$chan],   // ['organic'] | ['paid']
                                // 'limit'                  => 1,         // only need total_count
                                // 'offset'                 => 0,
                                // 'filters'                => $this->bucketFiltersForChannel($chan, $baseFilters, (int)$b['min'], (int)$b['max']),
                                // 'date_from'              => $mFrom,
                                // 'date_to'                => $mTo,
                                // 'include_serp_info'      => false,
                                // 'include_clickstream_data'=> false,
                                // Optional domain-wide scope (uncomment if desired):
                                // 'target_type'            => 'domain',
                                // 'include_subdomains'     => true,
                            ];
                        }
                    }
                }

                // Fire in chunks
                $raw_data = [];
                $tagToCount = [];
                foreach (array_chunk($tasks, 100) as $chunk) {
                    $json = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/historical', json_encode($chunk))->json();
                    $raw_data[] = $json;
                    foreach (Arr::get($json, 'tasks', []) as $t) {
                        $tag   = Arr::get($t, 'data.tag');
                        $count = (int) Arr::get($t, 'result.0.total_count', 0);
                        if ($tag !== null) $tagToCount[$tag] = $count;
                    }
                }

                // Rebuild per-channel series from the tag map
                $seriesByChannel = [];
                foreach ($channels as $chan) {
                    $rows = [];
                    foreach ($months as [$mFrom, $_mTo, $ym]) {
                        $row = ['date' => $mFrom, 'buckets' => [], 'total' => 0];
                        foreach ($buckets as $b) {
                            $tag = $chan . '|' . $ym . '|' . $b['label'];
                            $c   = $tagToCount[$tag] ?? 0;
                            $row['buckets'][$b['label']] = $c;
                            $row['total'] += $c;
                        }
                        $rows[] = $row;
                    }
                    $seriesByChannel[$chan] = $rows;
                }

                return ['series' => $seriesByChannel, 'raw_data' => $raw_data];
            });

            // ---------- totals per channel (reuse last month) ----------
            $includeTotals = (bool) Arr::get($v, 'include.totals_panel', true);
            $includeSF     = (bool) Arr::get($v, 'include.serp_features_count', false);

            $totals = null;
            if ($includeTotals) {
                $totals = [];
                foreach ($channels as $chan) {
                    $last = end($payload['series'][$chan]) ?: null;
                    $totals[$chan] = $last
                        ? ['buckets' => $last['buckets'], 'total' => $last['total'], 'date' => $last['date']]
                        : ['buckets' => [], 'total' => 0, 'date' => $to->toDateString()];

                    if ($includeSF) {
                        $totals[$chan]['serp_features'] = $this->countSerpFeaturesAny(
                            $dfs, $domain, $loc, $lang, $chan, $baseFilters, $to->toDateString(), $to->copy()->addMonth()->toDateString()
                        );
                    }
                }
            }

            // ---------- response ----------
            $resp = [
                'domain'        => $domain,
                'location_code' => $loc,
                'language_name' => $lang,
                'channels'      => $channels,
                'interval'      => $intrv,
                'date_from'     => $from->toDateString(),
                'date_to'       => $to->toDateString(),
                'rank_buckets'  => $buckets,
                'raw_data'        => $payload['raw_data'],
                'series'        => $payload['series'],   // { organic: [...], paid: [...] }
                'totals'        => $totals,              // { organic: {...}, paid: {...} }
            ];

            if ($debug) {
                $resp['_debug'] = [
                    'points'        => $points,
                    'base_filters'  => $baseFilters,
                    'cache_key'     => $cacheKey,
                ];
            }

            #return response()->json($resp);
            return response()->json($resp)->header('X-Cache', $had ? 'HIT' : 'MISS');

        } catch (\Throwable $e) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'type'    => class_basename($e),
                ],
            ], 502);
        }
    }

    // ================= helpers =================

    private function resolveRange(?string $preset, ?string $from, ?string $to): array
    {
        if ($from && $to) return [Carbon::parse($from), Carbon::parse($to)];
        $now = now()->startOfMonth();
        $preset = $preset ?: '1Y';
        return match ($preset) {
            '3M'  => [$now->copy()->subMonths(2), $now],
            '6M'  => [$now->copy()->subMonths(5), $now],
            '1Y'  => [$now->copy()->subMonths(11), $now],
            '2Y'  => [$now->copy()->subMonths(23), $now],
            'ALL' => [$now->copy()->subYears(8), $now],
            default => [$now->copy()->subMonths(11), $now],
        };
    }

    private function monthsBetween(Carbon $from, Carbon $to): int
    {
        return ($to->year - $from->year) * 12 + ($to->month - $from->month);
    }

    /** Base DFS filters: min volume + branded/non-branded. */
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

    /**
     * Channel-aware rank filters.
     * - organic: rank_group in [min..max] (works with your current organic logic)
     * - paid: OR(ad_position in [min..max], rank_group in [min..max]) for robustness
     */
    private function bucketFiltersForChannel(string $channel, $baseFilters, int $min, int $max)
{
    if ($channel === 'organic') {
        $rank = [
            ['ranked_serp_element.rank_group', '>=', $min],
            'and',
            ['ranked_serp_element.rank_group', '<=', $max],
        ];
    } else { // paid
        $byAd = [
            ['ranked_serp_element.ad_position', '>=', $min],
            'and',
            ['ranked_serp_element.ad_position', '<=', $max],
        ];
        $byGroup = [
            ['ranked_serp_element.rank_group', '>=', $min],
            'and',
            ['ranked_serp_element.rank_group', '<=', $max],
        ];
        $rank = [$byAd, 'or', $byGroup];
    }

    return $baseFilters ? array_merge($baseFilters, ['and'], $rank) : $rank;
}


    /** Optional: count keywords with any SERP feature in a month window. */
    private function countSerpFeaturesAny(
        DataForSeoClient $dfs,
        string $target,
        int $locationCode,
        string $languageName,
        string $channel,
        $baseFilters,
        string $dateFrom,
        string $dateTo
    ): int {
        // Labs: features live at ranked_serp_element.serp_features
        $cond = ['ranked_serp_element.serp_features', '<>', []];
        $filters = $baseFilters ? array_merge($baseFilters, ['and', $cond]) : [$cond];
    
        $task = [[
            'target'              => $target,
            'target_type'         => 'domain',
            'include_subdomains'  => true,
            'location_code'       => $locationCode,
            'language_name'       => $languageName,
            'item_types'          => [$channel],
            'limit'               => 1,
            'offset'              => 0,
            'filters'             => $filters,
            'date_from'           => $dateFrom,
            'date_to'             => $dateTo,
            'include_serp_info'   => true,
        ]];
    
        // use historical for a bounded month window
        $json = $dfs->postRaw('/v3/dataforseo_labs/google/ranked_keywords/historical', json_encode($task))->json();
    
        return (int) Arr::get($json, 'tasks.0.result.0.total_count', 0);
    }
    
}
