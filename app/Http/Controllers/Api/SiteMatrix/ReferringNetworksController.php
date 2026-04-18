<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\SiteMetric; // Include your model

class ReferringNetworksController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'domain'        => ['required', 'string'],
            'limit'         => ['nullable', 'integer', 'min:1', 'max:1000'],
            'address_type'  => ['nullable', 'in:ip,subnet'], // default ip
        ]);

        $domain       = $this->normalizeDomain($validated['domain']);
        $limit        = $validated['limit'] ?? 1000;
        $addressType  = $validated['address_type'] ?? 'ip';

        // Fetch existing or create empty
        $metric = SiteMetric::firstOrNew(['domain' => $domain]);

        $isStale = !$metric->referring_ips || !$metric->referring_ips_fetched_at || Carbon::parse($metric->referring_ips_fetched_at)->lt(now()->subDays(7));

        if ($isStale) {
            // Prepare API request
            $endpoint = 'https://api.dataforseo.com/v3/backlinks/referring_networks/live';

            $task = [
                "target"                     => $domain,
                "network_address_type"      => $addressType,
                "limit"                     => $limit,
                "backlinks_status_type"     => "live",
                "internal_list_limit"       => 10,
                "include_subdomains"        => true,
                "exclude_internal_backlinks"=> true,
                "include_indirect_links"    => true,
                "rank_scale"                => "one_hundred",
                "order_by"                  => ["rank,desc"],
            ];

            $resp = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode(env('DATAFORSEO_LOGIN') . ':' . env('DATAFORSEO_PASSWORD')),
                'Content-Type'  => 'application/json',
            ])->post($endpoint, [$task]);

            if ($resp->failed()) {
                return response()->json([
                    'ok'    => false,
                    'error' => $resp->json() ?: $resp->body(),
                ], $resp->status() ?: 500);
            }

            $json = $resp->json();
            $resultNode = $json['tasks'][0]['result'][0] ?? null;

            if (!$resultNode) {
                return response()->json([
                    'ok'   => false,
                    'error'=> 'Malformed response from DataForSEO.',
                    'raw'  => $json,
                ], 502);
            }

            // Update in DB
            $metric->referring_ips = json_encode($resultNode);
            $metric->referring_ips_fetched_at = now();
            $metric->save();
        }

        // Return from DB
        $data = json_decode($metric->referring_ips, true);
        $items = $data['items'] ?? [];

        $mapped = array_map(function ($it) {
            return [
                'ip'                        => $it['network_address'] ?? null,
                'backlinks_count'           => $it['backlinks'] ?? 0,
                'referring_domains_count'   => $it['referring_domains'] ?? 0,
                'first_seen'                => $it['first_seen'] ?? null,
                'last_seen'                 => $it['lost_date'] ?? null,
                'referring_links_countries' => $it['referring_links_countries'] ?? new \stdClass(),
            ];
        }, $items);

        return response()->json([
            'ok'   => true,
            'data' => [
                'domain'       => $data['target'] ?? $domain,
                'address_type' => $addressType,
                'total_count'  => $data['total_count'] ?? count($mapped),
                'items_count'  => $data['items_count'] ?? count($mapped),
                'ips'          => $mapped,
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
