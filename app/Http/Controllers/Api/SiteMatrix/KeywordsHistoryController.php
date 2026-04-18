<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class KeywordsHistoryController extends Controller
{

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

    
// GET /api/serpstat/keywords-both?domain=podium.com&se=us&page=1&size=100&sort=traff&order=desc

public function getDomainKeywordsHistory(Request $request)
{
    // 1) Validate input (arrays for sort/filters; strict date format)
    $validated = $request->validate([
        'domain'           => ['required', 'string'],
        'se'               => ['sometimes', 'string', 'max:20'], // e.g. 'us' or 'g_us'
        'page'             => ['sometimes', 'integer', 'min:1'],
        'size'             => ['sometimes', 'integer', 'min:1', 'max:1000'],
        'sort'             => ['sometimes', 'array'],
        'sort.date'        => ['sometimes', Rule::in(['asc', 'desc'])],
        'filters'          => ['sometimes', 'array'],
        'filters.date_from'=> ['sometimes', 'date_format:Y-m-d'],
        'filters.date_to'  => ['sometimes', 'date_format:Y-m-d'],
        'during_all_time'  => ['sometimes', 'boolean'], // defaults handled below
    ]);

    $domain = Str::lower($validated['domain']);
    $seCode = $this->toSeCode($validated['se'] ?? 'us'); // 'us' -> 'g_us', passes 'g_us' through
    $page   = $validated['page'] ?? 1;
    $size   = $validated['size'] ?? 100;

    // 2) Build params
    $params = [
        'domain' => $domain,
        'se'     => $seCode,
        'page'   => $page,
        'size'   => $size,
    ];

    if (isset($validated['sort'])) {
        // Example: ["date" => "desc"]
        $params['sort'] = $validated['sort'];
    }

    if (isset($validated['filters'])) {
        // Example: ["date_from" => "2025-01-15", "date_to" => "2025-06-04"]
        $params['filters'] = $validated['filters'];
    }

    // If client didn’t specify, infer during_all_time from having date filters
    $params['during_all_time'] = $validated['during_all_time']
        ?? (!empty($params['filters']) ? false : true);
    $organicRes = $this->callSerpstat('SerpstatDomainProcedure.getDomainsHistory', $params);
    // 3) Call Serpstat v4 (token in URL query)
    // $token = config('services.serpstat.token', env('SERPSTAT_API_TOKEN'));
    // if (!$token) {
    //     return response()->json(['message' => 'Missing SERPSTAT_API_TOKEN'], 500);
    // }

    // $payload = [
    //     'id'     => now()->timestamp,
    //     'method' => 'SerpstatDomainProcedure.getDomainsHistory', // <—
    //     'params' => $params,
    // ];
    // dd($organicRes);

    

    // Return normalized result
    return $organicRes;
}


}