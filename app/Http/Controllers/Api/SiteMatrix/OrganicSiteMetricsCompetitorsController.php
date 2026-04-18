<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use App\Models\SerpstatCompetitorsCache;
use Illuminate\Support\Carbon;


class OrganicSiteMetricsCompetitorsController extends Controller
{
    public function organicCompetitorOverview(Request $request)
    {
        $data = $request->validate([
            'domain'  => 'required|string',
            'se'      => 'string', // e.g. 'g_us'
            'size'    => 'integer|min:1|max:100',
            'page'    => 'integer|min:0',
            'debug'   => 'boolean',
        ]);

        $domain = strtolower(trim(preg_replace('~^https?://~', '', $data['domain'])));
        $se     = $data['se'] ?? 'g_us';
        $size   = $data['size'] ?? 100;
        $page   = $data['page'] ?? 0;
        $debug  = (bool)($data['debug'] ?? false);
        $token  = config('services.serpstat.token');

        if (!$token) {
            return response()->json(['error' => 'Missing Serpstat API token'], 500);
        }

        $call = function (string $method, array $params) use ($token) {
            return Http::timeout(30)->acceptJson()->asJson()
                ->post("https://api.serpstat.com/v4/?token=" . $token, [
                    'id' => 1,
                    'method' => $method,
                    'params' => $params
                ])
                ->throw()
                ->json();
        };

        // Fetch competitor data (includes self domain)
        $competitorsRpc = $call('SerpstatDomainProcedure.getOrganicCompetitorsPage', [
            'domain'   => $domain,
            'se'       => $se,
            'page'     => $page,
            'size'     => $size,
            'sorting'  => 'common_keywords,desc',
        ]);

        $hits = Arr::get($competitorsRpc, 'result.data', []);
        $domainRow = collect($hits)->firstWhere('domain', $domain);
        $competitorRows = collect($hits)->reject(fn($row) => $row['domain'] === $domain)->values();

        // Extract metrics from self domain row
        $metrics = [
            'keywords'     => (int)Arr::get($domainRow, 'all.currentValue', 0),
            'traffic'      => (int)Arr::get($domainRow, 'traff', 0),
            'traffic_cost' => 0, // Serpstat doesn't return cost in this endpoint
        ];

        $competitors = [];
        $totalCompetitors = $competitorRows->count();

        foreach ($competitorRows as $row) {
            $competitors[] = [
                'domain'            => $row['domain'],
                'competition_level' => round((float)Arr::get($row, 'relevance', 0)), // Already in %
                'common_keywords'   => (int)Arr::get($row, 'common.currentValue', 0),
                'se_keywords'       => (int)Arr::get($row, 'all.currentValue', 0),
                'traffic'           => (int)Arr::get($row, 'traff', 0),
                'traffic_cost'      => 0,
                'favicon'           => Arr::get($row, 'favicon'),
                '_raw'              => $debug ? $row : null,
            ];
        }

        if (!$debug) {
            foreach ($competitors as &$c) unset($c['_raw']);
        }

        return response()->json([
            'domain' => $domain,
            'metrics' => $metrics,
            'competitors' => $competitors,
            'competitors_total' => $totalCompetitors,  // <-- new field
            'pagination' => [
                'page' => $page,
                'size' => $size,
                'has_more' => count($competitors) === $size,
                'next_page' => (count($competitors) === $size) ? $page + 1 : null,
            ],
            '_debug' => $debug ? [
                'domain_info' => $domainRow,
                'competitor_rpc' => $competitorsRpc,
            ] : null,
        ]);
    }


    private function serpstatCall(string $token, string $method, array $params): array {
        return Http::timeout(30)->acceptJson()->asJson()
            ->post("https://api.serpstat.com/v4/?token={$token}", [
                'id' => 1,
                'method' => $method,
                'params' => $params,
            ])->throw()->json();
    }
    // helper: get paid keywords total for the domain (to know if PPC exists)
    private function getPaidKeywordsTotal(string $token, string $domain, string $se): int {
        $rpc = $this->serpstatCall($token, 'SerpstatDomainProcedure.getAdKeywords', [
            'domain' => $domain,
            'se'     => $se,
            'page'   => 0,
            'size'   => 1, // we only need the total
        ]);
        // most v4 methods expose total under result.total or result.meta.total
        return (int) (data_get($rpc, 'result.total')
                ?? data_get($rpc, 'result.meta.total')
                ?? 0);
    }    

