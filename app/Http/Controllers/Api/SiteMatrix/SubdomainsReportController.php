<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use App\Models\SubdomainTraffic;
use Carbon\Carbon;

class SubdomainsReportController extends Controller
{
    public function subdomains(Request $req, DataForSeoClient $dfs)
    {
        $data = $req->validate([
            'domain'        => 'required|string',
            'user_id'       => 'integer',
            'location_code' => 'integer',
            'language_name' => 'string',
            'limit_pages'   => 'integer|min:10|max:5000',
            'channel'       => 'in:organic,paid',
            'debug'         => 'boolean',
            'include_both'  => 'boolean',
            'min_etv'       => 'numeric|min:0',
            'min_keywords'  => 'integer|min:0',
        ]);

        // normalize domain (no scheme/path)
        $userid = $data['user_id'];
        $domain = strtolower(trim($data['domain']));
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = explode('/', $domain)[0];

        $locationCode = $data['location_code'] ?? 2840;   // US
        $languageName = $data['language_name'] ?? 'English';
        $limitPages   = $data['limit_pages'] ?? 1000;
        $channel      = $data['channel'] ?? 'organic';
        $wantDebug    = (bool)($data['debug'] ?? false);

        $includeBoth  = (bool)($data['include_both'] ?? false);
        $minEtv       = array_key_exists('min_etv', $data) ? (float)$data['min_etv'] : null;
        $minKw        = array_key_exists('min_keywords', $data) ? (int)$data['min_keywords'] : null;

        // ---- 1) Labs → Relevant Pages (include subdomains, sort by traffic)
        $payload = [[
            'target'             => $domain,
            'target_type'        => 'domain',      // <— important
            'include_subdomains' => true,          // <— important
            'location_code'      => $locationCode,
            'language_name'      => $languageName,
            'order_by'           => ["metrics.$channel.etv,desc"],
            'limit'              => $limitPages,
            // 'filters'          => [["metrics.$channel.etv",">",0]] // optional
        ]];

        $res        = $dfs->postRaw('/v3/dataforseo_labs/google/relevant_pages/live', json_encode($payload));
        $labs       = $res->json();
        $tasks      = Arr::get($labs, 'tasks', []);
        $task0      = $tasks[0] ?? [];
        $taskRes0   = Arr::get($task0, 'result.0', []);
        $datasetMo  = Arr::get($taskRes0, 'month');
        $items      = Arr::get($taskRes0, 'items', []);

        // If upstream returned nothing, surface why
        if (empty($items)) {
            return response()->json([
                'domain'        => $domain,
                'location_code' => $locationCode,
                'language_name' => $languageName,
                'channel'       => $channel,
                'month'         => $datasetMo,
                'count'         => 0,
                'total_traffic' => 0,
                'subdomains'    => [],
                'upstream'      => [
                    'status_code'    => Arr::get($labs, 'status_code'),
                    'status_message' => Arr::get($labs, 'status_message'),
                    'task_code'      => Arr::get($task0, 'status_code'),
                    'task_message'   => Arr::get($task0, 'status_message'),
                ],
                'debug_payload' => $wantDebug ? $payload : null,
                'raw'           => $wantDebug ? $labs : null,
            ]);
        }

        // Helper to aggregate by subdomain for a given channel
    $aggregate = function(array $items, string $ch, ?float $minEtv, ?int $minKw): array {
        $agg = [];
        $totalTraffic = 0.0;
        foreach ($items as $it) {
            $url = $it['page_address'] ?? null;
            if (!$url) continue;
            $host = parse_url($url, PHP_URL_HOST);
            if (!$host) continue;

            $metrics = Arr::get($it, "metrics.$ch", []);
            $etv     = (float)($metrics['etv'] ?? 0);
            $kwCnt   = (int)  ($metrics['count'] ?? 0);

            // Optional thresholds to drop noise/zeros
            if ($minEtv !== null && $etv < $minEtv) continue;
            if ($minKw  !== null && $kwCnt < $minKw) continue;

            if (!isset($agg[$host])) {
                $agg[$host] = [
                    'subdomain' => $host,
                    'traffic'   => 0.0,
                    'keywords'  => 0,
                    'pages'     => 0,
                ];
            }
            $agg[$host]['traffic']  += $etv;
            $agg[$host]['keywords'] += $kwCnt;
            $agg[$host]['pages']    += 1;
            $totalTraffic           += $etv;
        }

        $rows = array_values($agg);
        usort($rows, fn($a,$b) => $b['traffic'] <=> $a['traffic']);
        foreach ($rows as &$r) {
            $r['traffic_share_pct'] = $totalTraffic > 0 ? round(($r['traffic']/$totalTraffic)*100, 2) : 0.0;
            $r['traffic'] = round($r['traffic'], 1);
        }
        return ['total' => round($totalTraffic, 1), 'rows' => $rows];
    };
    if ($includeBoth) {


        $cachedOrg = $this->loadCachedRollup((int)$userid, $domain, 'organic', $locationCode, $languageName);
        $cachedPd  = $this->loadCachedRollup((int)$userid, $domain, 'paid',    $locationCode, $languageName);

        if ($cachedOrg && $cachedPd) {
            $org = $this->buildResponseFromRows($cachedOrg['rows'], $minEtv, $minKw);
            $pd  = $this->buildResponseFromRows($cachedPd['rows'],  $minEtv, $minKw);

            return response()->json([
                'domain'        => $domain,
                'location_code' => $locationCode,
                'language_name' => $languageName,
                // if months differ, prefer the newer one for display
                'month'         => max($cachedOrg['month'], $cachedPd['month']),
                'organic'       => ['count'=>count($org['rows']), 'total_traffic'=>$org['total'], 'subdomains'=>$org['rows']],
                'paid'          => ['count'=>count($pd['rows']),  'total_traffic'=>$pd['total'],  'subdomains'=>$pd['rows']],
                'source'        => 'cache',
            ]);
        }
        } else {
            $cached = $this->loadCachedRollup((int)$userid, $domain, $channel, $locationCode, $languageName);
            if ($cached) {
                $out = $this->buildResponseFromRows($cached['rows'], $minEtv, $minKw);

                return response()->json([
                    'domain'        => $domain,
                    'location_code' => $locationCode,
                    'language_name' => $languageName,
                    'channel'       => $channel,
                    'month'         => $cached['month'],
                    'count'         => count($out['rows']),
                    'total_traffic' => $out['total'],
                    'subdomains'    => $out['rows'],
                    'source'        => 'cache',
                ]);
            }
        }
        $org = $aggregate($items, 'organic', $minEtv, $minKw);
        $pd  = $aggregate($items, 'paid',    $minEtv, $minKw);



        // persist both datasets
        $this->persistChannelRollup($userid,$domain, 'organic', $locationCode, $languageName, $datasetMo, $org['rows']);
        $this->persistChannelRollup($userid, $domain, 'paid',    $locationCode, $languageName, $datasetMo, $pd['rows']);

        return response()->json([
            'domain'         => $domain,
            'location_code'  => $locationCode,
            'language_name'  => $languageName,
            'month'          => $datasetMo,
            'organic' => [
                'count'          => count($org['rows']),
                'total_traffic'  => $org['total'],
                'subdomains'     => $org['rows'],
            ],
            'paid' => [
                'count'          => count($pd['rows']),
                'total_traffic'  => $pd['total'],
                'subdomains'     => $pd['rows'],
            ],
        ]);
    

    // Single-channel (backward-compatible)
    // $out = $aggregate($items, $channel, $minEtv, $minKw);
    // return response()->json([
    //     'domain'        => $domain,
    //     'location_code' => $locationCode,
    //     'language_name' => $languageName,
    //     'channel'       => $channel,
    //     'month'         => $datasetMo,
    //     'count'         => count($out['rows']),
    //     'total_traffic' => $out['total'],
    //     'subdomains'    => $out['rows'],
    // ]);
}

// ... inside SubdomainsReportController



private function persistChannelRollup(int $userid, string $domain, string $channel, int $locationCode, string $languageName, ?string $datasetMo, array $rows): void
{
    // dataset month from DFS is typically "YYYY-MM-01" or "YYYY-MM-DD". Normalize to first-of-month.
    $monthStart = $datasetMo ? Carbon::parse($datasetMo)->startOfMonth()->toDateString() : Carbon::now()->startOfMonth()->toDateString();

    $now = now();
    $payload = [];
    foreach ($rows as $r) {
        $payload[] = [
            'user_id'            => $userid,
            'domain'             => $domain,
            'subdomain'          => $r['subdomain'],
            'channel'            => $channel,
            'location_code'      => $locationCode,
            'language_name'      => $languageName,
            'month_start'        => $monthStart,
            'pages'              => (int)($r['pages'] ?? 0),
            'keywords'           => (int)($r['keywords'] ?? 0),
            'traffic'            => (float)($r['traffic'] ?? 0),
            'traffic_share_pct'  => (float)($r['traffic_share_pct'] ?? 0),
            'created_at'         => $now,
            'updated_at'         => $now,
        ];
    }

    if (empty($payload)) {
        return;
    }

    DB::transaction(function () use ($payload) {
        SubdomainTraffic::upsert(
            $payload,
            ['user_id','domain','subdomain','channel','location_code','language_name','month_start'], // unique-by
            ['pages','keywords','traffic','traffic_share_pct','updated_at']                 // fields to update
        );
    });
}

// Return latest month rows for a key if updated within the last week.
private function loadCachedRollup(
    int $userid,
    string $domain,
    string $channel,
    int $locationCode,
    string $languageName
): ?array {
    $base = SubdomainTraffic::query()
        ->where('user_id', $userid)
        ->where('domain', $domain)
        ->where('channel', $channel)
        ->where('location_code', $locationCode)
        ->where('language_name', $languageName);

    // get the most recent month we have for this key
    $latestMonth = (clone $base)->max('month_start');
    if (!$latestMonth) return null;

    // pull that month’s rows
    $rows = (clone $base)
        ->whereDate('month_start', $latestMonth)
        ->get([
            'subdomain','pages','keywords','traffic','traffic_share_pct','month_start','updated_at'
        ]);

    if ($rows->isEmpty()) return null;

    // consider the dataset "fresh" if the newest row was updated within 7 days
    $freshSince = now()->subDays(7);
    $newestUpdate = $rows->max('updated_at');
    if ($newestUpdate < $freshSince) return null;

    // normalize output shape used by your existing response
    $arr = $rows->map(fn($r) => [
        'subdomain'          => $r->subdomain,
        'pages'              => (int)$r->pages,
        'keywords'           => (int)$r->keywords,
        'traffic'            => (float)$r->traffic,
        'traffic_share_pct'  => (float)$r->traffic_share_pct,
    ])->all();

    // recompute totals (in case you later filter)
    $total = array_reduce($arr, fn($c,$r) => $c + $r['traffic'], 0.0);
    return [
        'month' => (string)$latestMonth,
        'rows'  => $arr,
        'total' => round($total, 1),
    ];
}

// Apply optional min filters and prepare response shards
private function buildResponseFromRows(array $rows, ?float $minEtv, ?int $minKw): array
{
    if ($minEtv !== null || $minKw !== null) {
        $rows = array_values(array_filter($rows, function($r) use ($minEtv, $minKw) {
            if ($minEtv !== null && ($r['traffic'] ?? 0) < $minEtv) return false;
            if ($minKw  !== null && ($r['keywords'] ?? 0) < $minKw) return false;
            return true;
        }));
    }
    // re-sort by traffic desc and recompute share
    $total = 0.0;
    foreach ($rows as $r) $total += (float)$r['traffic'];
    usort($rows, fn($a,$b) => ($b['traffic'] <=> $a['traffic']));
    $rows = array_map(function($r) use ($total) {
        $r['traffic'] = round((float)$r['traffic'], 1);
        $r['traffic_share_pct'] = $total > 0 ? round(($r['traffic'] / $total) * 100, 2) : 0.0;
        return $r;
    }, $rows);
    return ['rows' => $rows, 'total' => round($total, 1)];
}



}
