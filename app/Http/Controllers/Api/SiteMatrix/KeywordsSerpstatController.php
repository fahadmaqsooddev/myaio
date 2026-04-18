<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\SerpstatKeywordsCache;

class KeywordsSerpstatController extends Controller
{
    // ---------- helpers for canonical JSON + hash (NEW) ----------
    private function isAssoc(array $arr): bool {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
    private function canonicalize(mixed $v) {
        if (!is_array($v)) return $v;
        if ($this->isAssoc($v)) {
            ksort($v);
            foreach ($v as $k => $val) $v[$k] = $this->canonicalize($val);
            return $v;
        }
        return array_map(fn($x) => $this->canonicalize($x), $v);
    }
    private function filtersHash($filters): string {
        $canon = $this->canonicalize(is_array($filters) ? $filters : []);
        return hash('sha256', json_encode($canon, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
    }

    // ---------- DB cache helpers (NEW) ----------
    private function loadKeywordsCache(
        int $user_id, string $domain, string $seCode,
        int $page, int $size, ?string $sort, ?string $order, string $filtersHash
    ): ?array {
        $row = SerpstatKeywordsCache::query()
            ->where(compact('user_id','domain'))
            ->where('se_code', $seCode)
            ->where(compact('page','size'))
            ->where('sort', $sort)
            ->where('order', $order)
            ->where('filters_hash', $filtersHash)
            ->first();
        // $sort ? $row->where('sort', $sort) : $row->whereNull('sort');
        // $order ? $row->where('order', $order) : $row->whereNull('order');
        if (!$row) return null;

        if ($row->updated_at < now()->subDays(7)) return null; // stale

        return $row->payload; // already cast to array
    }

    private function saveKeywordsCache(
        int $userId, string $domain, string $seCode,
        int $page, int $size, ?string $sort, ?string $order, string $filtersHash,
        array $payload
    ): void {
        SerpstatKeywordsCache::upsert([[
            'user_id'      => $userId,
            'domain'       => $domain,
            'se_code'      => $seCode,
            'page'         => $page,
            'size'         => $size,
            'sort'         => $sort,
            'order'        => $order,
            'filters_hash' => $filtersHash,

            'payload'      => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

            // 'payload'      => $payload,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]], ['user_id','domain','se_code','page','size','sort','order','filters_hash'], ['payload','updated_at']);
    }


    private function toSeCode(string $se): string
    {
        $se = strtolower(trim($se));
        if (str_starts_with($se, 'g_')) {
            return $se;
        }
        $map = [
            'us' => 'g_us', 'uk' => 'g_uk', 'ca' => 'g_ca', 'au' => 'g_au',
            'de' => 'g_de', 'fr' => 'g_fr', 'es' => 'g_es', 'it' => 'g_it',
            // add more as needed
        ];
        return $map[$se] ?? 'g_us';
    }

    private function callSerpstat(string $method, array $params): array
    {
        $token  = config('services.serpstat.token');

        #$token = 'ca9f081a522c703dba7845af3aa9cf6c'; 
        // dd($token);
        if (!$token) {
            return [
                'ok' => false,
                'status' => 500,
                'data' => ['message' => 'Missing SERPSTAT_API_TOKEN.'],
            ];
        }


        $payload = [
            // Serpstat v4 RPC-style envelope
            'id'     => now()->timestamp, // any client id
            'method' => $method,
            //'params' => array_merge(['token' => $token], $params),
            'params' => $params,
        ];
        
        try {

            $response = Http::timeout(25)
            ->acceptJson()
            ->asJson()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Token' => $token,  // Serpstat API uses 'Token' header, not Bearer
            ])
            ->post('https://api.serpstat.com/v4/', $payload);
            if (!$response->ok()) {
                return [
                    'ok' => false,
                    'status' => $response->status(),
                    'data' => $response->json() ?: ['message' => 'HTTP error from Serpstat'],
                ];
            }
            
            $json = $response->json();
            // dd($json);
            if (isset($json['error'])) {
                return [
                    'ok' => false,
                    'status' => 400,
                    'data' => $json['error'],
                ];
            }

            return [
                'ok' => true,
                'status' => 200,
                'data' => $json['result'] ?? $json,
            ];
        } catch (\Throwable $e) {
            Log::error('Serpstat call failed', [
                'method' => $method,
                'params' => $params,
                'error'  => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => 500,
                'data' => ['message' => 'Serpstat request failed', 'error' => $e->getMessage()],
            ];
        }
    }

    private function callSerpstatKWInfo(string $method, array $params): array
    {
        $token  = config('services.serpstat.token');

        #$token = 'ca9f081a522c703dba7845af3aa9cf6c'; 
        // dd($token);
        if (!$token) {
            return [
                'ok' => false,
                'status' => 500,
                'data' => ['message' => 'Missing SERPSTAT_API_TOKEN.'],
            ];
        }


        $payload = [
            // Serpstat v4 RPC-style envelope
            'id'     => now()->timestamp, // any client id
            'method' => $method,
            //'params' => array_merge(['token' => $token], $params),
            'params' => $params,
        ];
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
        //  echo $json;
        // dd($payload);

        try {

            $response = Http::timeout(25)
            ->acceptJson()
            ->asJson()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Token' => $token,  // Serpstat API uses 'Token' header, not Bearer
            ])
            ->post('https://api.serpstat.com/v4/', $payload);
            if (!$response->ok()) {
                return [
                    'ok' => false,
                    'status' => $response->status(),
                    'data' => $response->json() ?: ['message' => 'HTTP error from Serpstat'],
                ];
            }
            $json = $response->json();
            // dd($json);
            if (isset($json['error'])) {
                return [
                    'ok' => false,
                    'status' => 400,
                    'data' => $json['error'],
                ];
            }

            return [
                'ok' => true,
                'status' => 200,
                'data' => $json['result'] ?? $json,
            ];
        } catch (\Throwable $e) {
            Log::error('Serpstat call failed', [
                'method' => $method,
                'params' => $params,
                'error'  => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => 500,
                'data' => ['message' => 'Serpstat request failed', 'error' => $e->getMessage()],
            ];
        }
    }
// GET /api/serpstat/keywords-both?domain=podium.com&se=us&page=1&size=100&sort=traff&order=desc
public function getDomainKeywordsBoth(Request $request)
{
    $validated = $request->validate([
        'domain'  => ['required', 'string'],
        'user_id' => ['sometimes','integer'],
        'se'      => ['sometimes', 'string', 'max:10'],
        'page'    => ['sometimes', 'integer', 'min:1'],
        'size'    => ['sometimes', 'integer', 'min:1', 'max:1000'],
        'sort'    => ['sometimes', 'string'],
        'order'   => ['sometimes', Rule::in(['asc', 'desc'])],
        'filters' => [],
    ]);

    $userId = (int)($validated['user_id'] ?? (auth()->id() ?? 0));
    $domain = Str::lower($validated['domain']);
    $seCode = $this->toSeCode($validated['se'] ?? 'us');
    $page   = $validated['page'] ?? 1;
    $size   = $validated['size'] ?? 100;
    // $sort   = $validated['sort'] ?? null;
    // $order  = $validated['order'] ?? null;
    $sort  = isset($validated['sort']) ? (string)$validated['sort'] : null;
    $order = isset($validated['order']) ? (string)$validated['order'] : null; // 'asc'|'desc' or null


    // Base params for both calls
    $base = [
        'domain' => $domain,
        'se'     => $seCode,
        'page'   => $page,
        'size'   => $size,
    ];
    foreach (['sort','order','filters'] as $k) {
        if ($request->filled($k)) {
            $base[$k] = $request->input($k);
        }
    }
    // ---------- Try DB cache (NEW) ----------
    $filtersHash = $this->filtersHash($filters ?? []);
    if ($cached = $this->loadKeywordsCache($userId, $domain, $seCode, $page, $size, $sort, $order, $filtersHash)) {
        // Optionally add a flag to the cached payload
        $cached['source'] = 'cache';
        return response()->json($cached, 200);
    }




    // Call both endpoints (sequential; switch to Http::pool inside callSerpstat if you want parallel)
    $organicRes = $this->callSerpstat('SerpstatDomainProcedure.getDomainKeywords', $base);
    $paidRes    = $this->callSerpstat('SerpstatDomainProcedure.getAdKeywords',     $base);

    // Shape both results consistently; treat 32017 as empty
    $organic = $this->shapeKeywordResult($organicRes, $page, $size);
    $paid    = $this->shapeKeywordResult($paidRes,    $page, $size);

    $arr_of_kw = [];
    $kw_org = $organic["data"];
    foreach ($kw_org as $row) {
        $arr_of_kw[] = $row["keyword"];
    }


    $uniqueKw      = $this->dedupeKeywords($arr_of_kw);
    // dd($arr_of_kw);
    $pl_for_kw_info = [
        "keywords"=> $uniqueKw,
        'se'     => $seCode,
        "withIntents"=> true,
        "sort"=> ["found_results"=> "asc"],
        // "filters" => [],
    ];
    $kw_info = $this->callSerpstatKWInfo('SerpstatKeywordProcedure.getKeywordsInfo', $pl_for_kw_info);
    // dd($kw_info);
    $kw_details = $kw_info["data"];

    $org_kw_objects = [];
    // foreach ($kw_details as $kw_row){
    //     $kw_info_fetched = $this->fetchKWInfo($kw_row);
    //     $collection = collect($kw_org);
    //     $hit = $collection->firstWhere('keyword', $kw_info_fetched[$keyword]);
    //     $kw_info_fetched["traffic"] = $hit["traff"];
    //     $kw_info_fetched["position"] = $hit["position"];

    //     $org_kw_objects[]= $kw_info_fetched;



    //     // foreach($kw_org as $kw_org_row){
    //     //     if ($kw_org_row["keyword"] = $kw_info_fetched[$keyword]){
    //     //         $kw_info_fetched["traffic"] = $kw_org_row["traff"];
    //     //         $kw_info_fetched["position"] = $kw_org_row["position"];
    //     //     }
    //     // }


    // }
    
    $infoRows    = array_map(fn($r) => $this->fetchKWInfo($r), $kw_info['data']['data'] ?? []);
    // dd($organic);
    $domainRows  = $organic['data'] ?? [];
    $finalRows   = $this->mergeKwInfoWithDomain($infoRows, $domainRows);

    $intent_matrices = $this->buildIntentMatrices($infoRows, $domainRows);


    $metrics = $this->getPositions($organic["data"]);

    $responsePayload = [
        'domain'      => $domain,
        'se'          => $seCode,
        'metrics'     => $metrics,
        'organic'     => $finalRows,
        'intent_data' => $intent_matrices,
        'paid'        => $paid,
    ];


    // ---------- Save to DB cache (NEW) ----------
    $this->saveKeywordsCache($userId, $domain, $seCode, $page, $size, $sort, $order, $filtersHash, $responsePayload);

    $responsePayload['source'] = 'live';
    return response()->json($responsePayload, 200);
    // Overall HTTP status: 200 even if one side is empty (common/expected)
    // return response()->json([
    //     'domain'  => $domain,
    //     'se'      => $seCode,
    //     'metrics' => $metrics,
    //     'organic' => $finalRows,
    //     'intent_data' => $intent_matrices,

    //     'paid'    => $paid,
    // ], 200);
}

/**
 * Uniform formatter for Serpstat keyword-list endpoints (organic/paid).
 * - Normalizes "Data not found" (code 32017) to an empty dataset
 * - Keeps other errors visible under 'error'
 */

private function getPositions(array $kw_data) : array
{
    $top3 = 0;
    $top4_10 = 0;
    $top11_20 = 0;
    $top21_50 = 0;

    $top51_100 = 0;
    $org_traffic = 0;
    $org_traffic_cost = 0;
    // $org_kw = 0 
    foreach ($kw_data as $row) {
        $kw_pos = $row["position"];
        $kw_org_cost = $row["cost"];
        $kw_org_traff = $row["traff"];
        if  ($kw_pos >= 1 && $kw_pos <= 3)
            {
                $top3++;
        } elseif ($kw_pos >= 4 && $kw_pos <= 10)
            {
                $top4_10++;
        } elseif ($kw_pos >= 11 && $kw_pos <= 20)
            {
                $top11_20++;
        } elseif ($kw_pos >= 21 && $kw_pos <= 50)
            {
                $top21_50++;
        } elseif ($kw_pos >= 51 && $kw_pos <= 100)
            {
                $top51_100++;
            }
        $org_traffic +=  $kw_org_traff;
        $org_traffic_cost += $kw_org_cost;
    }
    $count = count($kw_data);
    return [
        'organicKeywords' => count($kw_data),
        'organicTraffic' => $org_traffic,
        'organicTrafficCost' => $org_traffic_cost,
        'top3' => $top3,
        'top4-10' => $top4_10,
        'top11-20' => $top11_20,
        'top21-50' => $top21_50,
        'top51-100' => $top51_100,
        
    ];
    


}

// private function getIntents(array $kw_info_data) : array
// {
//     $informational = 0;
//     $navigational = 0;
//     $commercial = 0;
//     $transactional = 0;

//     $inform_traff = 0;
//     $navig_traff = 0;
//     $comm_traff = 0;
//     $trans_traff = 0;    // $org_kw = 0 
//     foreach ($kw_info_data as $row) {
//         $kw_intent = $row["intents"][o];
//         $kw_org_cost = $row["cost"];
//         $kw_org_traff = $row["traff"];
//         if  ($kw_intent = 'informational')
//             { 
//                 $informational += $row["keywords_count"]
//         } elseif ($kw_intent = 'navigational')
//             {
//                 $navigational += $row["keywords_count"];
//         } elseif ($kw_intent = 'commercial')
//             { 
//                 $commercial += $row["keywords_count"];
//         } elseif ($kw_intent = 'transactional')
//             {   $transactional += $row["keywords_count"];
//         } 
//         $org_traffic +=  $kw_org_traff;
//         $org_traffic_cost += $kw_org_cost;
//     }
//     $count = count($kw_data);
//     return [
//         'informational' => $informational,
//         'navigational' => $navigational,
//         'commercial' => $commercial,
//         'transactional' => $transactional,
        
//     ];
    
// }

private function buildIntentMatrices(array $keywordsInfoRows, array $domainRows = []): array
{
    $order = ['informational','navigational','commercial','transactional'];

    $counts  = array_fill_keys($order, 0);
    $traffic = array_fill_keys($order, 0.0);

    $ix = $this->indexDomainRows($domainRows);

    foreach ($keywordsInfoRows as $row) {
        $intent = $this->primaryIntent($row) ?? 'commercial'; // default bucket if missing
        $weight = (isset($row['keywords_count']) && is_numeric($row['keywords_count'])) ? (int)$row['keywords_count'] : 1;

        // Count keywords
        $counts[$intent] += $weight;

        // Compute traffic for this row
        $kwTraffic = null;

        // Prefer explicit traffic on either row
        if (isset($row['traffic']) && is_numeric($row['traffic'])) {
            $kwTraffic = (float)$row['traffic'];
        } elseif (isset($row['traff']) && is_numeric($row['traff'])) {
            $kwTraffic = (float)$row['traff'];
        } else {
            // Look up in domain index
            $k = mb_strtolower(trim((string)($row['keyword'] ?? '')), 'UTF-8');
            $pos = $ix[$k]['position'] ?? null;

            $volume = null;
            if (isset($row['volume']) && is_numeric($row['volume'])) {
                $volume = (int)$row['volume'];
            } elseif (isset($row['region_queries_count']) && is_numeric($row['region_queries_count'])) {
                $volume = (int)$row['region_queries_count'];
            }

            if ($pos && $volume) {
                $kwTraffic = round($volume * $this->ctrForPos($pos), 2);
            }
        }

        if ($kwTraffic !== null) {
            // If the row represents multiple keywords (history aggregates), scale traffic by weight
            $traffic[$intent] += ($weight > 1 ? $kwTraffic * $weight : $kwTraffic);
        }
    }

    $totalKeywords = array_sum($counts);
    $totalTraffic  = array_sum($traffic);

    // Build UI rows in your desired order + formatted strings
    $rows = [];
    foreach ($order as $i) {
        $kw  = $counts[$i];
        $t   = $traffic[$i];
        $pct = $totalKeywords > 0 ? round(($kw / $totalKeywords) * 100, 2) : 0.0;

        $rows[] = [
            'intent'               => ucfirst($i),
            'traffic'              => $t,
            // 'traffic_formatted'    =>               //$this->abbrNumber($t),
            'keywords'             => $kw,
            // 'keywords_formatted'   => $this->abbrNumber($kw),
            'keywords_percent'     => $pct,        // e.g. 62.95
            'keywords_percent_str' => number_format($pct, 2) . ' %',
        ];
    }

    return [
        'total' => [
            'keywords'           => $totalKeywords,
            // 'keywords_formatted' => $this->abbrNumber($totalKeywords),
            'traffic'            => $totalTraffic,
            // 'traffic_formatted'  => $this->abbrNumber($totalTraffic),
        ],
        'rows' => $rows,
    ];
}


private function primaryIntent(array $row): ?string
{
    if (!empty($row['intent']) && is_string($row['intent'])) {
        $i = strtolower($row['intent']);
    } elseif (!empty($row['intents']) && is_array($row['intents'])) {
        $first = $row['intents'][0] ?? null;
        $i = is_string($first) ? strtolower($first)
            : (is_array($first) ? strtolower($first['type'] ?? $first['intent'] ?? '') : '');
    } else {
        $i = '';
    }
    return in_array($i, ['informational','navigational','commercial','transactional'], true) ? $i : null;
}
/** Very simple CTR curve (positions 1..10) for estimating traffic if needed */
private function ctrForPos(int $position): float
{
    $ctr = [0, 0.31, 0.24, 0.18, 0.13, 0.09, 0.06, 0.04, 0.03, 0.02, 0.01];
    $p = max(1, min(10, $position));
    return $ctr[$p];
}

/** Index domain rows by keyword (lowest/best position wins) */
private function indexDomainRows(array $domainRows): array
{
    $ix = [];
    foreach ($domainRows as $r) {
        if (!isset($r['keyword'])) continue;
        $k = mb_strtolower(trim((string)$r['keyword']), 'UTF-8');

        $pos = isset($r['position']) && is_numeric($r['position']) ? (int)$r['position'] : null;
        $row = [
            'position' => $pos,
            'url'      => $r['url'] ?? null,
        ];
        if (isset($r['traffic']) && is_numeric($r['traffic']))      $row['traffic'] = (float)$r['traffic'];
        if (isset($r['traff'])   && is_numeric($r['traff']))        $row['traffic'] = (float)$r['traff'];

        if (!isset($ix[$k]) || ($pos !== null && $pos < ($ix[$k]['position'] ?? PHP_INT_MAX))) {
            $ix[$k] = $row;
        }
    }
    return $ix;
}
// private function fetchKWInfo(array $kw_info): array
// {
//     $keyword = $kw_info["keyword"];
//     $searchIntent = $kw_info["intents"][0];
//     // $currentPos = $kw_info[]
//     $CPC = $kw_info["cost"];
//     $KD = $kw_info["difficulty"];
//     // $Traffic = $kw_info[]



// }
private function shapeKeywordResult(array $res, int $page, int $size): array
{
    // Error path
    if (empty($res['ok']) || $res['ok'] === false) {
        $code    = (int) data_get($res, 'data.code', 0);
        $message = (string) data_get($res, 'data.message', 'Error');

        // 32017 = "Data not found" → empty, ok=true
        if ($code === 32017) {
            return [
                'ok'   => true,
                'data' => [],
                'pagination' => [
                    'page'      => $page,
                    'size'      => $size,
                    'has_more'  => false,
                    'next_page' => null,
                    'total'     => 0,
                ],
                '_debug' => ['notice' => 'no_data_from_serpstat'],
            ];
        }

        // Other errors → return as error block
        return [
            'ok'    => false,
            'error' => ['code' => $code, 'message' => $message],
            'data'  => [],
            'pagination' => [
                'page'      => $page,
                'size'      => $size,
                'has_more'  => false,
                'next_page' => null,
                'total'     => 0,
            ],
        ];
    }

    // Success path
    $result = $res['data'] ?? [];
    $rows   = (array) ($result['data'] ?? []);
    $total  = $result['total'] ?? data_get($result, 'meta.total');

    // Serpstat pages are 1-based here
    $hasMore  = is_numeric($total) ? (($page * $size) < (int) $total) : (count($rows) === $size);
    $nextPage = $hasMore ? $page + 1 : null;

    return [
        'ok'   => true,
        'data' => $rows,
        'pagination' => [
            'page'      => $page,
            'size'      => $size,
            'has_more'  => $hasMore,
            'next_page' => $nextPage,
            'total'     => is_numeric($total) ? (int) $total : null,
        ],
    ];
}

function normalizeKeyword(string $s): string {
    // Decode any HTML entities just in case
    $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Normalize smart quotes to ASCII
    $s = strtr($s, [
        "\u{2018}" => "'", "\u{2019}" => "'", // single quotes
        "\u{201C}" => '"', "\u{201D}" => '"', // double quotes
    ]);

    // Collapse all whitespace to single spaces
    $s = preg_replace('/\s+/u', ' ', $s);

    // Trim and lowercase for canonical comparison
    $s = mb_strtolower(trim($s), 'UTF-8');

    return $s;
}

// Deduplicate while preserving first original appearance
function dedupeKeywords(array $keywords): array {
    $seen = [];
    $out  = [];

    foreach ($keywords as $kw) {
        if (!is_string($kw)) continue;
        $orig = trim($kw);
        if ($orig === '') continue;

        $key = $this->normalizeKeyword($orig);
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $out[] = $orig;   // preserve original casing/spacing of the first occurrence
        }
    }
    return array_values($out);
}

// Optional helper to see what duplicates were present (for debugging/logging)
function findDuplicateCanonicals(array $keywords): array {
    $canonicals = array_map(
        fn($s) => is_string($s) ? normalizeKeyword($s) : '',
        $keywords
    );
    $counts = array_count_values($canonicals);
    return array_keys(array_filter($counts, fn($c) => $c > 1));
}


private function fetchKWInfo(array $kw_info): array
{
    // --- helpers ------------------------------------------------------------
    $num = function ($v, bool $asInt = false) {
        if ($v === null) return null;
        if (!is_numeric($v)) return null;
        return $asInt ? (int)$v : (float)$v;
    };

    $firstIntent = function ($intents) {
        // Accept either: ["informational", "transactional"] OR
        // [{"type":"informational","probability":0.73}, ...]
        if (!is_array($intents) || $intents === []) return null;

        $first = $intents[0] ?? null;
        if ($first === null) return null;

        if (is_array($first)) {
            // Try common keys
            return $first['type'] ?? $first['intent'] ?? (is_string(reset($first)) ? reset($first) : null);
        }
        return is_string($first) ? $first : null;
    };

    $get = fn($key, $default = null) => array_key_exists($key, $kw_info) ? $kw_info[$key] : $default;

    // --- extract ------------------------------------------------------------
    $keyword         = (string)($get('keyword', '') ?? '');
    $intents         = $get('intents', []);                    // array|string[]
    $intentPrimary   = $firstIntent($intents);

    $cpc             = $num($get('cost', null), false);        // CPC
    $kd              = $num($get('difficulty', null), false);  // Keyword difficulty

    // Serpstat's monthly volume (per selected SE/region)
    $volume          = $num($get('region_queries_count', $get('volume', null)), true);

    // Optional/other fields (present in some responses)
    $competition     = $num($get('competition', null), false); // PPC competition (0..1)
    $foundResults    = $num($get('found_results', null), true);
    $serpFeatures    = $get('serp_features', $get('features', null)); // may be array

    // These are NOT provided by getKeywordsInfo; they'll be null unless you merge later.
    $position        = $get('position', $get('pos', null));    // from DomainProcedure.getDomainKeywords
    $traffic         = $get('traffic', null);                  // domain-level traffic per keyword (other endpoints)

    // Build result while keeping 0 values; only drop true nulls.
    $out = [
        'keyword'        => $keyword,
        'intent'         => $intentPrimary,
        'intents'        => is_array($intents) ? $intents : [],
        'cpc'            => $cpc,
        'kd'             => $kd,
        'volume'         => $volume,
        'competition'    => $competition,
        'found_results'  => $foundResults,
        'serp_features'  => $serpFeatures,
        // Will be null unless merged with domain keywords:
        'position'       => $position,
        'traffic'        => $traffic,
    ];

    // Remove only nulls (preserve zeros/false)
    return array_filter($out, static fn($v) => $v !== null);
}

private function mergeKwInfoWithDomain(array $kwInfos, array $domainRows): array
{
    // Index domain rows by normalized keyword → best (lowest) position
    $ix = [];
    foreach ($domainRows as $r) {
        if (!isset($r['keyword'])) continue;
        $k = mb_strtolower(trim((string)$r['keyword']), 'UTF-8');
        $pos = isset($r['position']) && is_numeric($r['position']) ? (int)$r['position'] : null;

        if (!isset($ix[$k]) || ($pos !== null && $pos < ($ix[$k]['position'] ?? PHP_INT_MAX))) {
            $ix[$k] = [
                'position' => $pos,
                'url'      => $r['url'] ?? null,
                'traffic'  => $r['traff'] ?? null, // if provided
            ];
        }
    }

    // Merge into normalized keyword info
    $out = [];
    foreach ($kwInfos as $row) {
        $norm = mb_strtolower(trim((string)($row['keyword'] ?? '')), 'UTF-8');
        $merged = $row;
        if ($norm !== '' && isset($ix[$norm])) {
            $merged['position'] = $ix[$norm]['position'];
            if (!isset($merged['url']) && $ix[$norm]['url'])     $merged['url'] = $ix[$norm]['url'];
            if (!isset($merged['traffic']) && $ix[$norm]['traffic'] !== null) $merged['traffic'] = $ix[$norm]['traffic'];
        }
        $out[] = $merged;
    }
    return $out;
}

}