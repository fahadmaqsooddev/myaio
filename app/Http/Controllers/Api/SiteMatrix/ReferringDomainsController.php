<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SiteMetric;
use Carbon\Carbon;

class ReferringDomainsController extends Controller
{
    /**
     * GET /api/site-metrics/referring-domains?domain=podium.com
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'domain' => ['required', 'string'],
        ]);

        $domain = $this->normalizeDomain($data['domain']);
        $limit  = $data['limit'] ?? 1000;

        // 🧠 Check cache first
        $metric = SiteMetric::firstOrNew(['domain' => $domain]);
        $isStale = !$metric->referring_domains || !$metric->referring_domains_fetched_at
            || Carbon::parse($metric->referring_domains_fetched_at)->lt(now()->subDays(7));

        if (!$isStale) {
            return response()->json([
                'ok' => true,
                'cached' => true,
                'data' => json_decode($metric->referring_domains, true),
            ]);
        }

        // 🛰️ Build Task for API Call
        $task = [
            "target"                     => $domain,
            "backlinks_status_type"      => "live",
            "internal_list_limit"        => 10,
            "include_subdomains"         => true,
            "exclude_internal_backlinks" => true,
            "include_indirect_links"     => true,
            "limit"                      => $limit,
            "rank_scale"                 => "one_hundred",
        ];

        // $url = rtrim(config('services.dataforseo.base_url', 'https://api.dataforseo.com/v3'), '/')
        //      . '/backlinks/referring_domains/live';
        $url = 'https://api.dataforseo.com/v3/backlinks/referring_domains/live';

        $http = Http::withBasicAuth(
                    config('services.dataforseo.login', env('DATAFORSEO_LOGIN')),
                    config('services.dataforseo.password', env('DATAFORSEO_PASSWORD'))
                )
                ->asJson()
                ->acceptJson()
                ->timeout(30)
                ->post($url, [$task]);

        if (!$http->ok()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Transport error from DataForSEO',
                'status'  => $http->status(),
                'error'   => $http->body(),
            ], 502);
        }

        $json = $http->json();
        if (($json['status_code'] ?? 0) !== 20000) {
            return response()->json([
                'ok'    => false,
                'error' => $json['status_message'] ?? 'Unexpected DataForSEO response',
                'meta'  => $json,
            ], 502);
        }

        // ✅ Parse API Response
        $task    = $json['tasks'][0]        ?? [];
        $bucket  = $task['result'][0]       ?? [];
        $items   = $bucket['items']         ?? [];

        // Transform to match frontend
        $rows = array_map(function (array $i) {
            return [
                'authority'  => $i['rank']       ?? null,
                'domain'     => $i['domain']     ?? null,
                'backlinks'  => $i['backlinks']  ?? 0,
                'first_seen' => $i['first_seen'] ?? null,
                'last_seen'  => $i['lost_date']  ?? null,
            ];
        }, $items);

        // 🗃️ Save to DB
        $metric->referring_domains = json_encode($rows);
        $metric->referring_domains_fetched_at = now();
        $metric->save();

        // 🔁 Return Fresh Response
        return response()->json([
            'ok'   => true,
            'cached' => false,
            'data' => $rows,
            'meta' => [
                'target'       => $bucket['target']      ?? $domain,
                'total_count'  => $bucket['total_count'] ?? count($rows),
                'items_count'  => $bucket['items_count'] ?? count($rows),
                'task_id'      => $task['id']            ?? null,
                'result_count' => $task['result_count']  ?? null,
                'cost'         => $task['cost']          ?? ($json['cost'] ?? null),
                'time'         => $task['time']          ?? ($json['time'] ?? null),
            ],
        ]);
    }

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('#^https?://#i', '', $value);
        $value = explode('/', $value)[0];
        return strtolower($value);
    }
}