    // Serialize for upsert (upsert bypasses casts)
    private function saveCompetitorsCache(
        int $userId,
        string $kind,
        string $domain,
        string $seCode,
        int $page,
        int $size,
        array $payload
    ): void {
        SerpstatCompetitorsCache::upsert([[
            'user_id'  => $userId,
            'kind'     => $kind,
            'domain'   => $domain,
            'se_code'  => $seCode,
            'page'     => $page,
            'size'     => $size,
            'payload'  => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'created_at' => now(),
            'updated_at' => now(),
        ]], ['user_id','kind','domain','se_code','page','size'], ['payload','updated_at']);
    }

    private function loadCompetitorsCache(
        int $userId,
        string $kind,
        string $domain,
        string $seCode,
        int $page,
        int $size
    ): ?array {
        $row = SerpstatCompetitorsCache::query()
            ->where('user_id', $userId)
            ->where('kind', $kind)
            ->where('domain', $domain)
            ->where('se_code', $seCode)
            ->where('page', $page)
            ->where('size', $size)
            ->first();
    
        if (!$row) return null;
        if (!($row->updated_at instanceof Carbon)) return null;
        if ($row->updated_at->lt(now()->subDays(7))) return null; // stale
    
        return $row->payload; // thanks to $casts, already array
    }

    // convenience: strip debug fields before storing
    private function withoutDebug(array $payload): array {
        $out = $payload;
        unset($out['_debug'], $out['paidRpc']); // anything you don’t wish to persist
        return $out;
    }


    public function organicAndPaidOverview(Request $request)
    {
        $data = $request->validate([
            'domain' => 'required|string',
            'user_id' => 'sometimes|integer',
            'se'     => 'string',              // e.g. 'g_us'
            'size'   => 'integer|min:1|max:1000',
            'page'   => 'integer|min:0',
            'debug'  => 'boolean',
        ]);

        // Normalize
        $userId = (int)($data['user_id']);
        $domain = strtolower(trim(preg_replace('~^https?://~', '', $data['domain'])));
        if (!preg_match('~^https?://~i', $domain)) { $domain = "http://{$domain}"; }
        $domain = parse_url($domain, PHP_URL_HOST) ?: $domain;
        $domain = preg_replace('/^www\./i', '', $domain);
        $se     = $data['se']   ?? 'g_us';
        $size   = $data['size'] ?? 100;
        $page   = $data['page'] ?? 0;
        $debug  = (bool)($data['debug'] ?? false);

        $token  = config('services.serpstat.token');
        if (!$token) {
            return response()->json(['error' => 'Missing Serpstat API token'], 500);
        }
        /// ---------- CACHE: try DB first ----------
        if ($cached = $this->loadCompetitorsCache($userId, 'organic_paid', $domain, $se, $page, $size)) {
            $cached['source'] = 'cache';
            if ($debug) { $cached['_debug'] = ['cached' => true]; }
            return response()->json($cached, 200);
        }

        // ---------- LIVE call ----------
        $call = function (string $method, array $params) use ($token) {
            return Http::timeout(30)->acceptJson()->asJson()
                ->post("https://api.serpstat.com/v4/?token={$token}", [
                    'id'     => 1,
                    'method' => $method,
                    'params' => $params,
                ])
                ->throw()
                ->json();
        };

        // ---- Fetch both datasets ----
        // Organic competitors
        $organicRpc = $call('SerpstatDomainProcedure.getOrganicCompetitorsPage', [
            'domain'  => $domain,
            'se'      => $se,
            'page'    => $page,     // adjust if your plan uses 1-based pages
            'size'    => $size,
            'sorting' => 'common_keywords,desc',
        ]);
        $organic = $this->shapeCompetitors($organicRpc, $domain, $debug, $page, $size, $se);
        // Paid (PPC) competitors
        $paidRpc = $this->serpstatCall($token, 'SerpstatDomainProcedure.getAdsCompetitors', [
            'domain' => $domain,
            'se'     => $se,
            // Serpstat uses 1-based paging here
            'page'   => max(1, (int)$page + 1),
            'size'   => (int)$size,
            // sort is an object: pick what you prefer; intersected is useful
            'sort'   => ['intersected' => 'desc'],
        ]);

        $paidRows  = (array) data_get($paidRpc, 'result.data', []);
        $leftLines = (int) data_get($paidRpc, 'result.summary_info.left_lines', 0);

        // compute a % “competition_level” from intersected overlap (page-normalized)
        $maxIntersected = max(1, collect($paidRows)->max('intersected') ?? 1);

        $paidCompetitors = collect($paidRows)->map(function ($row) use ($maxIntersected, $debug) {
            $intersected = (int) ($row['intersected'] ?? 0);
            return [
                'domain'            => (string) $row['domain'],
                'competition_level' => (int) round(($intersected / $maxIntersected) * 100),
                'common_keywords'   => $intersected,                 // <- overlap in ad keywords
                'se_keywords'       => (int) ($row['keywords'] ?? 0),// competitor PPC keyword count
                'traffic'           => 0,                            // not returned here
                'traffic_cost'      => 0,                            // not returned here
                'favicon'           => "https://www.google.com/s2/favicons?domain=" . $row['domain'],
                '_raw'              => $debug ? $row : null,
            ];
        })->values()->all();

        if (!$debug) { foreach ($paidCompetitors as &$c) unset($c['_raw']); }

        // $paidKeywordsTotal = $this->getPaidKeywordsTotal($token, $domain, $se);
        // $paid = $this->shapeCompetitors(
        //     $paidRpc,
        //     $domain,
        //     $debug,
        //     $page,
        //     $size,
        //     ['keywords' => $paidKeywordsTotal]
        // );
        // if you probed PPC keywords earlier, keep it; otherwise sum of unique (optional)
        $paidKeywordsTotal = $this->getPaidKeywordsTotal($token, $domain, $se); // ok if 0

        $paid = [
            'metrics' => [
                'keywords'     => $paidKeywordsTotal, // PPC total for your domain; 0 if none
                'traffic'      => 0,
                'traffic_cost' => 0,
            ],
            'competitors' => $paidCompetitors,
            'pagination'  => [
                'page'      => (int)$page,
                'size'      => (int)$size,
                // Serpstat exposes remaining rows here
                'has_more'  => $leftLines > 0,
                'next_page' => $leftLines > 0 ? $page + 1 : null,
                'total'     => null, // API doesn’t return total; you could infer if needed
            ],
            '_debug' => $debug ? [
                'summary_info' => data_get($paidRpc, 'result.summary_info'),
                'raw'          => $paidRpc,
            ] : null,
        ];

        $payload = [
            'domain'  => $domain,
            'se'      => $se,
            'organic' => $organic,
            'paid'    => $paid,
            'source'  => 'live',
        ];


        // ---------- CACHE: save sanitized payload ----------
        $this->saveCompetitorsCache($userId, 'organic_paid', $domain, $se, $page, $size, $this->withoutDebug($payload));

        return response()->json($payload, 200);
        // Final response
        // return response()->json([
        //     'domain'  => $domain,
        //     'se'      => $se,
        //     'organic' => $organic,
        //     'paid'    => $paid,
        //     'paidRpc' => $paidRpc,
        // ]);
            }




