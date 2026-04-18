<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\SiteMetric;
use Carbon\Carbon;

class DomainPagesSummaryController extends Controller
{
    /**
     * GET /api/site-metrics/indexed-pages?domain=example.com[&max_pages=25][&refresh=1]
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'domain'    => ['required', 'string'],
            'max_pages' => ['nullable', 'integer', 'min:1', 'max:50'],
            'refresh'   => ['nullable'],
        ]);

        $domain   = $this->normalizeDomain($validated['domain']);
        $maxPages = (int)($validated['max_pages'] ?? 25);
        $refresh  = filter_var($request->input('refresh'), FILTER_VALIDATE_BOOLEAN);

        // 🔍 Check in site_metrics DB first
        $metric = SiteMetric::where('domain', $domain)->first();
        if (!$refresh && $metric && $metric->indexed_pages && $metric->indexed_pages_fetched_at &&
            Carbon::parse($metric->indexed_pages_fetched_at)->gt(now()->subDays(7))
        ) {
            return response()->json([
                'ok' => true,
                'data' => $metric->indexed_pages,
                'source' => 'database',
            ]);
        }

        $serpApiKey = env('SERPAPI_KEY');
        if (empty($serpApiKey)) {
            return response()->json(['ok' => false, 'error' => 'Missing SERPAPI_KEY in environment.'], 500);
        }

        $dfsLogin = env('DATAFORSEO_LOGIN');
        $dfsPass  = env('DATAFORSEO_PASSWORD');
        if (empty($dfsLogin) || empty($dfsPass)) {
            return response()->json(['ok' => false, 'error' => 'Missing DATAFORSEO_LOGIN or DATAFORSEO_PASSWORD in environment.'], 500);
        }

        $serpTtlMinutes = (int) (env('SERPAPI_CACHE_MINUTES', 360)); // 6h
        $dfsTtlMinutes  = (int) (env('DATAFORSEO_CACHE_MINUTES', 360)); // 6h

        $serpKey = "serp:indexed:{$domain}:{$maxPages}";
        $dfsKey  = "dfs:domain_pages:{$domain}:live:incl_subdomains";

        // --- SerpAPI
        $serpCache = !$refresh ? Cache::get($serpKey) : null;
        $serpSource = 'cache_miss';
        if ($serpCache && isset($serpCache['urls'], $serpCache['pages_followed'])) {
            $indexedUrls = $serpCache['urls'];
            $pagesFollowed = $serpCache['pages_followed'];
            $serpSource = 'cache_hit';
        } else {
            [$indexedUrls, $pagesFollowed, $serpError] = $this->serpApiFetchAllIndexedPages($domain, $serpApiKey, $maxPages);
            if ($serpError) {
                if ($serpCache && isset($serpCache['urls'], $serpCache['pages_followed'])) {
                    $indexedUrls = $serpCache['urls'];
                    $pagesFollowed = $serpCache['pages_followed'];
                    $serpSource = 'cache_fallback';
                } else {
                    return response()->json(['ok' => false, 'error' => ['serpapi' => $serpError]], 502);
                }
            } else {
                Cache::put($serpKey, [
                    'urls' => $indexedUrls,
                    'pages_followed' => $pagesFollowed,
                    'fetched_at' => now()->toIso8601String(),
                ], now()->addMinutes($serpTtlMinutes));
                $serpSource = 'live';
            }
        }

        // --- DataForSEO
        $dfsCache = !$refresh ? Cache::get($dfsKey) : null;
        $dfsSource = 'cache_miss';
        if ($dfsCache && isset($dfsCache['items'])) {
            $dfsItems = $dfsCache['items'];
            $dfsSource = 'cache_hit';
        } else {
            [$dfsItems, $dfsError] = $this->dfsFetchDomainPages($domain, $dfsLogin, $dfsPass, 1000);
            if ($dfsError) {
                if ($dfsCache && isset($dfsCache['items'])) {
                    $dfsItems = $dfsCache['items'];
                    $dfsSource = 'cache_fallback';
                } else {
                    return response()->json(['ok' => false, 'error' => ['dataforseo' => $dfsError]], 502);
                }
            } else {
                Cache::put($dfsKey, [
                    'items' => $dfsItems,
                    'fetched_at' => now()->toIso8601String(),
                ], now()->addMinutes($dfsTtlMinutes));
                $dfsSource = 'live';
            }
        }

        // --- Match logic
        $byPage = $byLocation = $bestByHost = [];
        foreach ($dfsItems as $item) {
            $pageUrl = $item['page'] ?? null;
            if ($pageUrl) {
                $byPage[$this->normalizeUrl($pageUrl)] = $item;
            }
            $locUrl = $item['location'] ?? null;
            if (!empty($locUrl)) {
                $byLocation[$this->normalizeUrl($locUrl)] = $item;
            }
            $host = $this->getHost($pageUrl ?: $locUrl);
            if ($host) {
                $currentBest = $bestByHost[$host]['page_summary']['backlinks'] ?? -1;
                $bk = (int)($item['page_summary']['backlinks'] ?? 0);
                if ($bk > $currentBest) {
                    $bestByHost[$host] = $item;
                }
            }
        }

        $results = [];
        $matched = 0;
        foreach ($indexedUrls as $u) {
            $norm = $this->normalizeUrl($u);
            $host = $this->getHost($u);

            $matchType = 'none';
            $item = $byPage[$norm] ?? null;

            if (!$item && isset($byLocation[$norm])) {
                $item = $byLocation[$norm];
                $matchType = 'redirect_location';
            } elseif ($item) {
                $matchType = 'page';
            } elseif ($host && isset($bestByHost[$host])) {
                $item = $bestByHost[$host];
                $matchType = 'domain_fallback';
            }

            if ($item) {
                $matched++;
                $results[] = [
                    'url' => $u,
                    'referring_domains' => $item['page_summary']['referring_domains'] ?? null,
                    'backlinks' => $item['page_summary']['backlinks'] ?? null,
                    'internal_links' => $item['meta']['internal_links_count'] ?? null,
                    'external_links' => $item['meta']['external_links_count'] ?? null,
                    'last_seen' => $item['fetch_time'] ?? null,
                    'match_type' => $matchType,
                    'matched_page' => $item['page'] ?? null,
                    'matched_domain' => $item['domain'] ?? null,
                ];
            } else {
                $results[] = [
                    'url' => $u,
                    'referring_domains' => null,
                    'backlinks' => null,
                    'internal_links' => null,
                    'external_links' => null,
                    'last_seen' => null,
                    'match_type' => 'none',
                    'matched_page' => null,
                    'matched_domain' => null,
                ];
            }
        }

        // ✅ Save to DB
        $indexedPagesData = [
            'indexed_urls' => $indexedUrls,
            'pages_followed' => $pagesFollowed,
            'dfs_items' => $dfsItems,
            'results' => $results,
            'serp_cache' => $serpSource,
            'dfs_cache' => $dfsSource,
        ];

        $metric = SiteMetric::firstOrNew(['domain' => $domain]);
        $metric->indexed_pages = $indexedPagesData;
        $metric->indexed_pages_fetched_at = Carbon::now();
        $metric->save();

        return response()->json([
            'ok' => true,
            'data' => [
                'domain' => $domain,
                'urls_total' => count($indexedUrls),
                'pages_followed' => $pagesFollowed,
                'matched_count' => $matched,
                'cache' => [
                    'serpapi' => $serpSource,
                    'dataforseo' => $dfsSource,
                ],
                'results' => $results,
            ],
        ]);
    }

    /* =========================
     * Helpers
     * ========================= */

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('#^https?://#i', '', $value);
        $value = preg_replace('#^www\.#i', '', $value);
        return explode('/', $value)[0];
    }

    private function getHost(?string $url): ?string
    {
        if (empty($url)) return null;
        $host = parse_url($url, PHP_URL_HOST);
        return $host ? strtolower($host) : null;
    }

    private function normalizeUrl(string $url): string
    {
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return rtrim($url, "/");
        }
        $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : 'https';
        $host   = strtolower($parts['host']);
        $path   = $parts['path'] ?? '';
        $query  = isset($parts['query']) ? '?' . $parts['query'] : '';
        return $scheme . '://' . $host . rtrim($path, '/') . $query;
    }

    /**
     * SerpAPI: fetch all indexed pages for "site:{domain}", following next_link.
     * Returns: [urls[], pagesFollowedInt, error|null]
     */
    private function serpApiFetchAllIndexedPages(string $domain, string $apiKey, int $maxPages = 25): array
    {
        $urls           = [];
        $visited        = 0;
        $url            = 'https://serpapi.com/search.json';
        $params         = [
            'engine'        => 'google',
            'q'             => 'site:' . $domain,
            'google_domain' => 'google.com',
            'device'        => 'desktop',
            'api_key'       => $apiKey,
        ];

        while ($url && $visited < $maxPages) {
            $resp = empty($params)
                ? Http::timeout(20)->get($url)
                : Http::timeout(20)->get($url, $params);

            if ($resp->failed()) {
                return [[], $visited, $resp->json() ?: $resp->body()];
            }

            $json = $resp->json();
            $visited++;

            foreach (($json['organic_results'] ?? []) as $it) {
                if (!empty($it['link'])) {
                    $urls[] = $it['link'];
                }
            }

            $nextLink = $json['serpapi_pagination']['next_link'] ?? ($json['serpapi_pagination']['next'] ?? null);
            if ($nextLink) {
                // Append api_key for subsequent calls; do not pass $params
                $sep = (parse_url($nextLink, PHP_URL_QUERY) ? '&' : '?');
                $url = $nextLink . $sep . 'api_key=' . urlencode($apiKey);
                $params = [];
            } else {
                $url = null;
                $params = [];
            }
        }

        // De-dupe while preserving order
        $urls = array_values(array_unique($urls));
        return [$urls, $visited, null];
    }

    /**
     * DataForSEO: fetch domain pages for target (limit up to 1000)
     * Returns: [items[], error|null]
     */
    private function dfsFetchDomainPages(string $domain, string $login, string $password, int $limit = 1000): array
    {
        $endpoint = 'https://api.dataforseo.com/v3/backlinks/domain_pages/live';

        $task = [
            "target"                     => $domain,
            "backlinks_status_type"      => "live",
            "include_subdomains"         => true,
            "exclude_internal_backlinks" => true,
            "include_indirect_links"     => true,
            "rank_scale"                 => "one_hundred",
            "limit"                      => max(1, min(1000, $limit)),
            "order_by"                   => ["page_summary.backlinks,desc"],
        ];

        $resp = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($login . ':' . $password),
            'Content-Type'  => 'application/json',
        ])->post($endpoint, [$task]);

        if ($resp->failed()) {
            return [[], $resp->json() ?: $resp->body()];
        }

        $json = $resp->json();

        // Handle both possible envelope shapes from DataForSEO
        $result = $json['result'][0] ?? null;
        if (!$result && isset($json['tasks'][0]['result'][0])) {
            $result = $json['tasks'][0]['result'][0];
        }

        $items = $result['items'] ?? [];
        return [$items, null];
    }
}
