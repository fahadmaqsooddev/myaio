<?php

namespace App\Http\Controllers\Api\siteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class siteMatrixController extends Controller
//class WhoisController extends Controller
{
    /**
     * Proxy to DataForSEO Whois Overview (live).
     * Accepts a JSON array payload (e.g. [{ "limit": 100 }]) and forwards it.
     */
    public function overview(Request $request)
    {
        // Basic guard: DataForSEO expects a JSON array of task objects
        $payload = $request->json()->all();
        if (!is_array($payload)) {
            return response()->json([
                'error' => 'Payload must be a JSON array, e.g. [{"limit":100}]',
            ], 422);
        }

        $username = config('services.dataforseo.username', env('DATAFORSEO_USERNAME'));
        $password = config('services.dataforseo.password', env('DATAFORSEO_PASSWORD'));
        $timeout  = (int) env('DATAFORSEO_TIMEOUT', 30);

        if (empty($username) || empty($password)) {
            return response()->json([
                'error' => 'DataForSEO credentials not configured',
            ], 500);
        }

        try {
            $response = Http::timeout($timeout)
                ->withBasicAuth($username, $password)
                ->acceptJson()
                ->asJson()
                ->post('https://api.dataforseo.com/v3/domain_analytics/whois/overview/live', $payload);

            // If DataForSEO returns non-2xx, bubble up status/body
            if ($response->failed()) {
                return response()->json([
                    'error' => 'Upstream error',
                    'status' => $response->status(),
                    'body' => $response->json() ?? $response->body(),
                ], $response->status());
            }

            // Pass-through JSON
            return response()->json($response->json(), 200);

        } catch (RequestException $e) {
            Log::error('DataForSEO request exception', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Request to DataForSEO failed'], 502);
        } catch (\Throwable $e) {
            Log::error('Unexpected error calling DataForSEO', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Unexpected server error'], 500);
        }
    }
}