    // private function shapeCompetitors(array $rpc, string $domain, bool $debug, int $page, int $size, string $se, array $metricsOverride = []): array
    // {
    //     $hits = Arr::get($rpc, 'result.data', []);
    //     $domainRow = collect($hits)->firstWhere('domain', $domain);
    //     $rows = collect($hits)->reject(fn ($r) => ($r['domain'] ?? null) === $domain)->values();
    //     $totalCompetitors = $rows->count();
    //     // default metrics from the "self" row
    //     $metrics = [
    //         'keywords'     => (int) Arr::get($domainRow, 'all.currentValue', 0),
    //         'traffic'      => (int) Arr::get($domainRow, 'traff', 0),
    //         'traffic_cost' => 0,
    //     ];
    //     if ($metricsOverride) {
    //         $metrics = array_replace($metrics, $metricsOverride);
    //     }

    //     $token  = config('services.serpstat.token');
    //     $competitorDomains = collect($rows)->pluck('domain')->map(fn($d) => strtolower($d))->all();
    //     $compSummaries = $this->getDomainSummaries($token, $competitorDomains, $se);


    //     $items = [];
    //     foreach ($rows as $row) {
    //         $d = strtolower($row['domain']);
    //         $rel = (float) Arr::get($row, 'relevance', 0.0);
    //         if ($rel <= 1) { $rel *= 100; } // handle fractional relevance
    //         $items[] = [
    //             'domain'            => (string) $row['domain'],
    //             'competition_level' => (int) round($rel),
    //             'common_keywords'   => (int) Arr::get($row, 'common.currentValue', 0),
    //             'se_keywords'       => (int) Arr::get($row, 'all.currentValue', 0),
    //             'traffic'           => (int) Arr::get($row, 'traff', 0),
    //             // 'traffic_cost'      => 0,
    //             'traffic_cost'      => (float) ($compSummaries[$d]['traffic_cost'] ?? 0.0),
    //             'favicon'           => Arr::get($row, 'favicon'),
    //             '_raw'              => $debug ? $row : null,
    //         ];
    //     }
    //     if (!$debug) { foreach ($items as &$c) unset($c['_raw']); }

    //     $total   = Arr::get($rpc, 'result.total') ?? Arr::get($rpc, 'result.meta.total');
    //     $hasMore = $total !== null ? ((($page + 1) * $size) < (int) $total) : (count($items) === $size);

