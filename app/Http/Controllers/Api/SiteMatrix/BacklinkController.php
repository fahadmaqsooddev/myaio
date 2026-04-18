<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SiteMetric;
use Illuminate\Support\Carbon;

class BacklinkController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'domain' => ['nullable', 'string'],
        ]);

        $target = $this->normalizeDomain($validated['domain'] ?? 'podium.com');
        $limit  = (int) ($validated['limit'] ?? 100);

        // Lookup from database
        $siteMetric = SiteMetric::where('domain', $target)->first();
        $now = Carbon::now();

        $isStale = true;
        if ($siteMetric && $siteMetric->backlinks && $siteMetric->backlinks_fetched_at) {
            $diffInDays = $siteMetric->backlinks_fetched_at->diffInDays($now);
            $isStale = $diffInDays > 7;
        }

        // If not found or stale, fetch from API
        if (!$siteMetric || $isStale) {
            $taskBody = [
                'target'                     => $target,
                'backlinks_status_type'      => 'live',
                'include_subdomains'         => $validated['include_subdomains'] ?? true,
                'exclude_internal_backlinks' => $validated['exclude_internal_backlinks'] ?? true,
                'include_indirect_links'     => $validated['include_indirect_links'] ?? true,
                'mode'                       => 'as_is',
                'limit'                      => $limit,
                'internal_list_limit'        => 10,
                'rank_scale'                 => 'one_hundred',
            ];

            if (!empty($validated['search_after_token'])) {
                $taskBody['search_after_token'] = $validated['search_after_token'];
            }

            $host     = config('services.dataforseo.host', 'https://api.dataforseo.com');
            $login    = config('services.dataforseo.login', env('DATAFORSEO_LOGIN'));
            $password = config('services.dataforseo.password', env('DATAFORSEO_PASSWORD'));

            try {
                $response = Http::asJson()
                    ->withBasicAuth($login, $password)
                    ->timeout(30)
                    ->post($host . '/v3/backlinks/backlinks/live', [$taskBody]);
            } catch (\Throwable $e) {
                return response()->json([
                    'ok'     => false,
                    'error'  => 'DataForSEO request failed',
                    'detail' => $e->getMessage(),
                ], 502);
            }

            if (!$response->successful()) {
                return response()->json([
                    'ok'     => false,
                    'error'  => 'Non-success response from DataForSEO',
                    'status' => $response->status(),
                    'body'   => $response->json(),
                ], 502);
            }

            $json = $response->json();

            if (($json['status_code'] ?? 0) !== 20000 || empty($json['tasks'][0]['result'][0])) {
                return response()->json([
                    'ok'    => false,
                    'error' => 'Unexpected DataForSEO payload',
                    'meta'  => [
                        'status_code'    => $json['status_code'] ?? null,
                        'status_message' => $json['status_message'] ?? null,
                        'tasks_error'    => $json['tasks_error'] ?? null,
                    ],
                    'raw'   => $json,
                ], 502);
            }

            $task        = $json['tasks'][0];
            $resultBlock = $task['result'][0];

            $siteMetric = SiteMetric::updateOrCreate(
                ['domain' => $target],
                [
                    'backlinks'              => $resultBlock,
                    'backlinks_fetched_at'   => $now,
                ]
            );
        }

        // Prepare response structure
        $resultBlock = $siteMetric->backlinks;

        $rows = array_map(function (array $i) {
            return [
                'source_page' => $i['url_from'] ?? null,
                'ext_links'   => $i['page_from_external_links'] ?? null,
                'int_links'   => $i['page_from_internal_links'] ?? null,
                'anchor'      => $i['anchor'] ?? ($i['alt'] ?? null),
                'target_url'  => $i['url_to_redirect_target'] ?? ($i['url_to'] ?? null),
                'first_seen'  => $i['first_seen'] ?? null,
                'last_seen'   => $i['last_seen'] ?? null,
                'dofollow'    => $i['dofollow'] ?? null,
                'is_indirect' => $i['is_indirect_link'] ?? null,
                'type'        => $i['item_type'] ?? null,
                'rank'        => $i['rank'] ?? null,
                'url_to_status'      => $i['url_to_status_code'] ?? null,
                'page_from_status'   => $i['page_from_status_code'] ?? null,
                'domain_from'        => $i['domain_from'] ?? null,
            ];
        }, $resultBlock['items'] ?? []);

        return response()->json([
            'ok'   => true,
            'meta' => [
                'target'           => $resultBlock['target'] ?? null,
                'mode'             => $resultBlock['mode'] ?? null,
                'items_count'      => $resultBlock['items_count'] ?? count($rows),
                'total_count'      => $resultBlock['total_count'] ?? null,
                'next_token'       => $resultBlock['search_after_token'] ?? null,
                'backlinks_status' => $resultBlock['backlinks_status_type'] ?? null,
            ],
            'rows' => $rows,
        ]);
    }

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('#^https?://#i', '', $value);
        return explode('/', $value)[0];
    }
}
