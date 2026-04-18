<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\DataForSeoClient;
use Illuminate\Http\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;

class DataForSeoProxyController extends Controller
{
    public function onPageInstant(Request $request, DataForSeoClient $dfs)
    {
        return $this->forward($request, $dfs, '/v3/on_page/instant_pages');
    }

    public function backlinksSummary(Request $request, DataForSeoClient $dfs)
    {
        return $this->forward($request, $dfs, '/v3/backlinks/summary/live');
    }

    public function whoisOverview(Request $request, DataForSeoClient $dfs)
    {
        return $this->forward($request, $dfs, '/v3/domain_analytics/whois/overview/live');
    }

    private function forward(Request $request, DataForSeoClient $dfs, string $endpoint)
    {
        $raw = $request->getContent();

        // Validate "array of tasks"
        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['error' => 'Invalid JSON'], 422);
        }
        if (!is_array($decoded) || array_values($decoded) !== $decoded) {
            return response()->json([
                'error' => 'Top-level must be a JSON array of tasks, e.g. [{"limit":10, ...}]'
            ], 422);
        }

        try {
            $resp = $dfs->postRaw($endpoint, $raw); // upstream call
            // Pass-through JSON & status
            return response()->json($resp->json(), $resp->status());
        } catch (RequestException $e) {
            $r = $e->response;
            return response()->json([
                'error'  => 'Upstream error',
                'status' => $r->status(),
                'body'   => $r->json() ?? $r->body(),
            ], $r->status());
        } catch (\Throwable $e) {
            Log::error('DataForSEO proxy error', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Unexpected server error'], 500);
        }
    }
}
