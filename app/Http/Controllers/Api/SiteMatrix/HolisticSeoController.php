<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use App\Services\CoreWebVitals;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HolisticSeoController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // Accept either a bare domain or a full URL, then normalize
        $request->validate(['domain' => 'required|string']);
        $raw = trim($request->input('domain'));

        // If no scheme, default to https://
        if (!preg_match('~^https?://~i', $raw)) {
            $raw = 'https://' . $raw;
        }

        // Now ensure it’s a valid URL after normalization
        // (merge and re-validate so Laravel returns 422 if it’s still not a URL)
        $request->merge(['domain' => $raw]);
        $request->validate(['domain' => 'required|url']);

        $url = rtrim($request->input('domain'), '/');

        // Use a cache key unique to the requested (normalized) domain
        $cacheKey = 'holistic_seo_' . md5($url);

        // Cache for 1 hour (3600 seconds). Adjust as needed.
        $ttl = 3600;

        // Return cached result if available
        return Cache::remember($cacheKey, $ttl, function () use ($url) {
            $apiKey = env('SEO_REVIEW_TOOLS_API_KEY');

            // ---------- Technical SEO Audit ----------
            $techScore = null;
            try {
                $techRes = Http::timeout(30)->get(
                    'https://api.seoreviewtools.com/technical-seo-audit/',
                    ['url' => $url, 'key' => $apiKey]
                )->json();
                $overview = $techRes['data']['data']['Overview'] ?? $techRes['data']['Overview'] ?? null;
                if (is_array($overview)) {
                    $techScore = $overview[''] ?? null;
                    if (!is_numeric($techScore)) {
                        foreach ($overview as $v) {
                            if (is_numeric($v)) $techScore = max((int)$v, (int)($techScore ?? 0));
                        }
                    }
                }
            } catch (\Throwable $e) {
                $techScore = null;
            }

            // ---------- Domain Authority ----------
            $domainAuthority = null;
            try {
                $authRes = Http::timeout(30)->get(
                    'https://api.seoreviewtools.com/authority-score/',
                    ['url' => $url, 'metrics' => 'pa|da', 'key' => $apiKey]
                )->json();
                foreach ($authRes['data']['data'] ?? [] as $row) {
                    if (isset($row['Domain Authority Score'])) {
                        $domainAuthority = (int)$row['Domain Authority Score'];
                        break;
                    }
                }
            } catch (\Throwable $e) {
                $domainAuthority = null;
            }

            // ---------- Helpful Content ----------
            $helpfulContentScore = null;
            try {
                $helpRes = Http::timeout(30)->get(
                    'https://api.seoreviewtools.com/helpful-content-analysis/',
                    ['url' => $url, 'key' => $apiKey]
                )->json();
                if (isset($helpRes['data']['helpful content score'])) {
                    $helpfulContentScore = (int)$helpRes['data']['helpful content score'];
                }
            } catch (\Throwable $e) {
                $helpfulContentScore = null;
            }

            // ---------- Core Web Vitals (UX signals) ----------
            $coreWebVitals = app(CoreWebVitals::class)->get($url);

            return response()->json([
                'domain'  => $url,
                'pillars' => [
                    'content'    => $helpfulContentScore,
                    'authority'  => $domainAuthority,
                    'technicals' => $techScore,
                    // Only send the overall UX score
                    'ux_signals' => $coreWebVitals['score']['overall'] ?? 10,
                ],
            ]);
        });
    }
}
