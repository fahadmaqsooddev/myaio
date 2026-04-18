<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\SiteMetric;

class AnchorsController extends Controller
{
    /**
     * GET /api/site-matrix/anchors?domain=example.com[&limit=100][&refresh=1]
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'domain'  => ['required', 'string'],
            'limit'   => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $domain  = $this->normalizeDomain($validated['domain']);
        $limit   = (int)($validated['limit'] ?? 500);

        // 1. Try to get or create SiteMetric for this domain
        $metric = SiteMetric::firstOrNew(['domain' => $domain]);

        // 2. Determine if data is stale (more than 7 days old)
        $isStale = !$metric->anchors || !$metric->anchors_fetched_at || Carbon::parse($metric->anchors_fetched_at)->lt(now()->subDays(7));

        if ($isStale) {
            // Prepare API call
            $endpoint = 'https://api.dataforseo.com/v3/backlinks/anchors/live';

            $task = [
                "target"                     => $domain,
                "backlinks_status_type"      => "live",
                "include_subdomains"         => true,
                "exclude_internal_backlinks" => true,
                "include_indirect_links"     => true,
                "rank_scale"                 => "one_hundred",
                "limit"                      => max(1, min(1000, $limit)),
                "order_by"                   => ["backlinks,desc"],
            ];

            $resp = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode(env('DATAFORSEO_LOGIN') . ':' . env('DATAFORSEO_PASSWORD')),
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post($endpoint, [$task]);

            if ($resp->failed()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Failed to fetch anchors from DataForSEO.',
                    'details' => $resp->json() ?: $resp->body(),
                ], 502);
            }

            $json   = $resp->json();
            $result = $json['result'][0] ?? ($json['tasks'][0]['result'][0] ?? null);
            $items  = $result['items'] ?? [];

            // 3. Store raw JSON in DB
            $metric->anchors = json_encode($result);
            $metric->anchors_fetched_at = now();
            $metric->save();
        }

        // 4. Read from DB
        $data  = json_decode($metric->anchors, true);
        $items = $data['items'] ?? [];

        // 5. Map response for UI
        $mapped = array_map(function ($it) {
            return [
                'anchor'              => $it['anchor'] ?? null,
                'backlinks_count'     => $it['backlinks'] ?? 0,
                'ref_domains_count'   => $it['referring_domains'] ?? 0,
                'first_seen'          => $it['first_seen'] ?? null,
                'last_seen'           => $it['lost_date'] ?? null,
            ];
        }, $items);

        return response()->json([
            'ok'   => true,
            'data' => [
                'domain'       => $domain,
                'items_count'  => count($mapped),
                'anchors'      => $mapped,
                'source'       => $isStale ? 'fresh_api' : 'cache_db',
            ],
        ]);
    }

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('#^https?://#i', '', $value);
        $value = preg_replace('#^www\.#i', '', $value);
        return explode('/', $value)[0];
    }
}
