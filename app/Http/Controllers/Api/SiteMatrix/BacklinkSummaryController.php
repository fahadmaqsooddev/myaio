<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use App\Models\SiteMetric;
use Carbon\Carbon;

class BacklinkSummaryController extends Controller
{
    /**
     * GET /api/site-metrics/summary?domain=podium.com
     * Returns backlinks, referring domains, and referring IPs from Serpstat getSummaryV2
     */
    public function summary(Request $request)
    {
        $data = $request->validate([
            'domain' => ['required', 'string'],
        ]);

        $domain = $this->normalizeDomain($data['domain']);

        // Try to find site_metrics record for this domain
        $siteMetric = SiteMetric::where('domain', $domain)->first();

        $shouldFetchFromApi = false;

        // 1. If not found or null, fetch from API
        if (!$siteMetric || is_null($siteMetric->domain_metrics_summary)) {
            $shouldFetchFromApi = true;
        }
        // 2. If fetched_at is older than 7 days, re-fetch
        elseif ($siteMetric->domain_metrics_summary_fetched_at && Carbon::parse($siteMetric->domain_metrics_summary_fetched_at)->lt(now()->subDays(7))) {
            $shouldFetchFromApi = true;
        }

        // If data is stale or missing, fetch from Serpstat API
        if ($shouldFetchFromApi) {
            $payload = [
                "id"     => "123",
                "method" => "SerpstatBacklinksProcedure.getSummaryV2",
                "params" => [
                    "query"      => $domain,
                    "searchType" => "domain",
                ],
            ];

            $http = Http::withHeaders([
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
            ])->post('https://api.serpstat.com/v4/?token=' . env('SERPSTAT_API_TOKEN'), $payload);

            $response = $http->json();

            if (!$response) {
                return response()->json([
                    'ok'      => false,
                    'message' => 'Serpstat transport error',
                    'status'  => $http->status(),
                    'error'   => $http->body(),
                ], 502);
            }

            if (isset($response['error'])) {
                return response()->json([
                    'ok'      => false,
                    'message' => $response['error']['message'] ?? 'Serpstat error',
                    'code'    => $response['error']['code'] ?? null,
                    'data'    => $response['error']['data'] ?? null,
                ], 502);
            }

            $summary = $response['result']['data'] ?? [];

            $record = [
                'domain'            => $domain,
                'domain_metrics_summary' => $summary,
                'domain_metrics_summary_fetched_at' => now(),
            ];

            // Create or Update the DB row
            if (!$siteMetric) {
                $siteMetric = SiteMetric::create($record);
            } else {
                $siteMetric->update($record);
            }
        } else {
            // Use cached data
            $summary = $siteMetric->domain_metrics_summary;
        }

        // Format the response
        $result = [
            'domain'            => $domain,
            'backlinks'         => $summary['backlinks'] ?? 0,
            'referring_domains' => $summary['referring_domains'] ?? 0,
            'referring_ips'     => $summary['referring_ip_addresses'] ?? 0,
            'source'            => 'serpstat:getSummaryV2',
        ];

        return response()->json(['ok' => true, 'data' => $result]);
    }

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        // strip scheme and paths if user pasted a full URL
        $value = preg_replace('#^https?://#i', '', $value);
        $value = explode('/', $value)[0];
        return strtolower($value);
    }
}