    //     return [
    //         'metrics'     => $metrics,
    //         'competitors' => $items,
    //         'competitors_total' => $totalCompetitors,  // <-- new field
    //         'pagination'  => [
    //             'page'      => $page,
    //             'size'      => $size,
    //             'has_more'  => $hasMore,
    //             'next_page' => $hasMore ? $page + 1 : null,
    //             'total'     => $total,
    //         ],
    //         '_debug' => $debug ? ['rpc' => $rpc, 'self_row' => $domainRow] : null,
    //     ];
    // }
    private function shapeCompetitors(
        array $rpc,
        string $domain,
        bool $debug,
        int $page,
        int $size,
        string $se,
        array $metricsOverride = []
    ): array {
        $hits      = (array) Arr::get($rpc, 'result.data', []);
        $domainRow = collect($hits)->firstWhere('domain', $domain);
        $rows      = collect($hits)->reject(fn ($r) => ($r['domain'] ?? null) === $domain)->values();
    
        // --- Domain summaries (self + competitors) ---
        $token = config('services.serpstat.token');
        $domainKey = strtolower($domain);
        $competitorDomains = $rows->pluck('domain')->map(fn($d) => strtolower($d))->all();
        $summaryDomains = array_values(array_unique(array_merge([$domainKey], $competitorDomains)));
        $summaries = $summaryDomains
            ? $this->getDomainSummaries($token, $summaryDomains, $se)
            : [];
    
        // --- Metrics (self) ---
        $metrics = [
            'keywords'     => (int) Arr::get($domainRow, 'all.currentValue', 0),
            'traffic'      => (int) Arr::get($domainRow, 'traff', 0),
            'traffic_cost' => (float) ($summaries[$domainKey]['traffic_cost'] ?? 0.0),
        ];
        if ($metricsOverride) {
            $metrics = array_replace($metrics, $metricsOverride);
        }
    
        // --- Items (competitors) ---
        $items = [];
        foreach ($rows as $row) {
            $d = strtolower((string) ($row['domain'] ?? ''));
            $rel = (float) Arr::get($row, 'relevance', 0.0);
            if ($rel <= 1) { $rel *= 100; } // normalize fractional relevance
    
            $items[] = [
                'domain'            => (string) $row['domain'],
                'competition_level' => (int) round($rel),
                'common_keywords'   => (int) Arr::get($row, 'common.currentValue', 0),
                'se_keywords'       => (int) Arr::get($row, 'all.currentValue', 0),
                'traffic'           => (int) Arr::get($row, 'traff', 0),
                'traffic_cost'      => (float) ($summaries[$d]['traffic_cost'] ?? 0.0),
                'favicon'           => Arr::get($row, 'favicon')
                                        ?: ("https://www.google.com/s2/favicons?domain=" . $row['domain']),
                '_raw'              => $debug ? $row : null,
            ];
        }
        if (!$debug) { foreach ($items as &$c) unset($c['_raw']); }
    
        $total   = Arr::get($rpc, 'result.total') ?? Arr::get($rpc, 'result.meta.total');
        $hasMore = $total !== null ? ((($page + 1) * $size) < (int) $total) : (count($items) === $size);
    
        return [
            'metrics'            => $metrics,
            'competitors'        => $items,
            'competitors_total'  => $rows->count(),
            'pagination'         => [
                'page'      => $page,
                'size'      => $size,
                'has_more'  => $hasMore,
                'next_page' => $hasMore ? $page + 1 : null,
                'total'     => $total,
            ],
            '_debug'             => $debug ? ['rpc' => $rpc, 'self_row' => $domainRow] : null,
        ];
    }
    
    // Add this helper:
private function getDomainSummaries(string $token, array $domains, string $se): array {
        // API expects a list
        $rpc = $this->serpstatCall($token, 'SerpstatDomainProcedure.getDomainsInfo', [
            'domains' => array_values($domains),
            'se'      => $se,
        ]);

        $rows = (array) data_get($rpc, 'result.data', []);
        $byDomain = [];
        foreach ($rows as $row) {
            $dom = (string) data_get($row, 'domain', '');
            // Serpstat field names can vary across examples; check a few common variants defensively:
            $trafficCost = data_get($row, 'traff_cost')
                ?? data_get($row, 'traffCost')
                ?? data_get($row, 'cost')
                ?? 0;

            $byDomain[strtolower($dom)] = [
                'traffic'      => (int) (data_get($row, 'traff') ?? 0),
                'traffic_cost' => (float) $trafficCost,
                // include whatever else you may want later
            ];
        }
        return $byDomain;
    }


}
