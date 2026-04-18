<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\CommonBacklinkDomain;
use App\Models\CommonBacklinkUrl;
use Carbon\Carbon;
class BackLinkService
{
    /**
     * Main entrypoint - Get backlinks metrics for a given URL
     */
    public function getBackLinks(Request $request): JsonResponse
    {
        $request->validate([
            'url' => 'required|string',
            'location_code' => 'required|integer',
            'language' => 'required|string',
            'audit_id' => 'required|integer',
        ]);

        try {

            $auditId = $request->input('audit_id');
            $existingDomains = CommonBacklinkDomain::with('backlinks')
                ->where('audit_id', $auditId)
                ->where('updated_at', '>=', Carbon::now()->subDays(7))
                ->get();

            if ($existingDomains->isNotEmpty()) {
                return response()->json([
                    'success' => true,
                    'from_cache' => true,
                    'common_domains' => $existingDomains,
                ], 200);
            } else {
                CommonBacklinkUrl::whereIn('domain_id', $existingDomains->pluck('id'))->delete();
                CommonBacklinkDomain::where('audit_id', $auditId)->delete();
            }

            @set_time_limit(1200);
            $start  = microtime(true);
            $budget = 150.0; // allow more time while staying safe
            $url      = $request->input('url');
            $location_code = $request->input('location_code');
            $language = $request->input('language');
            $minCompetitors = max(2, (int) $request->input('min_competitors', 3));
            $minDomainAuthority = (int) $request->input('min_domain_authority', 0);
            $maxResults = max(1, (int) $request->input('max_results', 20));
            // Backlinks fetching controls
            $backlinksLimit = max(1, (int) $request->input('backlinks_limit', 6));
            $competitorsSample = max(1, (int) $request->input('competitors_sample', 6));
            $includeNofollow = filter_var($request->input('include_nofollow', true), FILTER_VALIDATE_BOOLEAN);
            $maxCompetitors = max(5, (int) $request->input('max_competitors', 12));

            // Step 1: Find competitors (Linking Competitor)
            $competitors = $this->findCompetitors($url, $location_code, $language, $maxCompetitors);
            if (empty($competitors)) {
                return response()->json([
                    'success' => false,
                    'error'   => "No competitors found for {$url}"
                ], 404);
            }

            // Step 2: Get referring domains for each competitor
            $allReferringDomains = $this->getAllReferringDomains($competitors, $start, $budget);

            // Step 3: Find common domains (appearing in N competitors)
            $commonDomains = $this->findCommonDomains($allReferringDomains, $minCompetitors);


            $commonDomains = $this->enrichDomainsWithDA($commonDomains);

            // Apply min DA filter only (excluded domains removed)
            $commonDomains = collect($commonDomains)
                ->filter(function ($d) use ($minDomainAuthority) {
                    $da = (int) ($d['domain_rank'] ?? 0);
                    return $da >= $minDomainAuthority;
                })
                ->values()
                ->all();

            if (empty($commonDomains)) {
                return response()->json([
                    'success' => false,
                    'error'   => "No common referring domains found linking to {$minCompetitors}+ competitors"
                ], 404);
            }


            $start = microtime(true);  // reset timer
            $budget = 600.0;           // separate 2-min window for backlink details
            // Step 4: For each common domain, fetch example backlinks to each competitor
            $detailed = $this->getDetailedBacklinks(
                $commonDomains,
                $competitors,
                $start,
                $budget,
                $backlinksLimit,
                $competitorsSample,
                $includeNofollow,
            );

            // Step 5: Format to UI-friendly structure
            $formatted = $this->formatResultsLikeScreenshot($detailed);

            // Cap to max results
            if (!empty($formatted)) {
                $formatted = array_slice($formatted, 0, $maxResults);
                $this->saveBacklinksToDatabase($formatted,$auditId);
            }

            // Fallback if no detailed backlinks
            if (empty($formatted)) {
                $fallback = collect($commonDomains)
                    ->take($maxResults)
                    ->map(function ($d) {
                        return [
                            'domain' => $d['domain'] ?? '',
                            'domain_authority' => $d['domain_rank'] ?? 0,
                            'competitors_with_links' => $d['competitors_count'] ?? 0,
                            'linking_competitors' => $d['linking_competitors'] ?? [],
                            'backlinks' => []
                        ];
                    })->values()->all();
                $this->saveBacklinksToDatabase($fallback,$auditId);
                $payload = [
                    'success'        => true,
                    'competitors'    => $competitors,
                    'common_domains' => $fallback,
                ];
                return response()->json($payload, 200);
            }

            return response()->json([
                'success'        => true,
                'competitors'    => $competitors,
                'common_domains' => $formatted
            ], 200);

        } catch (Exception $e) {
            Log::error('Error fetching backlinks metrics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch backlinks metrics',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Step 1: Find competitors for a given URL
     */
    private function findCompetitors(string $url, int $location_code, string $language, int $maxCompetitors = 10): array
    {
        $endpoint = 'https://api.dataforseo.com/v3/dataforseo_labs/google/competitors_domain/live';

        $payload = [[
            'target'        => $url,
            'location_code' => $location_code,
            'language_name' => $language,
        ]];

        Log::info("🔍 [findCompetitors] Starting competitor lookup", [
            'url' => $url,
            'location_code' => $location_code,
            'language' => $language,
            'endpoint' => $endpoint,
            'payload' => $payload
        ]);

        try {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->timeout(30)
                ->post($endpoint, $payload);

            if (!$response->successful()) {
                Log::error("❌ [findCompetitors] API request failed", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new Exception("Failed to get competitors: " . $response->body());
            }

            $result = $response->json();
            Log::debug("📩 [findCompetitors] Raw API Response", $result);

            if (($result['status_code'] ?? 0) !== 20000) {
                Log::error("⚠️ [findCompetitors] API returned error status", [
                    'status_code' => $result['status_code'] ?? null,
                    'status_message' => $result['status_message'] ?? null
                ]);
                throw new Exception("Competitors API Error: " . ($result['status_message'] ?? 'Unknown error'));
            }

            $items = $result['tasks'][0]['result'][0]['items'] ?? [];
            $competitors = array_column($items, 'domain');

            Log::info("✅ [findCompetitors] Competitors retrieved successfully", [
                'count' => count($competitors),
                'competitors' => $competitors
            ]);

            return array_slice($competitors, 0, max(1, $maxCompetitors));

        } catch (\Throwable $e) {
            Log::error("💥 [findCompetitors] Exception occurred", [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }


    /**
     * Step 2: Get referring domains for each competitor
     */
    private function getAllReferringDomains(array $competitors, float $start, float $budget): array
    {
        $allReferringDomains = [];

        foreach ($competitors as $i => $competitor) {
            if ((microtime(true) - $start) > $budget) { break; }
            Log::info("Getting referring domains for competitor " . ($i + 1) . "/" . count($competitors) . ": {$competitor}");

            $domains = $this->getReferringDomains($competitor);
            $allReferringDomains[$competitor] = $domains;

            Log::info("Found " . count($domains) . " referring domains for {$competitor}");

            // small delay for API rate limit
            usleep(200000); // 0.2s
        }

        return $allReferringDomains;
    }


    public function getReferringDomains(string $domain)
    {
        try {
            Log::info("Fetching referring domains for: {$domain}");

            $login    = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            $payload = [[
                "target" => $domain,
                "mode" => "as_apex_domain",
                "limit" => 500,
            ]];

            $response = Http::withBasicAuth($login, $password)
                ->withOptions(['connect_timeout' => 5, 'timeout' => 20])
                ->post('https://api.dataforseo.com/v3/backlinks/referring_domains/live', $payload);

            $result = $response->json();
            $items = data_get($result, 'tasks.0.result.0.items', []);

            // Just return domains (no DA yet)
            return collect($items)
                ->map(fn($it) => ['domain' => $it['domain'] ?? $it['referring_domain'] ?? null])
                ->filter(fn($d) => !empty($d['domain']))
                ->values()
                ->all();

        } catch (\Throwable $e) {
            Log::error(__METHOD__ . " error: " . $e->getMessage());
            return [];
        }
    }


 

    /**
    * Step 3: Find domains that appear in multiple competitors' referring domains
    */
    private function findCommonDomains(array $allReferringDomains, int $minCompetitors): array
    {
        $domainCounter     = [];
        $domainDetails     = [];
        $domainCompetitors = [];

        Log::info("🧾 [findCommonDomains] ===== START =====");
        Log::info("🔹 Total competitors received: " . count($allReferringDomains));

        // 🧠 Log full structure of all referring domains for debugging (safe & readable)
        try {
            // Convert to JSON safely with depth & length limits
            $jsonPreview = substr(json_encode($allReferringDomains, JSON_PRETTY_PRINT), 0, 20000); // first 20k chars
            Log::debug("📜 [findCommonDomains] Full All Referring Domains (trimmed preview)", [
                'preview' => $jsonPreview,
                'note' => 'Only first 20k characters logged to avoid oversized payloads'
            ]);
        } catch (\Throwable $e) {
            Log::warning("⚠️ [findCommonDomains] Failed to log allReferringDomains: " . $e->getMessage());
        }

        // Process each competitor's referring domains
        foreach ($allReferringDomains as $competitor => $domains) {
            Log::info("🧩 Processing competitor: {$competitor} | Referring domains: " . count($domains));

            foreach ($domains as $domainInfo) {
                $domain = $domainInfo['domain'] ?? null;
                if (!$domain) continue;

                // Initialize counters if first time seeing this domain
                if (!isset($domainCounter[$domain])) {
                    $domainCounter[$domain] = 0;
                    $domainCompetitors[$domain] = [];
                }

                // Increment number of competitors linking to this domain
                $domainCounter[$domain]++;
                $domainCompetitors[$domain][] = $competitor;

                // Keep the strongest (highest DA) version of the domain
                if (
                    !isset($domainDetails[$domain]) ||
                    ($domainInfo['domain_rank'] ?? 0) > ($domainDetails[$domain]['domain_rank'] ?? 0)
                ) {
                    $domainDetails[$domain] = $domainInfo;
                }

                // Detailed per-domain log
                Log::debug("🔗 Domain found", [
                    'competitor' => $competitor,
                    'domain' => $domain,
                    'domain_rank' => $domainInfo['domain_rank'] ?? 'N/A',
                    'total_occurrences' => $domainCounter[$domain]
                ]);
            }
        }

        Log::info("🧮 [findCommonDomains] Domain counting complete. Total unique domains: " . count($domainCounter));

        // Identify domains common to at least $minCompetitors competitors
        $commonDomains = [];
        foreach ($domainCounter as $domain => $count) {
            if ($count >= $minCompetitors) {
                $details = $domainDetails[$domain];
                $details['competitors_count']   = $count;
                $details['linking_competitors'] = $domainCompetitors[$domain];
                $commonDomains[] = $details;

                Log::info("✅ Common domain detected", [
                    'domain' => $domain,
                    'domain_rank' => $details['domain_rank'] ?? 0,
                    'competitors_with_links' => $count,
                    'linking_competitors' => $domainCompetitors[$domain],
                ]);
            }
        }

        // Sort final results by domain authority descending
        usort($commonDomains, fn($a, $b) => ($b['domain_rank'] ?? 0) <=> ($a['domain_rank'] ?? 0));

        Log::info("🏁 [findCommonDomains] Total common domains: " . count($commonDomains));

        try {
            // Log a trimmed version of the final common domains
            $jsonCommon = substr(json_encode($commonDomains, JSON_PRETTY_PRINT), 0, 10000);
            Log::debug("📊 [findCommonDomains] Common Domains Preview", [
                'preview' => $jsonCommon,
                'note' => 'Trimmed to 10k chars for readability'
            ]);
        } catch (\Throwable $e) {
            Log::warning("⚠️ [findCommonDomains] Failed to log common domains: " . $e->getMessage());
        }

        Log::info("🧾 [findCommonDomains] ===== END =====");
        return $commonDomains;
    }




    /**
     * Step 4: Get detailed backlinks for common domains using backlinks API
     */
    private function getDetailedBacklinks(
    array $commonDomains,
    array $competitors,
    float $start,
    float $budget,
    int $backlinksLimit = 5,
    int $competitorsSample = 6,
    bool $dofollowOnly = true,
    ): array
    {
        $detailedResults = [];

        Log::info("🔍 [getDetailedBacklinks] START — Total Common Domains: " . count($commonDomains));

        foreach ($commonDomains as $index => $domainInfo) {
            if ((microtime(true) - $start) > $budget) {
                Log::warning("⏳ [getDetailedBacklinks] Time budget exceeded — stopping at domain #{$index}");
                break;
            }

            $domain = $domainInfo['domain'];
            Log::info("🌐 Processing common domain " . ($index + 1) . "/" . count($commonDomains) . ": {$domain}");

            $domainResult = [
                'domain' => $domain,
                'domain_authority' => $domainInfo['domain_rank'] ?? null,
                'competitors_with_links' => $domainInfo['competitors_count'] ?? 0,
                'linking_competitors' => $domainInfo['linking_competitors'] ?? [],
                'backlinks' => [],
            ];

            // Track per-domain backlink count
            $totalBacklinksForDomain = 0;
            $domainCompetitors = $domainInfo['linking_competitors'] ?? [];
            if (empty($domainCompetitors)) {
                Log::info("⚠️ No linking competitors listed for {$domain}");
                continue;
            }

            foreach (array_slice($domainCompetitors, 0, $competitorsSample) as $competitorIndex => $competitor) {
              
                Log::info("🔗 Fetching backlinks from {$domain} → {$competitor} (sample " . ($competitorIndex + 1) . ")");
                $backlinks = $this->getBacklinksFromDomainToCompetitor($domain, $competitor, 1, $dofollowOnly, 'as_apex_domain');

                // Try alternate modes if empty
                if (empty($backlinks)) {
                    foreach (['domain', 'subdomains', 'url'] as $modeAlt) {
                        if ((microtime(true) - $start) > $budget) break;
                        Log::debug("🌀 Retrying {$domain} → {$competitor} with mode={$modeAlt}");
                        $backlinks = $this->getBacklinksFromDomainToCompetitor($domain, $competitor, $backlinksLimit, $dofollowOnly, $modeAlt);
                        if (!empty($backlinks)) break;
                    }
                }

                // Fallback to referring pages
                if (empty($backlinks)) {
                    Log::info("🪶 Fallback: referring_pages API for {$domain} → {$competitor}");
                    $backlinks = $this->getReferringPagesFromDomainToCompetitor($domain, $competitor, $backlinksLimit, $dofollowOnly);
                }

                // Store backlinks and log details
                foreach ($backlinks as $bIndex => $backlink) {
                    $pageAuthority = $this->getPageAuthority($backlink['url_from']);
                    $domainResult['backlinks'][] = [
                        'backlink_url' => $backlink['url_from'] ?? '',
                        'page_authority' => $pageAuthority, // <-- Real PA from API
                        'competitor' => $competitor,
                        'anchor_text' => $backlink['anchor'] ?? '',
                        'first_seen' => $backlink['first_seen'] ?? '',
                        'url_to' => $backlink['url_to'] ?? '',
                    ];

                    $totalBacklinksForDomain++;
                    Log::debug("🔸 [Backlink] {$domain} → {$competitor}", [
                        'url_from' => $backlink['url_from'] ?? '',
                        'url_to' => $backlink['url_to'] ?? '',
                        'anchor' => $backlink['anchor'] ?? '',
                        'page_rank' => $backlink['page_rank'] ?? '',
                        'first_seen' => $backlink['first_seen'] ?? '',
                    ]);
                }

                Log::info("✅ Collected " . count($backlinks) . " backlinks from {$domain} → {$competitor}");
            }

            // Append results for this domain
            if (!empty($domainResult['backlinks'])) {
                $detailedResults[] = $domainResult;
                Log::info("📊 Completed domain {$domain}: {$totalBacklinksForDomain} backlinks total");
            } else {
                Log::info("⚠️ No backlinks found for {$domain}");
            }

            // Rate limiting delay
            if ($index < count($commonDomains) - 1) {
                usleep(150000);
            }
        }

        Log::info("🏁 [getDetailedBacklinks] END — Processed " . count($detailedResults) . " domains total.");

        try {
            // Log trimmed JSON summary
            $jsonPreview = substr(json_encode($detailedResults, JSON_PRETTY_PRINT), 0, 15000);
            Log::debug("📋 [getDetailedBacklinks] Detailed Backlink Results Preview", [
                'preview' => $jsonPreview,
                'note' => 'Trimmed to 15k chars for readability'
            ]);
        } catch (\Throwable $e) {
            Log::warning("⚠️ Failed to log backlink results preview: " . $e->getMessage());
        }

        return $detailedResults;
    }


    /**
     * Get specific backlinks from domain to competitor using backlinks API
     */
    /**
     * Get specific backlinks from a referring domain to a competitor using DataForSEO API.
     */
    private function getBacklinksFromDomainToCompetitor(
        string $referringDomain,
        string $targetCompetitor,
        int $limit = 1,
        bool $dofollowOnly = true,
        string $mode = 'as_apex_domain'
    ): array
    {
        $url = 'https://api.dataforseo.com/v3/backlinks/backlinks/live';

        // Normalize competitor domain (strip scheme and www)
        $host = parse_url($targetCompetitor, PHP_URL_HOST) ?: $targetCompetitor;
        $host = preg_replace('/^www\./i', '', strtolower($host));

        $postData = [[
            'target' => $host,
            'limit' => $limit,
        ]];

        $login    = env('DATAFORSEO_LOGIN');
        $password = env('DATAFORSEO_PASSWORD');

        Log::info("🔍 [getBacklinksFromDomainToCompetitor] Fetching backlinks", [
            'referring_domain' => $referringDomain,
            'target_competitor' => $host,
            'limit' => $limit,
            'mode' => $mode,
            'dofollow_only' => $dofollowOnly,
            'endpoint' => $url,
        ]);

        try {
            $response = Http::withBasicAuth($login, $password)
                ->withOptions(['connect_timeout' => 10, 'timeout' => 30])
                ->post($url, $postData);

            $status = $response->status();
            $body = mb_substr($response->body(), 0, 1000);

            Log::debug("📩 [getBacklinksFromDomainToCompetitor] Raw API response (trimmed)", [
                'status' => $status,
                'body_snippet' => $body,
            ]);

            $result = $response->json();

            if (!$response->successful() || ($result['status_code'] ?? 0) !== 20000) {
                Log::warning("⚠️ [getBacklinksFromDomainToCompetitor] API returned error", [
                    'referring_domain' => $referringDomain,
                    'target_competitor' => $host,
                    'status_code' => $result['status_code'] ?? $status,
                    'status_message' => $result['status_message'] ?? 'Unknown',
                ]);
                return [];
            }

            $items = data_get($result, 'tasks.0.result.0.items', []);
            $count = count($items);

            Log::info("✅ [getBacklinksFromDomainToCompetitor] Retrieved {$count} backlinks", [
                'referring_domain' => $referringDomain,
                'target_competitor' => $host,
            ]);

            // Detailed backlinks logging (trimmed)
            foreach ($items as $i => $it) {
                if ($i >= 10) break; // Avoid flooding logs
                Log::debug("🔗 [Backlink {$i}] {$referringDomain} → {$host}", [
                    'url_from' => $it['url_from'] ?? '',
                    'url_to' => $it['url_to'] ?? '',
                    'anchor' => mb_substr($it['anchor'] ?? '', 0, 80),
                    'page_rank' => $it['page_rank'] ?? null,
                    'first_seen' => $it['first_seen'] ?? null,
                ]);
            }

            // Normalize and filter valid backlinks
            $normalized = collect($items)
                ->map(fn($it) => [
                    'url_from'   => $it['url_from'] ?? '',
                    'url_to'     => $it['url_to'] ?? $host,
                    'anchor'     => $it['anchor'] ?? '',
                    'first_seen' => $it['first_seen'] ?? '',
                    'page_rank'  => $it['page_rank'] ?? 0,
                ])
                ->filter(fn($r) => !empty($r['url_from']))
                ->values()
                ->all();

            Log::info("📊 [getBacklinksFromDomainToCompetitor] Completed normalization", [
                'domain' => $referringDomain,
                'competitor' => $host,
                'final_count' => count($normalized),
            ]);

            return $normalized;

        } catch (\Throwable $e) {
            Log::error("💥 [getBacklinksFromDomainToCompetitor] Exception occurred", [
                'referring_domain' => $referringDomain,
                'target_competitor' => $host,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return [];
        }
    }



    /**
     * Fallback strategy: get referring pages from a domain to a competitor using referring_pages API
     */
    private function getReferringPagesFromDomainToCompetitor(
        string $referringDomain,
        string $targetCompetitor,
        int $limit = 5,
        bool $dofollowOnly = true
    ): array
    {
        $url = 'https://api.dataforseo.com/v3/backlinks/referring_pages/live';

        $postData = [[
            'target' => $targetCompetitor,
            'mode' => 'as_apex_domain',
            'limit' => max(1, min($limit, 50)),
            'order_by' => ['page_rank,desc']
        ]];

        $login    = env('DATAFORSEO_LOGIN');
        $password = env('DATAFORSEO_PASSWORD');

        try {
            $response = Http::withBasicAuth($login, $password)
                ->withOptions(['connect_timeout' => 10, 'timeout' => 30])
                ->post($url, $postData);

            if (!$response->successful()) {
                Log::warning("Referring pages API request failed for {$targetCompetitor} from {$referringDomain}");
                return [];
            }

            $result = $response->json();
            if (($result['status_code'] ?? 0) !== 20000) {
                Log::warning("Referring pages API non-20000 status for {$targetCompetitor} from {$referringDomain}: " . ($result['status_message'] ?? 'unknown'));
                return [];
            }

            $items = data_get($result, 'tasks.0.result.0.items', []);
            if (empty($items)) {
                Log::info("Referring pages API returned 0 items for {$targetCompetitor} from {$referringDomain} (dofollowOnly=" . ($dofollowOnly ? 'true' : 'false') . ")");
                return [];
            }

            // Normalize to backlink-like structure used elsewhere
            return collect($items)->map(function ($it) use ($targetCompetitor) {
                return [
                    'url_from' => $it['url'] ?? ($it['page'] ?? ''),
                    'url_to' => $it['target'] ?? $targetCompetitor,
                    'anchor' => $it['anchor'] ?? ($it['title'] ?? ''),
                    'first_seen' => $it['first_seen'] ?? '',
                    'page_rank' => $it['page_rank'] ?? ($it['rank'] ?? 0),
                ];
            })->filter(fn($r) => !empty($r['url_from']))->values()->all();
        } catch (\Throwable $e) {
            Log::error(__METHOD__ . " error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Step 5: Format results to match the screenshot layout
     */
    private function formatResultsLikeScreenshot(array $detailedResults): array
    {
        $formattedData = [];

        foreach ($detailedResults as $domainData) {
            // Create main domain entry
            $domainEntry = [
                'domain' => $domainData['domain'],
                'domain_authority' => $domainData['domain_authority'],
                'competitors_with_links' => $domainData['competitors_with_links'],
                'backlinks' => []
            ];

            // Group backlinks by competitor for better organization
            $competitorBacklinks = [];
            foreach ($domainData['backlinks'] as $backlink) {
                $competitor = $backlink['competitor'];
                if (!isset($competitorBacklinks[$competitor])) {
                    $competitorBacklinks[$competitor] = [];
                }
                $competitorBacklinks[$competitor][] = $backlink;
            }

            // Format each backlink with competitor information
            foreach ($competitorBacklinks as $competitor => $backlinks) {
                foreach ($backlinks as $backlink) {
                    $domainEntry['backlinks'][] = [
                        'backlink_url' => $backlink['backlink_url'],
                        'page_authority' => $backlink['page_authority'],
                        'competitor_domain' => $competitor,
                    ];
                }
            }
            $formattedData[] = $domainEntry;
        }
        return $formattedData;
    }

    /**
     * Save backlinks into DB
     */
    private function saveBacklinksToDatabase(array $formatted, int $auditId): void
    {
        foreach ($formatted as $domainData) {
            $domain = CommonBacklinkDomain::updateOrCreate(
                [
                    'audit_id' => $auditId,
                    'domain'   => $domainData['domain']
                ],
                [
                    'domain_authority'       => $domainData['domain_authority'] ?? null,
                    'competitors_with_links' => $domainData['competitors_with_links'] ?? 0,
                ]
            );

            // ✅ Guard clause: skip if backlinks array is empty or malformed
            if (empty($domainData['backlinks']) || !is_array($domainData['backlinks'])) {
                Log::warning("Skipping domain with no backlinks: {$domainData['domain']}");
                continue;
            }

            foreach ($domainData['backlinks'] as $backlink) {
                if (empty($backlink['backlink_url'])) {
                    Log::warning("Skipping invalid backlink for domain: {$domainData['domain']}", $backlink);
                    continue;
                }

                CommonBacklinkUrl::updateOrCreate(
                    [
                        'backlink_url' => $backlink['backlink_url'],
                        'domain_id'    => $domain->id,
                    ],
                    [
                        'page_authority'   => $backlink['page_authority'] ?? null,
                        'competitor_domain'=> $backlink['competitor_domain'] 
                                            ?? $backlink['competitor'] 
                                            ?? null,
                    ]
                );
            }
        }
    }



    /**
     * Fetch Domain Authority (DA) or Domain Rating for a list of common domains.
     */
    private function enrichDomainsWithDA(array $commonDomains): array
    {
        $daApiUrl = env('DA_API_URL');
        $serpApiKey = env('SEOREVIEWTOOL_API_KEY');

        if (empty($daApiUrl) || empty($serpApiKey)) {
            Log::warning("❌ DA API credentials missing — skipping DA enrichment.");
            return $commonDomains;
        }

        Log::info("🎯 Enriching " . count($commonDomains) . " common domains with Domain Authority.");

        $updated = collect($commonDomains)->map(function ($domainData) use ($daApiUrl, $serpApiKey) {
            $domainName = $domainData['domain'] ?? null;
            if (!$domainName) return $domainData;

            try {
                $daResponse = Http::timeout(10)->get($daApiUrl, [
                    'url' => $domainName,
                    'metrics' => 'da',
                    'key' => $serpApiKey,
                ]);

                if ($daResponse->successful()) {
                    $daData = $daResponse->json();
                    $score = $daData['data']['data'][0]['Domain Authority Score'] ?? null;
                    $domainData['domain_rank'] = $score;

                    Log::info("✅ DA fetched for {$domainName}: {$score}");
                } else {
                    Log::warning("⚠️ DA API failed for {$domainName}: " . $daResponse->status());
                }
            } catch (\Throwable $e) {
                Log::error("💥 DA API error for {$domainName}: " . $e->getMessage());
            }

            // Respect API rate limits — short delay
            usleep(200000); // 0.2s
            return $domainData;
        })->toArray();

        return $updated;
    }


    /**
    * Fetch Page Authority (PA) for a specific backlink URL.
    */
    private function getPageAuthority(string $url): ?float
    {
        $apiUrl = env('DA_API_URL');
        $apiKey = env('SEOREVIEWTOOL_API_KEY');

        if (empty($apiUrl) || empty($apiKey) || empty($url)) {
            Log::warning("⚠️ Missing PA API credentials or empty URL — skipping: {$url}");
            return null;
        }

        try {
            $response = Http::timeout(10)->get($apiUrl, [
                'url' => $url,
                'metrics' => 'pa',
                'key' => $apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $score = $data['data']['data'][0]['Page Authority Score'] ?? null;
                Log::info("✅ PA fetched for backlink: {$url}", ['PA' => $score]);
                return $score;
            } else {
                Log::warning("⚠️ PA API failed for {$url} (status {$response->status()})");
                return null;
            }
        } catch (\Throwable $e) {
            Log::error("💥 Error fetching PA for {$url}: " . $e->getMessage());
            return null;
        }
    }



}
