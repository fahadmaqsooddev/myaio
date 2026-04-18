<?php

namespace App\Http\Controllers\Api\issue_fixes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use App\Models\SerpstatCompetitorsCache;
use Illuminate\Support\Carbon;


class robotTxtFixController extends Controller
{

    public function fixRobotTxtIssues(Request $request)
    {
        $data = $request->validate([
            'domain'  => 'required|string',
            'content' => 'required|string',
            
        ]);

        $domain = strtolower(trim(preg_replace('~^https?://~', '', $data['domain'])));
        $content = $data['content'];
        $apiKey = config('services.myaio.crawler_key', 'your_secret_api_key');

        $content = str_replace('yourdomain.com', $domain, $content);

        // 2) Ensure there is a reachable sitemap URL in the content (validate/auto-fix)
        [$content, $sitemapUrl, $tried] = $this->ensureValidSitemapInRobots($domain, $content);
        // dd($sitemapUrl);
        if (!$sitemapUrl) {
            // No reachable sitemap found — fail fast with what we tried
            return response()->json([
                'error' => 'No reachable sitemap URL found',
                'tried' => $tried,
            ], 422);
        }

        $payload = [
            "api_key"  => $apiKey,
            "content"  => $content,
        ];
        // $endpoint = $domain.'/wp-json/myaio/v1/generate-sitemap?key=' . $apiKey;
        $endpoint = "https://{$domain}/wp-json/myaio/v1/update-robots";
        // /wp-json/myaio/v1/generate-sitemap?key=your_secret_api_key
        // dd($endpoint);
        $result = Http::post($endpoint, $payload);

        if ($result->successful()) {
            return $result->json();
        }
        
        return response()->json([
            'error' => 'Failed to fetch sitemap',
            'status' => $result->status(),
        ], $result->status());
    }

    private function ensureValidSitemapInRobots(string $domain, string $content): array
    {
        $tried = [];

        // Find all Sitemap: lines in current content
        preg_match_all('/^\s*Sitemap:\s*(\S+)/mi', $content, $m);
        $existingUrls = $m[1] ?? [];

        // First, validate any existing sitemap URLs
        foreach ($existingUrls as $url) {
            $tried[] = $url;
            if ($this->urlReachable($url)) {
                return [$content, $url, $tried];
            }
        }

        // If none are valid, probe common WordPress/SEO plugin locations
        $candidates = $this->commonSitemapCandidates($domain);
        foreach ($candidates as $url) {
            $tried[] = $url;
            if ($this->urlReachable($url)) {
                // Insert or replace the first Sitemap line with a working one
                if (!empty($existingUrls)) {
                    // Replace first occurrence
                    $content = preg_replace(
                        '/^\s*Sitemap:\s*\S+/mi',
                        'Sitemap: ' . $url,
                        $content,
                        1
                    );
                } else {
                    // Append if no Sitemap line exists
                    $content = rtrim($content) . "\nSitemap: {$url}\n";
                }
                return [$content, $url, $tried];
            }
        }

        // None worked
        return [$content, null, $tried];
    }

    /**
     * Build a list of likely sitemap URLs to probe.
     */
    private function commonSitemapCandidates(string $domain): array
    {
        // Try HTTPS first, then HTTP as fallback
        $schemes = ['https', 'http'];

        // Order matters: popular defaults first
        $paths = [
            '/sitemap_index.xml',   // Yoast/RankMath style
            '/sitemap.xml',         // Some setups
            '/wp-sitemap.xml',      // WordPress core sitemap
            '/sitemaps/sitemap.xml' // Custom folder (from your sample)
        ];

        $urls = [];
        foreach ($schemes as $scheme) {
            foreach ($paths as $p) {
                $urls[] = "{$scheme}://{$domain}{$p}";
            }
        }
        return $urls;
    }

    /**
     * Check if a URL is reachable.
     * Accepts 2xx and common redirect (3xx). Falls back to GET if HEAD not allowed.
     */
    private function urlReachable(string $url): bool
    {
        try {
            $resp = Http::timeout(15)->head($url);
            if ($resp->successful() || in_array($resp->status(), [301, 302, 307, 308], true)) {
                return true;
            }
            // Some servers disallow HEAD (405). Try a tiny GET as fallback.
            if ($resp->status() === 405) {
                $get = Http::timeout(15)
                    ->withHeaders([
                        'Range' => 'bytes=0-200',
                        'User-Agent' => 'myaio-bot/1.0',
                    ])->get($url);

                return $get->successful() || in_array($get->status(), [206, 301, 302, 307, 308], true);
            }
        } catch (\Throwable $e) {
            // swallow; treat as not reachable
        }
        return false;
    }
}