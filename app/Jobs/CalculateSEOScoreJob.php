<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\SeoAuditAdditionalData;
use App\Models\SeoAuditAdditionalDataArchive;
use App\Models\SeoIssue;
use App\Models\SeoPageElementIssue;
use App\Models\SeoPageElementIssueArchive;
use Illuminate\Support\Facades\DB;
use App\Models\SeoPageScore;
use App\Models\SeoScore;
use App\Models\SiteAuditPageExplorer;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Pusher\Pusher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Helpers\GPTPromptsType;
use App\Jobs\GenerateSeoFixesJob;
use App\Jobs\FinalSeoJob;

class CalculateSEOScoreJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $project;
    protected $userId;

    public $timeout = 1800; // 30 minutes for larger sites
    public $tries   = 3;
    public $failOnTimeout = false;


    public function __construct(Project $project, int $userId)
    {
        $this->project = $project;
        $this->userId  = $userId;
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        $progressKey = "seo_score_progress_{$this->project->id}_{$this->userId}";
        cache()->put($progressKey, true, now()->addMinutes(30));
        try {

            $options = [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true
            ];

            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                $options
            );

            // Trigger event
            $pusher->trigger('seo-job', 'start_job_' . $this->userId, [
                'message' => 'SEO Crawler has started scanning your project',
                'status' => 'start'

            ]);

            if ($this->project->status !== 'active') {
                // Project is not active, don't create any DB records
                // Log::info("Project {$this->project->id} is not active. Skipping SEO calculation.");

                // Store a specific response in cache indicating project is inactive
                $cacheKey = "seo_score_result_{$this->project->id}_{$this->userId}";
                cache()->put($cacheKey, [
                    'error'          => true,
                    'status'         => 'inactive',
                    'message'        => 'Project is not active. Please install the MyAIO plugin/crawler first.',
                    'project_status' => $this->project->status,
                ], now()->addMinutes(30));

                // Clear progress flag
                cache()->forget($progressKey);

                // Exit early - no calculation needed
                return;
            }

            $oldSeoScore = SeoScore::where('project_id', $this->project->id)->where('status_for_job', true)->first();
            if ($oldSeoScore) {
                $oldSeoScore->status_for_job = false;
                $oldSeoScore->save();
            }

            // Create initial SEO score record
            $seoScore = SeoScore::create([
                'project_id' => $this->project->id,
                'status'     => 'processing',
            ]);

            // Check if project is still active
            // if ($this->project->status !== 'Active') {
            //     $this->handleInactiveProject($seoScore);
            //     cache()->forget($progressKey); // ADD THIS
            //     return;
            // }

            // Perform the actual SEO analysis
            $result = $this->performSEOAnalysis($seoScore);

            // Update the SEO score record with results
            $seoScore->update($result);

            // Store result in cache for retrieval
            $cacheKey = "seo_score_result_{$this->project->id}_{$this->userId}";
            cache()->put($cacheKey, [
                'id'                          => $seoScore->id,
                'site_score'                  => $seoScore->site_score,
                'total_pages_found'           => $seoScore->total_pages_found,
                'pages_successfully_analyzed' => $seoScore->pages_successfully_analyzed,
                'pages_failed'                => $seoScore->pages_failed,
                'healthy_pages'               => $seoScore->healthy_pages,
                'pages_with_issues'           => $seoScore->pages_with_issues,
                'fixed_issues'                => 0,
                'time_saved_minutes'          => 0,
                'score_confidence'            => $seoScore->score_confidence . '%',
                'status'                      => $seoScore->status,
                'page_scores'                 => $seoScore->pageScores()->get()->map(function ($page) {
                    return [
                        'url'              => $page->url,
                        'type'             => $page->type,
                        'priority'         => $page->priority,
                        'score'            => $page->score,
                        'technical_score'  => $page->technical_score,
                        'content_errors'   => $page->content_errors,
                        'content_warnings' => $page->content_warnings,
                        'crawler_issues'   => $page->crawler_issues,
                        'crawler_critical' => $page->crawler_critical,
                        'crawler_major'    => $page->crawler_major,
                        'crawler_minor'    => $page->crawler_minor,
                    ];
                }),
                'failed_pages'                => $this->getFailedPages($seoScore),
                'summary'                     => [
                    'technical_average'      => $seoScore->technical_average,
                    'errors_total'           => $seoScore->errors_total,
                    'warnings_total'         => $seoScore->warnings_total,
                    'crawler_issues_total'   => $seoScore->crawler_issues_total,
                    'crawler_critical_total' => $seoScore->crawler_critical_total,
                    'crawler_major_total'    => $seoScore->crawler_major_total,
                    'crawler_minor_total'    => $seoScore->crawler_minor_total,
                ],
                'timestamp'                   => $seoScore->created_at->toIso8601String(),
                'created_at'                  => $seoScore->created_at->toIso8601String(), // ADD THIS
                'credits_used'                => $seoScore->credits_used,
            ], now()->addMinutes(30));

            // Clear progress flag
            cache()->forget("seo_score_progress_{$this->project->id}_{$this->userId}");
        } catch (\Exception $e) {
            Log::error("SEO calculation failed for project {$this->project->id}: " . $e->getMessage());

            if (isset($seoScore)) {
                $seoScore->update(['status' => 'failed']);
            }

            // Store error in cache
            $cacheKey = "seo_score_result_{$this->project->id}_{$this->userId}";
            cache()->put($cacheKey, [
                'error'   => true,
                'message' => 'Calculation failed: ' . $e->getMessage(),
            ], now()->addMinutes(30));

            // Clear progress flag
            cache()->forget("seo_score_progress_{$this->project->id}_{$this->userId}");

            throw $e;
        }
    }

    // private function handleInactiveProject(SeoScore $seoScore)
    // {
    //     $seoScore->update([
    //         'site_score' => 0,
    //         'status' => 'completed',
    //     ]);

    //     $cacheKey = "seo_score_result_{$this->project->id}_{$this->userId}";
    //     cache()->put($cacheKey, [
    //         'id' => $seoScore->id,
    //         'site_score' => 0,
    //         'status' => 'Deactive',
    //         'message' => 'Project is not active',
    //     ], now()->addMinutes(30));

    //     cache()->forget("seo_score_progress_{$this->project->id}_{$this->userId}");
    // }

    private function performSEOAnalysis(SeoScore $seoScore): array
    {
        $apiKey = config('services.seo_review_tools.api_key');
        if (! $apiKey) {
            throw new \Exception('SEO Review Tools API key not configured');
        }

        // Get crawl data
        $crawlData = $this->getCrawlData($this->project->url, $seoScore->id);
        if (! $crawlData['success']) {
            throw new \Exception($crawlData['message']);
        }


        $allUrls    = $crawlData['urls'];

        $additionalData = $this->demo_test($seoScore->id);

        $siteHealth    = $additionalData['siteHealthCurrent'] ?? 0;

        $totalPages = count($allUrls);

        if ($totalPages === 0) {
            throw new \Exception('No pages found to analyze');
        }

        // Classify and filter pages
        $classifiedPages = $this->classifyPages($allUrls);
        $pagesToAnalyze  = array_filter($classifiedPages, function ($page) {
            return $page !== null;
        });

        // Prioritize high-value pages
        usort($pagesToAnalyze, function ($a, $b) {
            return $b['weight'] <=> $a['weight'];
        });


        // Analyze pages in batches
        $analysisResults = $this->analyzePagesInBatches($pagesToAnalyze, $apiKey, $seoScore);

        $moreData = $this->demo_test2($seoScore->id);
        Log::info('test 2ss ', ['data ' => 'demo_test2 end']);

        // Add this after the line: SeoPageElementIssue::insert($insertData);
        $this->dispatchFixGenerationJobs();

        // Calculate final scores
        return $this->calculateFinalScore($analysisResults, $totalPages, $siteHealth);
    }


    private function demo_test2($seoScoreId)
    {
        Log::info('test 2ss ', ['data ' => 'demo_test2 start']);

        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $existingAdditional = $this->existingAdditionalData();
        // open graph
        $openGraphEndPoint   = rtrim($this->project->url, '/') . '/wp-json/myaio/v1/open-graph-data?key=' . $crawlerKey;
        $openGraphResponse   = Http::timeout(1800)->get($openGraphEndPoint);

        if (!$openGraphResponse->successful()) {
            return [
                "success" => false,
                "message" => "Failed to fetch data from site.",
                "status"  => $openGraphResponse->status(),
            ];
        }

        $openGraphData = $openGraphResponse->json();

        if (!isset($openGraphData['results']) || empty($openGraphData['results'])) {
            return [
                'success' => false,
                'message' => 'No results found in API response',
            ];
        }

        foreach ($openGraphData['results'] as $item) {
            $existing = $existingAdditional->get($this->additionalDataKey('open_graph', $item['url'] ?? null));

            $payload = $this->baseAdditionalPayload($seoScoreId, 'open_graph', $item['url'] ?? null);

            $data = array_merge($payload, [
                'og_title'                 => $item['og_title'] ?? null,
                'og_description'           => $item['og_description'] ?? null,
                'og_url'                   => $item['og_url'] ?? null,
                'original_og_title'        => $this->resolveAdditionalOriginal($existing, 'original_og_title', $item['og_title'] ?? null, 'og_title'),
                'original_og_description'  => $this->resolveAdditionalOriginal($existing, 'original_og_description', $item['og_description'] ?? null, 'og_description'),
                'original_og_url'          => $this->resolveAdditionalOriginal($existing, 'original_og_url', $item['og_url'] ?? null, 'og_url'),
                'twitter_card'             => $item['twitter_card'] ?? null,
                'twitter_title'            => $item['twitter_title'] ?? null,
                'twitter_description'      => $item['twitter_description'] ?? null,
                'twitter_image'            => $item['twitter_image'] ?? null,
                'twitter_site'             => $item['twitter_site'] ?? null,
                'original_twitter_card'        => $this->resolveAdditionalOriginal($existing, 'original_twitter_card', $item['twitter_card'] ?? null, 'twitter_card'),
                'original_twitter_title'       => $this->resolveAdditionalOriginal($existing, 'original_twitter_title', $item['twitter_title'] ?? null, 'twitter_title'),
                'original_twitter_description' => $this->resolveAdditionalOriginal($existing, 'original_twitter_description', $item['twitter_description'] ?? null, 'twitter_description'),
                'original_twitter_image'       => $this->resolveAdditionalOriginal($existing, 'original_twitter_image', $item['twitter_image'] ?? null, 'twitter_image'),
                'original_twitter_site'        => $this->resolveAdditionalOriginal($existing, 'original_twitter_site', $item['twitter_site'] ?? null, 'twitter_site'),
                'canonical_link'               => null,
                'original_canonical_link'      => $this->resolveAdditionalOriginal($existing, 'original_canonical_link', null, 'canonical_link'),
            ]);

            $this->syncAdditionalRow($existingAdditional, $data);
        }


        // twitter card 
        $twitterCardEndpoint   = rtrim($this->project->url, '/') . '/wp-json/myaio/v1/twitter-card-data?key=' . $crawlerKey;

        $twitterCardResponse   = Http::timeout(1800)->get($twitterCardEndpoint);

        if (!$twitterCardResponse->successful()) {
            return [
                "success" => false,
                "message" => "Failed to fetch Twitter card data.",
                "status"  => $twitterCardResponse->status(),
            ];
        }

        $twitterCardData = $twitterCardResponse->json();

        if (!isset($twitterCardData['results']) || empty($twitterCardData['results'])) {
            return [
                'success' => false,
                'message' => 'No results found in API response',
            ];
        }

        foreach ($twitterCardData['results'] as $item) {
            $existing = $existingAdditional->get($this->additionalDataKey('twitter_card', $item['url'] ?? null));

            $payload = $this->baseAdditionalPayload($seoScoreId, 'twitter_card', $item['url'] ?? null);

            $data = array_merge($payload, [
                'twitter_card'              => $item['twitter_card'] ?? null,
                'twitter_title'             => $item['twitter_title'] ?? null,
                'twitter_description'       => $item['twitter_description'] ?? null,
                'twitter_image'             => $item['twitter_image'] ?? null,
                'twitter_site'              => $item['twitter_site'] ?? null,
                'original_twitter_card'        => $this->resolveAdditionalOriginal($existing, 'original_twitter_card', $item['twitter_card'] ?? null, 'twitter_card'),
                'original_twitter_title'       => $this->resolveAdditionalOriginal($existing, 'original_twitter_title', $item['twitter_title'] ?? null, 'twitter_title'),
                'original_twitter_description' => $this->resolveAdditionalOriginal($existing, 'original_twitter_description', $item['twitter_description'] ?? null, 'twitter_description'),
                'original_twitter_image'       => $this->resolveAdditionalOriginal($existing, 'original_twitter_image', $item['twitter_image'] ?? null, 'twitter_image'),
                'original_twitter_site'        => $this->resolveAdditionalOriginal($existing, 'original_twitter_site', $item['twitter_site'] ?? null, 'twitter_site'),
                'canonical_link'               => null,
                'original_canonical_link'      => $this->resolveAdditionalOriginal($existing, 'original_canonical_link', null, 'canonical_link'),
            ]);

            $this->syncAdditionalRow($existingAdditional, $data);
        }

        Log::info('test s ', ['data ' => 'demo_test2 cononical api start']);

        // cononical links 
        $cononicalLinkEndpoint   = rtrim($this->project->url, '/') . '/wp-json/myaio/v1/check-non-canonical-links?key=' . $crawlerKey;
        $cononicalData = Http::timeout(1800)->get($cononicalLinkEndpoint);

        if (!isset($cononicalData['canonical_clusters']) || empty($cononicalData['canonical_clusters'])) {
            return [
                'success' => false,
                'message' => 'No results found in API response',
            ];
        }

        foreach ($cononicalData['canonical_clusters'] as $item) {
            $existing = $existingAdditional->get($this->additionalDataKey('canonical', $item['canonical'] ?? null));

            $payload = $this->baseAdditionalPayload($seoScoreId, 'canonical', $item['canonical'] ?? null);

            $data = array_merge($payload, [
                'canonical_link'          => $item['canonical'] ?? null,
                'original_canonical_link' => $this->resolveAdditionalOriginal($existing, 'original_canonical_link', $item['canonical'] ?? null, 'canonical_link'),
            ]);

            $this->syncAdditionalRow($existingAdditional, $data);
        }

        Log::info('test s ', ['data ' => 'demo_test2 cononical api end']);

        // Archive any stale additional rows from older crawls
        $this->archiveOldAdditionalData($this->project->id, $seoScoreId);


        return [
            'success' => true,
        ];
    }
    private function demo_test($seoScoreId)
    {
        Log::info('test 2ss ', ['data ' => 'demo_test start']);

        // page explorer 
        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $pageExplorerEndpoint   = rtrim($this->project->url, '/') . '/wp-json/myaio/v1/page-explorer?api_key=' . $crawlerKey;

        $pageExplorerData = Http::timeout(1800)->get($pageExplorerEndpoint);
        $data = $pageExplorerData->json();

        if (!isset($data['results']) || empty($data['results'])) {
            return [
                'success' => false,
                'message' => 'No results found in API response',
            ];
        }

        $pageExplorerInsertData = [];

        foreach ($data['results'] as $row) {
            $pageExplorerInsertData[] = [
                'project_id'      => $this->project->id,
                'seo_score_id'    => $seoScoreId,
                'page_url'        => $row['url'] ?? null,
                'depth'           => $row['depth'] ?? null,
                'type'            => $row['type'] ?? null,
                'importance'      => $row['importance'] ?? null,
                'page_health'     => $row['page_health'] ?? null,
                'https'           => $row['https'] ?? null,
                'status_code'     => $row['status_code'] ?? null,
                'title'           => $row['title'] ?? null,
                'meta_description' => $row['meta_description'] ?? null,
                'h1'              => $row['h1'] ?? null,
                'page_category'   => $row['page_category'] ?? null,
                'indexable'       => $row['indexable'] ?? null,
                'in_sitemap'      => $row['in_sitemap'] ?? null,
                'inXmlSitemap'    => $row['inXmlSitemap'] ?? null,
                'linked'          => $row['linked'] ?? null,
                'incomingLinks'   => $row['incomingLinks'] ?? null,
                'hreflang'        => isset($row['hreflang']) ? json_encode($row['hreflang']) : null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }

        // Bulk insert in one query
        SiteAuditPageExplorer::insert($pageExplorerInsertData);


        // siteHealth calculation
        // key is optional for your PSI route; add it if your install expects it
        $endpointofpsi   = rtrim($this->project->url, '/') . '/wp-json/myaio/v1/psi';

        try {
            $response = Http::timeout(1800)->get($endpointofpsi);
            if ($response->failed()) {
                return [
                    'success'     => false,
                    'message'     => 'Failed to fetch site data',
                    'status_code' => $response->status(),
                ];
            }
            $payload = $response->json() ?: [];
        } catch (\Throwable $e) {
            Log::error('Crawler API failed', [
                'url'    => $endpointofpsi,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return [
                'success'     => false,
                'message'     => 'Failed to fetch site data',
                'status_code' => $response->status(),
            ];
        }

        // Scores: prefer averaging mobile + desktop performance if both exist; otherwise use whichever exists.
        $mobilePerf   = Arr::get($payload, 'results.mobile.scores.performance');
        $desktopPerf  = Arr::get($payload, 'results.desktop.scores.performance');

        $perfVals = [];
        foreach ([$mobilePerf, $desktopPerf] as $val) {
            if (is_numeric($val)) $perfVals[] = (float) $val; // already 0..100 in your payload
        }
        $avgPerf = $perfVals ? array_sum($perfVals) / count($perfVals) : null;

        // Health on 0..1000 scale (only performance is available in this PSI; others are null)
        $siteHealthCurrent = $avgPerf !== null ? (int) round($avgPerf * 10) : 0;
        return [
            'success' => true,
            'siteHealthCurrent'    => $siteHealthCurrent,
        ];
    }

    private function getCrawlData(string $projectUrl, $seoScoreId): array
    {
        try {
            $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
            $endpoint   = rtrim($projectUrl, '/') . '/wp-json/myaio/v1/crawl-website?key=' . $crawlerKey;

            $response = Http::timeout(1800)->get($endpoint);

            if (! $response->successful()) {
                Log::error('Crawler API failed', [
                    'url'    => $endpoint,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return [
                    'success'     => false,
                    'message'     => 'Failed to fetch site data',
                    'status_code' => $response->status(),
                ];
            }

            $crawlData = $response->json();

            if (!isset($crawlData['results']) || empty($crawlData['results'])) {
                return [
                    'success' => false,
                    'message' => 'No results found in API response',
                ];
            }

            $existingIssues = $this->existingSingleValueIssues();

            // Preload existing ALT issues for all images
            $existingAltIssues = SeoPageElementIssue::where('project_id', $this->project->id)
                ->where('element_type', 'missingImageAltText')
                ->get()
                ->keyBy(function ($issue) {
                    return rtrim(strtolower($issue->page_url), '/') . '|' . strtolower($issue->img_url);
                });

            foreach ($crawlData['results'] as $item) {
                $pageUrl = $item['url'];

                // Title
                $this->syncSingleValueIssue($existingIssues, [
                    'seo_score_id'            => $seoScoreId,
                    'page_url'                => $pageUrl,
                    'element_type'            => 'titleTags',
                    'value'                   => $item['title'],
                    'title_length'            => $item['title_length'] ?? null,
                ]);

                // metaKeywords
                $this->syncSingleValueIssue($existingIssues, [
                    'seo_score_id'            => $seoScoreId,
                    'page_url'                => $pageUrl,
                    'element_type'            => 'metaKeywords',
                    'value'                   => $item['meta_keywords'],
                ]);

                // Meta Description
                $this->syncSingleValueIssue($existingIssues, [
                    'seo_score_id'            => $seoScoreId,
                    'page_url'                => $pageUrl,
                    'element_type'            => 'metaDescription',
                    'value'                   => $item['meta_description'],
                    'meta_description_length' => $item['meta_description_length'] ?? null,
                ]);

                // Headings (H1, H2, H3, H4) — treat each heading instance separately using its index
                foreach ($item['headings'] as $type => $headings) {
                    foreach ($headings as $heading) {

                        $headingIndex = $heading['index'] ?? null;
                        $subtype      = strtolower($type) . ($headingIndex ? ('#' . $headingIndex) : ''); // e.g. h2#1, h2#2

                        $this->syncSingleValueIssue($existingIssues, [
                            'seo_score_id'            => $seoScoreId,
                            'page_url'                => $pageUrl,
                            'element_type'            => 'missingHeadings',
                            'subtype'                 => $subtype,
                            'value'                   => $heading['text'],
                            'title_length'            => null,
                            'meta_description_length' => null,
                            'heading_length'          => $heading['length'] ?? null,
                        ]);
                    }
                }

                // Images Missing Alt - sync logic
                foreach ($item['images'] as $image) {

                    $imgUrl = $image['src'] ?? null;
                    $newAlt = $image['alt'] ?? null;

                    $key = rtrim(strtolower($pageUrl), '/') . '|' . strtolower($imgUrl);
                    $existing = $existingAltIssues->get($key);

                    // Preserve FIRST crawl ALT as original forever
                    $originalAlt = $existing
                        ? ($existing->original_text ?? $existing->text ?? $newAlt)
                        : $newAlt;

                    $issue = new SeoPageElementIssue();

                    $issue->project_id    = $this->project->id;
                    $issue->seo_score_id  = $seoScoreId;
                    $issue->page_url      = $pageUrl;
                    $issue->element_type  = 'missingImageAltText';
                    $issue->subtype       = null;
                    $issue->img_url       = $imgUrl;

                    $issue->text          = $originalAlt;
                    $issue->original_text = $originalAlt;
                    $issue->deployed_text = $newAlt;

                    if ($existing && $existing->deployed_text === $newAlt) {
                        // carry forward AI state
                        $issue->ai_text          = $existing->ai_text;
                        $issue->fix_generated_at = $existing->fix_generated_at;
                        $issue->status_fix       = $existing->status_fix;
                    } else {
                        // reset on change
                        $issue->ai_text          = null;
                        $issue->fix_generated_at = null;
                        $issue->status_fix       = 0;
                    }

                    $issue->created_at = now();
                    $issue->updated_at = now();
                    $issue->save();

                    // update in-memory map for same crawl
                    $existingAltIssues->put($key, $issue);
                }
            }

            $this->archiveOldIssues($this->project->id, $seoScoreId);

            $urls = [];

            if (isset($crawlData['results']) && is_array($crawlData['results'])) {
                foreach ($crawlData['results'] as $result) {
                    if (isset($result['url'])) {
                        $urls[] = [
                            'url'              => $result['url'],
                            'type'             => $result['type'] ?? 'page',
                            'title'            => $result['title'] ?? '',
                            'issues'           => $result['issues'] ?? [],
                            'meta_description' => $result['meta_description'] ?? '',
                            'headings'         => $result['headings'] ?? [],
                        ];
                    }
                }
            }

            return [
                'success' => true,
                'urls'    => $urls,
            ];
        } catch (\Exception $e) {
            Log::error('Crawler API exception', [
                'error'       => $e->getMessage(),
                'project_url' => $projectUrl,
            ]);


            return [
                'success'     => false,
                'message'     => 'Error fetching crawl data: ' . $e->getMessage(),
                'status_code' => 500,
            ];
        }
    }

    private function existingSingleValueIssues(): Collection
    {
        return SeoPageElementIssue::where('project_id', $this->project->id)
            ->whereIn('element_type', ['titleTags', 'metaKeywords', 'metaDescription', 'missingHeadings'])
            ->get()
            ->keyBy(function ($issue) {
                return $this->singleValueKey($issue->page_url, $issue->element_type, $issue->subtype);
            });
    }

    private function singleValueKey(string $pageUrl, string $elementType, ?string $subtype = null): string
    {
        $sub = $subtype ?? '';
        return rtrim(strtolower($pageUrl), '/') . '|' . $elementType . '|' . strtolower($sub);
    }

    private function syncSingleValueIssue(Collection $existingIssues, array $data): void
    {
        $key      = $this->singleValueKey($data['page_url'], $data['element_type'], $data['subtype'] ?? null);
        /** @var SeoPageElementIssue|null $existing */
        $existing = $existingIssues->get($key);

         $newValue = $data['value'];

        if ($data['element_type'] === 'titleTags') {
            $newValue = preg_split('/\s*[-–—]\s*/u', $newValue, 2)[0] ?? $newValue;
            $newValue = trim($newValue);
        }

        // Keep the very first value as original_text across crawls
        if ($existing) {
            $original = $existing->original_text ?? $existing->text ?? $newValue;
        } else {
            $original = $newValue;
        }

        $changed = $existing && $existing->deployed_text !== $newValue;

        // Always create a NEW row for each crawl so old ones can be archived
        $issue = new SeoPageElementIssue();

        $issue->project_id              = $this->project->id;
        $issue->seo_score_id            = $data['seo_score_id'];
        $issue->page_url                = $data['page_url'];
        $issue->element_type            = $data['element_type'];
        $issue->subtype                 = $data['subtype'] ?? null;
        $issue->text                    = $original;
        $issue->original_text           = $original;
        $issue->deployed_text           = $newValue;
        $issue->title_length            = $data['title_length'] ?? null;
        $issue->meta_description_length = $data['meta_description_length'] ?? null;
        $issue->heading_length          = $data['heading_length'] ?? null;
        
        // Handle AI fix state
        if ($existing) {
            if ($changed) {
                // Content changed -> previous fix is no longer valid
                $issue->ai_text          = null;
                $issue->fix_generated_at = null;
                $issue->status_fix       = 0;
            } else {
                // Content same as previous crawl -> carry over fix state
                $issue->ai_text          = $existing->ai_text;
                $issue->fix_generated_at = $existing->fix_generated_at;
                $issue->status_fix       = $existing->status_fix;
            Log::info('not change', ['url'   => 'not']);

            }
        } else {
            // First time we see this page+element_type
            $issue->ai_text          = null;
            $issue->fix_generated_at = null;
            $issue->status_fix       = 0;
        }

        $issue->created_at = now();
        $issue->updated_at = now();
        $issue->save();

        // Update in-memory map so subsequent calls in this crawl see the latest row
        $existingIssues->put($key, $issue);
    }

    private function additionalDataKey(?string $type, ?string $url): string
    {
        return rtrim(strtolower($url ?? ''), '/') . '|' . strtolower($type ?? '');
    }

    private function resolveAdditionalOriginal(?SeoAuditAdditionalData $existing, string $originalColumn, $incomingValue, ?string $fallbackColumn = null)
    {
        if ($existing) {
            if (! is_null($existing->{$originalColumn})) {
                return $existing->{$originalColumn};
            }

            if ($fallbackColumn && ! is_null($existing->{$fallbackColumn})) {
                return $existing->{$fallbackColumn};
            }
        }

        return $incomingValue;
    }

    private function baseAdditionalPayload(int $seoScoreId, string $type, ?string $url): array
    {
        return [
            'project_id'                 => $this->project->id,
            'seo_score_id'               => $seoScoreId,
            'url'                        => $url,
            'og_title'                   => '',
            'og_description'             => '',
            'og_url'                     => '',
            'original_og_title'          => '',
            'original_og_description'    => '',
            'original_og_url'            => '',
            'twitter_card'               => '',
            'twitter_title'              => '',
            'twitter_description'        => '',
            'twitter_image'              => '',
            'twitter_site'               => '',
            'original_twitter_card'      => '',
            'original_twitter_title'     => '',
            'original_twitter_description' => '',
            'original_twitter_image'     => '',
            'original_twitter_site'      => '',
            'canonical_link'             => '',
            'original_canonical_link'    => '',
            'type'                       => $type,
        ];
    }

    private function existingAdditionalData(): Collection
    {
        return SeoAuditAdditionalData::where('project_id', $this->project->id)
            ->get()
            ->keyBy(function ($row) {
                return $this->additionalDataKey($row->type, $row->url);
            });
    }

    private function syncAdditionalRow(Collection $existingAdditional, array $data): void
    {
        $key      = $this->additionalDataKey($data['type'], $data['url']);
        $existing = $existingAdditional->get($key);

        if ($existing && $existing->seo_score_id !== $data['seo_score_id']) {
            $this->archiveAdditional($existing);
        }

        $row = $existing ?? new SeoAuditAdditionalData();

        // Detect value changes to decide if we need to reset AI/deploy state
        $changed = $existing && $this->additionalDataChanged($existing, $data);

        // Assign latest crawl values
        foreach ($data as $field => $value) {
            $row->{$field} = $value === null ? '' : $value;
        }

        // Ensure required columns are not null even when upstream data is missing
        $row->og_title        = $row->og_title ?? '';
        $row->og_description  = $row->og_description ?? '';
        $row->og_url          = $row->og_url ?? '';
        $row->twitter_card    = $row->twitter_card ?? '';
        $row->twitter_title   = $row->twitter_title ?? '';
        $row->twitter_description = $row->twitter_description ?? '';
        $row->twitter_image   = $row->twitter_image ?? '';
        $row->twitter_site    = $row->twitter_site ?? '';
        $row->canonical_link  = $row->canonical_link ?? '';

        $row->project_id   = $this->project->id;
        $row->seo_score_id = $data['seo_score_id'];
        $row->type         = $data['type'];

        if (! $row->exists) {
            $row->created_at = now();
        }

        if ($changed) {
            $this->resetAdditionalAiState($row);
        }

        $row->updated_at = now();
        $row->save();

        // Keep in-memory collection up-to-date for subsequent merges in this crawl
        $existingAdditional->put($key, $row);
    }

    private function additionalDataChanged(SeoAuditAdditionalData $existing, array $incoming): bool
    {
        $fields = [
            'og_title',
            'og_description',
            'og_url',
            'twitter_card',
            'twitter_title',
            'twitter_description',
            'twitter_image',
            'twitter_site',
            'canonical_link',
        ];

        foreach ($fields as $field) {
            $current = $existing->{$field} ?? null;
            $next    = $incoming[$field] ?? null;

            if ($current !== $next) {
                return true;
            }
        }

        return false;
    }

    private function resetAdditionalAiState(SeoAuditAdditionalData $row): void
    {
        $aiColumns = [
            'ai_text_og_title',
            'ai_text_og_description',
            'ai_text_og_url',
            'ai_text_twitter_card',
            'ai_text_twitter_title',
            'ai_text_twitter_description',
            'ai_text_twitter_site',
        ];

        foreach ($aiColumns as $col) {
            $row->{$col} = null;
        }

        $row->fix_generated_at = null;
    }

    private function archiveAdditional(SeoAuditAdditionalData $row): void
    {
        SeoAuditAdditionalDataArchive::insert([$this->additionalArchivePayload($row)]);
    }

    private function archiveOldAdditionalData(int $projectId, int $currentSeoScoreId): void
    {
        DB::transaction(function () use ($projectId, $currentSeoScoreId) {
            $oldRows = SeoAuditAdditionalData::where('project_id', $projectId)
                ->where('seo_score_id', '!=', $currentSeoScoreId)
                ->get();

            if ($oldRows->isEmpty()) {
                return;
            }

            $archiveRows = $oldRows->map(function (SeoAuditAdditionalData $row) {
                return $this->additionalArchivePayload($row);
            })->toArray();

            SeoAuditAdditionalDataArchive::insert($archiveRows);
            SeoAuditAdditionalData::whereIn('id', $oldRows->pluck('id'))->delete();
        });
    }

    private function additionalArchivePayload(SeoAuditAdditionalData $row): array
    {
        return [
            'original_id'                 => $row->id,
            'project_id'                  => $row->project_id,
            'seo_score_id'                => $row->seo_score_id,
            'url'                         => $row->url,
            'og_title'                    => $row->og_title,
            'og_description'              => $row->og_description,
            'og_url'                      => $row->og_url,
            'original_og_title'           => $row->original_og_title,
            'original_og_description'     => $row->original_og_description,
            'original_og_url'             => $row->original_og_url,
            'twitter_card'                => $row->twitter_card,
            'twitter_title'               => $row->twitter_title,
            'twitter_description'         => $row->twitter_description,
            'twitter_image'               => $row->twitter_image,
            'twitter_site'                => $row->twitter_site,
            'original_twitter_card'       => $row->original_twitter_card,
            'original_twitter_title'      => $row->original_twitter_title,
            'original_twitter_description' => $row->original_twitter_description,
            'original_twitter_image'      => $row->original_twitter_image,
            'original_twitter_site'       => $row->original_twitter_site,
            'canonical_link'              => $row->canonical_link,
            'original_canonical_link'     => $row->original_canonical_link,
            'type'                        => $row->type,
            'fix_generated_at'            => $row->fix_generated_at,
            'ai_text_og_title'            => $row->ai_text_og_title ?? null,
            'ai_text_og_description'      => $row->ai_text_og_description ?? null,
            'ai_text_og_url'              => $row->ai_text_og_url ?? null,
            'ai_text_twitter_card'        => $row->ai_text_twitter_card ?? null,
            'ai_text_twitter_title'       => $row->ai_text_twitter_title ?? null,
            'ai_text_twitter_description' => $row->ai_text_twitter_description ?? null,
            'ai_text_twitter_site'        => $row->ai_text_twitter_site ?? null,
            'created_at'                  => $row->created_at,
            'updated_at'                  => $row->updated_at,
            'archived_at'                 => now(),
        ];
    }

    private function classifyPages(array $pages): array
    {
        $classified = [];

        foreach ($pages as $page) {
            $url  = $page['url'];
            $type = $page['type'] ?? 'page';

            if ($this->shouldExcludeUrl($url)) {
                continue;
            }

            $priority = $this->getPagePriority($url, $type);
            if ($priority) {
                $classified[] = [
                    'url'              => $url,
                    'type'             => $type,
                    'title'            => $page['title'] ?? '',
                    'priority'         => $priority['priority'],
                    'weight'           => $priority['weight'],
                    'keyword'          => $this->extractKeywordFromTitle($page['title'] ?? ''),
                    'crawler_issues'   => $page['issues'] ?? [],
                    'meta_description' => $page['meta_description'] ?? '',
                ];
            }
        }

        return $classified;
    }

    private function calculateCrawlerPenalties(array $issues): array
    {
        $penalties      = 0;
        $criticalIssues = 0;
        $majorIssues    = 0;
        $minorIssues    = 0;
        $altTagCount    = 0;

        foreach ($issues as $issue) {
            $issueLower = strtolower($issue);

            // Critical issues (-8 points each)
            if (
                strpos($issueLower, 'missing h1') !== false ||
                strpos($issueLower, 'missing meta description') !== false
            ) {
                $penalties += 8;
                $criticalIssues++;
            }
            // Major issues - Alt tags (-1 point each, max -10)
            elseif (strpos($issueLower, 'image missing alt') !== false) {
                $altTagCount++;
                $majorIssues++;
            }
            // Title issues
            elseif (strpos($issueLower, 'title exceeds') !== false) {
                $penalties += 3;
                $majorIssues++;
            }
            // Minor issues
            elseif (strpos($issueLower, 'missing h3') !== false) {
                $penalties += 2;
                $minorIssues++;
            } elseif (strpos($issueLower, 'missing h4') !== false) {
                $penalties += 1;
                $minorIssues++;
            }
        }

        // Apply alt tag penalties with cap
        $altTagPenalty = min($altTagCount, 10);
        $penalties += $altTagPenalty;

        return [
            'total_penalty'       => $penalties,
            'critical_count'      => $criticalIssues,
            'major_count'         => $majorIssues,
            'minor_count'         => $minorIssues,
            'has_critical_issues' => $criticalIssues > 0,
        ];
    }

    private function shouldExcludeUrl(string $url): bool
    {
        $excludePatterns = [
            '/wp-json/',
            '/wp-admin/',
            '/feed/',
            '?preview=',
            '/wp-content/uploads/',
            '.xml',
            '.txt',
            '.pdf',
            '/crawler-beacon',
        ];

        foreach ($excludePatterns as $pattern) {
            if (strpos($url, $pattern) !== false) {
                return true;
            }
        }

        return false;
    }

    private function getPagePriority(string $url, string $type): ?array
    {
        $parsedUrl = parse_url($url);
        $path      = $parsedUrl['path'] ?? '/';

        if ($path === '/' || $path === '') {
            return ['priority' => 'high', 'weight' => 0.4];
        }

        $servicePages = [
            '/services/',
            '/about-us/',
            '/contact-us/',
            '/book-keeping/',
            '/tax-filing/',
            '/cfo-services/',
            '/payroll-management/'
        ];
        foreach ($servicePages as $servicePage) {
            if (strpos($path, $servicePage) !== false) {
                return ['priority' => 'high', 'weight' => 0.3];
            }
        }

        if ($path === '/blog/' || $path === '/blog') {
            return ['priority' => 'medium', 'weight' => 0.2];
        }

        if ($type === 'page') {
            return ['priority' => 'medium', 'weight' => 0.2];
        }

        if ($type === 'post') {
            return ['priority' => 'low', 'weight' => 0.1];
        }

        if (strpos($path, 'sample-page') !== false) {
            return ['priority' => 'low', 'weight' => 0.05];
        }

        return ['priority' => 'low', 'weight' => 0.1];
    }

    private function extractKeywordFromTitle(string $title): string
    {
        $patterns = [
            '/ – .*$/',
            '/ - .*$/',
            '/ \| .*$/',
            '/ » .*$/',
        ];

        foreach ($patterns as $pattern) {
            $title = preg_replace($pattern, '', $title);
        }

        if (strlen($title) < 3 || strtolower($title) === 'home') {
            return 'website optimization';
        }

        return trim($title);
    }

    private function analyzePagesInBatches(array $pages, string $apiKey, SeoScore $seoScore): array
    {
        $results = [
            'successful'      => [],
            'failed'          => [],
            'total_processed' => 0,
        ];

        $batchSize           = 5;
        $delayBetweenBatches = 1;
        $batches             = array_chunk($pages, $batchSize);

        foreach ($batches as $batchIndex => $batch) {
            if ($batchIndex > 0) {
                sleep($delayBetweenBatches);
            }

            foreach ($batch as $page) {
                $pageResult = $this->analyzeSinglePage($page, $apiKey, $seoScore);

                if ($pageResult['success']) {
                    $results['successful'][] = $pageResult['data'];
                } else {
                    $results['failed'][] = [
                        'url'   => $page['url'],
                        'error' => $pageResult['error'],
                    ];
                }

                $results['total_processed']++;
            }
        }

        return $results;
    }

    private function analyzeSinglePage(array $page, string $apiKey, SeoScore $seoScore): array
    {
        $maxRetries = 2;
        $retryDelay = 1;

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                // Call Technical SEO API
                $technicalResult      = $this->callTechnicalSEOAPI($page['url'], $apiKey);
                $technicalScore       = 0;
                $technicalApiResponse = null;

                if ($technicalResult['success']) {
                    $data                 = $technicalResult['data'];
                    $technicalApiResponse = $data;

                    // Extract technical score from the correct path
                    if (isset($data['data']['data']['Overview'][''])) {
                        $technicalScore = floatval($data['data']['data']['Overview']['']);
                        // Log::info('Technical score extracted successfully', [
                        //     'url'   => $page['url'],
                        //     'score' => $technicalScore,
                        // ]);
                    } elseif (isset($data['data']['data']['overview']['google seo score'])) {
                        $technicalScore = floatval($data['data']['data']['overview']['google seo score']);
                        // Log::info('Technical score extracted from google seo score', [
                        //     'url'   => $page['url'],
                        //     'score' => $technicalScore,
                        // ]);
                    } else {
                        Log::warning('Technical score not found at expected path', [
                            'url'            => $page['url'],
                            'available_keys' => $this->getAvailableKeys($data),
                        ]);
                    }
                }

                // Call Content Analysis API
                $contentResult = $this->callContentAnalysisAPI(
                    $page['url'],
                    $page['keyword'],
                    $apiKey
                );

                $contentErrors      = 0;
                $contentWarnings    = 0;
                $contentApiResponse = null;

                if ($contentResult['success']) {
                    $contentData        = $contentResult['data'];
                    $contentApiResponse = $contentData;

                    // // Log content API response structure for debugging
                    // Log::info('Content API response', [
                    //     'url'       => $page['url'],
                    //     'keyword'   => $page['keyword'],
                    //     'has_data'  => isset($contentData['data']),
                    //     'structure' => $this->getAvailableKeys($contentData),
                    // ]);

                    // Extract errors and warnings from content analysis
                    if (isset($contentData['data']['seo_errors'])) {
                        $contentErrors = count($contentData['data']['seo_errors']);
                    }

                    if (isset($contentData['data']['seo_warnings'])) {
                        $contentWarnings = count($contentData['data']['seo_warnings']);
                    }
                }

                // Calculate crawler penalties from initial crawl data
                $crawlerAnalysis = $this->calculateCrawlerPenalties($page['crawler_issues'] ?? []);

                // Calculate final score with all three components
                $pageScore = $this->calculatePageScoreWithCrawler(
                    $technicalScore,
                    $contentErrors,
                    $contentWarnings,
                    $crawlerAnalysis['total_penalty']
                );

                // Save page score to database
                $pageScoreRecord = SeoPageScore::create([
                    'seo_score_id'           => $seoScore->id,
                    'project_id'             => $this->project->id,
                    'url'                    => $page['url'],
                    'type'                   => $page['type'],
                    'priority'               => $page['priority'],
                    'weight'                 => $page['weight'],
                    'score'                  => $pageScore,
                    'technical_score'        => $technicalScore,
                    'content_errors'         => $contentErrors,
                    'content_warnings'       => $contentWarnings,
                    'crawler_issues'         => count($page['crawler_issues'] ?? []),
                    'crawler_critical'       => $crawlerAnalysis['critical_count'],
                    'crawler_major'          => $crawlerAnalysis['major_count'],
                    'crawler_minor'          => $crawlerAnalysis['minor_count'],
                    'keyword_used'           => $page['keyword'],
                    'api_response_technical' => $technicalApiResponse,
                    'api_response_content'   => $contentApiResponse,
                ]);

                // Save individual issues
                $this->savePageIssues($pageScoreRecord, $page, $crawlerAnalysis);

                // Log::info('Page analysis completed', [
                //     'url'              => $page['url'],
                //     'technical_score'  => $technicalScore,
                //     'content_errors'   => $contentErrors,
                //     'content_warnings' => $contentWarnings,
                //     'crawler_penalty'  => $crawlerAnalysis['total_penalty'],
                //     'final_score'      => $pageScore,
                // ]);

                return [
                    'success' => true,
                    'data'    => [
                        'id'                  => $pageScoreRecord->id,
                        'url'                 => $page['url'],
                        'type'                => $page['type'],
                        'priority'            => $page['priority'],
                        'weight'              => $page['weight'],
                        'technical_score'     => $technicalScore,
                        'content_errors'      => $contentErrors,
                        'content_warnings'    => $contentWarnings,
                        'crawler_issues'      => count($page['crawler_issues'] ?? []),
                        'crawler_critical'    => $crawlerAnalysis['critical_count'],
                        'crawler_major'       => $crawlerAnalysis['major_count'],
                        'crawler_minor'       => $crawlerAnalysis['minor_count'],
                        'has_critical_issues' => $crawlerAnalysis['has_critical_issues'],
                        'final_score'         => $pageScore,
                    ],
                ];
            } catch (\Exception $e) {
                Log::error('Page analysis attempt failed', [
                    'url'     => $page['url'],
                    'attempt' => $attempt,
                    'error'   => $e->getMessage(),
                ]);

                if ($attempt === $maxRetries) {
                    return [
                        'success' => false,
                        'error'   => $e->getMessage(),
                    ];
                }
                sleep($retryDelay * $attempt);
            }
        }

        return [
            'success' => false,
            'error'   => 'Max retries exceeded',
        ];
    }

    private function savePageIssues(SeoPageScore $pageScore, array $page, array $crawlerAnalysis)
    {
        $issues = [];

        // Save crawler issues
        foreach ($page['crawler_issues'] ?? [] as $issue) {

            if ($issue) {
                $text = strtolower($issue);

                if (Str::contains($text, 'title')) {
                    $type = 'titleTags';
                    $sub_type = null;
                } elseif (Str::contains($text, 'meta description')) {
                    $type = 'metaDescription';
                    $sub_type = null;
                } elseif (Str::contains($text, 'h1')) {
                    $type = 'missingHeadings';
                    $sub_type = 'h1';
                } elseif (Str::contains($text, 'h2')) {
                    $type = 'missingHeadings';
                    $sub_type = 'h2';
                } elseif (Str::contains($text, 'h3')) {
                    $type = 'missingHeadings';
                    $sub_type = 'h3';
                } elseif (Str::contains($text, 'h4')) {
                    $type = 'missingHeadings';
                    $sub_type = 'h4';
                } else {
                    $type = 'missingImageAltText';
                    $sub_type = null;
                }
            }
            // Log::info('test 1 ', ['data ' => 'check this ']);

            $severity = $this->getIssueSeverity($issue);
            // Log::info('test 3 ', ['data ' => 'check this ']);

            $issues[] = [
                'seo_page_score_id' => $pageScore->id,
                'project_id'        => $this->project->id,
                'issue_type'        => 'crawler',
                'severity'          => $severity,
                'page_url'          => $pageScore->url,
                'type'              => $type,
                'sub_type'          => $sub_type,
                'description'       => $issue,
                'source'            => 'MyAIO Crawler',
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }
        // Log::info('test 4 ', ['data ' => 'check this ']);

        // Insert all issues in batch for performance
        if (! empty($issues)) {
            Log::info('test 5 ', ['data ' => 'check this ']);
            SeoIssue::insert($issues);
        }
        // Log::info('test 6 ', ['data ' => 'check this ']);
    }

    private function getIssueSeverity(string $issue): string
    {
        $issueLower = strtolower($issue);
        // Log::info('test 2 ', ['data ' => 'check this ']);

        if (
            strpos($issueLower, 'missing h1') !== false ||
            strpos($issueLower, 'missing meta description') !== false
        ) {
            return 'critical';
        }

        if (
            strpos($issueLower, 'image missing alt') !== false ||
            strpos($issueLower, 'title exceeds') !== false
        ) {
            return 'major';
        }

        return 'minor';
    }

    private function getAvailableKeys($data): array
    {
        $keys = [];
        if (isset($data['data'])) {
            $keys['data'] = array_keys($data['data']);
            if (isset($data['data']['data'])) {
                $keys['data_data'] = array_keys($data['data']['data']);
                if (isset($data['data']['data']['Overview'])) {
                    $keys['Overview'] = array_keys($data['data']['data']['Overview']);
                }
                if (isset($data['data']['data']['overview'])) {
                    $keys['overview'] = array_keys($data['data']['data']['overview']);
                }
            }
        }
        return $keys;
    }

    private function calculatePageScoreWithCrawler(float $technicalScore, int $errors, int $warnings, float $crawlerPenalty): float
    {
        // Start with technical score as base (as per the document)
        $score = $technicalScore;

        // If technical score is 0, use fallback
        if ($technicalScore == 0) {
            if ($errors === 0 && $warnings === 0) {
                $score = 90;
            } elseif ($errors <= 2 && $warnings <= 2) {
                $score = 80;
            } elseif ($errors <= 4 && $warnings <= 3) {
                $score = 70;
            } elseif ($errors <= 6 && $warnings <= 4) {
                $score = 75;
            } else {
                $score = 70;
            }
        }

        // Apply all penalties
        $contentPenalty = ($errors * 5) + ($warnings * 2);
        $totalPenalty   = $contentPenalty + $crawlerPenalty;

        $finalScore = $score - $totalPenalty;

        // Ensure score stays within 0-100 range
        return max(0, min(100, $finalScore));
    }

    private function callTechnicalSEOAPI(string $url, string $apiKey): array
    {
        try {
            $endpoint = 'https://api.seoreviewtools.com/technical-seo-audit/';

            $response = Http::timeout(1800)->get($endpoint, [
                'url' => $url,
                'key' => $apiKey,
            ]);

            if ($response->status() === 401 || $response->status() === 403) {
                throw new \Exception('Invalid API key');
            }

            if (! $response->successful()) {
                throw new \Exception('Technical API HTTP error: ' . $response->status());
            }

            $data = $response->json();

            // Check if we have valid JSON response
            if (! is_array($data)) {
                throw new \Exception('Invalid JSON response from API');
            }

            // Check for error response
            if (isset($data['error message'])) {
                throw new \Exception('API error: ' . $data['error message']);
            }

            // Check for the correct structure
            $hasOverview = isset($data['data']['data']['Overview']) ||
                isset($data['data']['data']['overview']);

            if (! $hasOverview) {
                Log::error('Technical SEO API unexpected structure', [
                    'url'              => $url,
                    'response_keys'    => array_keys($data),
                    'data_keys'        => isset($data['data']) ? array_keys($data['data']) : [],
                    'nested_data_keys' => isset($data['data']['data']) ? array_keys($data['data']['data']) : [],
                ]);
                throw new \Exception('API response missing overview data');
            }

            return [
                'success' => true,
                'data'    => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Technical SEO API Error', [
                'url'   => $url,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function callContentAnalysisAPI(string $url, string $keyword, string $apiKey): array
    {
        try {
            $endpoint = 'https://api.seoreviewtools.com/seo-content-analysis-4-1/';

            $response = Http::timeout(1800)->get($endpoint, [
                'url'     => $url,
                'keyword' => $keyword,
                'key'     => $apiKey,
            ]);

            if (! $response->successful()) {
                throw new \Exception('Content API HTTP error: ' . $response->status());
            }

            $data = $response->json();

            // Check if response has the expected structure
            if (! isset($data['status']) || $data['status'] !== 'ok') {
                throw new \Exception('API returned error status');
            }

            return [
                'success' => true,
                'data'    => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Content API Error', [
                'url'     => $url,
                'keyword' => $keyword,
                'error'   => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function calculateFinalScore(array $analysisResults, int $totalPagesFound, $siteHealth): array
    {
        $successfulPages = $analysisResults['successful'];
        $failedPages     = $analysisResults['failed'];
        $analyzedCount   = count($successfulPages);
        $failedCount     = count($failedPages);

        if ($analyzedCount === 0) {
            return [
                'site_score'                  => 0,
                'total_pages_found'           => $totalPagesFound,
                'pages_successfully_analyzed' => 0,
                'pages_failed'                => $failedCount,
                'healthy_pages'               => 0,
                'pages_with_issues'           => 0,
                'score_confidence'            => 0,
                'status'                      => 'failed',
            ];
        }

        $weightedScoreSum = 0;
        $totalWeight      = 0;

        foreach ($successfulPages as $page) {
            $weightedScore = $page['final_score'] * $page['weight'];
            $weightedScoreSum += $weightedScore;
            $totalWeight += $page['weight'];
        }

        $healthyPages    = 0;
        $pagesWithIssues = 0;

        foreach ($successfulPages as $page) {
            // A page is healthy only if it has NO issues at all
            if (
                $page['crawler_issues'] == 0 &&
                $page['content_errors'] == 0 &&
                $page['content_warnings'] == 0
            ) {
                $healthyPages++;
            } else {
                $pagesWithIssues++;
            }
        }

        $siteScore  = $totalWeight > 0 ? round($weightedScoreSum / $totalWeight, 2) : 0;
        $confidence = round(($analyzedCount / $totalPagesFound) * 100, 2);

        $technicalAverage = $this->calculateAverage($successfulPages, 'technical_score');
        $totalErrors      = $this->sumField($successfulPages, 'content_errors');
        $totalWarnings    = $this->sumField($successfulPages, 'content_warnings');

        $status = $failedCount === 0 ? 'completed' : 'completed_with_errors';
        if ($confidence < 50) {
            $status = 'partial_analysis';
        }
        // Log::info('siteHealth', ['siteHealth' => $siteHealth]);

        return [
            'site_score'                  => $siteScore,
            'site_health'                 => $siteHealth,
            'total_pages_found'           => $totalPagesFound,
            'pages_successfully_analyzed' => $analyzedCount,
            'pages_failed'                => $failedCount,
            'healthy_pages'               => $healthyPages,
            'pages_with_issues'           => $pagesWithIssues,
            'score_confidence'            => $confidence,
            'status'                      => $status,
            'technical_average'           => round($technicalAverage, 2),
            'errors_total'                => $totalErrors,
            'warnings_total'              => $totalWarnings,
            'crawler_issues_total'        => $this->sumField($successfulPages, 'crawler_issues'),
            'crawler_critical_total'      => $this->sumField($successfulPages, 'crawler_critical'),
            'crawler_major_total'         => $this->sumField($successfulPages, 'crawler_major'),
            'crawler_minor_total'         => $this->sumField($successfulPages, 'crawler_minor'),
            'credits_used'                => ($analyzedCount * 5),
        ];
    }

    private function getFailedPages(SeoScore $seoScore): array
    {
        // For now, return empty array as we're storing all in DB
        // Can be implemented to fetch from a separate failed_pages table if needed
        return [];
    }

    private function calculateAverage(array $pages, string $field): float
    {
        if (empty($pages)) {
            return 0;
        }

        $sum = array_sum(array_column($pages, $field));
        return $sum / count($pages);
    }

    private function sumField(array $pages, string $field): int
    {
        return array_sum(array_column($pages, $field));
    }



    private function archiveOldIssues(int $projectId, int $currentSeoScoreId): void
    {
        DB::transaction(function () use ($projectId, $currentSeoScoreId) {
            // Get all issues of this project that are NOT from current crawl
            $oldIssues = SeoPageElementIssue::where('project_id', $projectId)
                ->where('seo_score_id', '!=', $currentSeoScoreId)
                ->get();

            if ($oldIssues->isEmpty()) {
                return;
            }

            $insertRows = $oldIssues->map(function (SeoPageElementIssue $issue) {
                return [
                    'original_id'             => $issue->id,
                    'project_id'              => $issue->project_id,
                    'seo_score_id'            => $issue->seo_score_id,
                    'element_type'            => $issue->element_type,
                    'subtype'                 => $issue->subtype,
                    'page_url'                => $issue->page_url,
                    'text'                    => $issue->text,
                    'original_text'           => $issue->original_text,
                    'deployed_text'           => $issue->deployed_text,
                    'ai_text'                 => $issue->ai_text,
                    'fix_generated_at'        => $issue->fix_generated_at,
                    'heading_length'          => $issue->heading_length,
                    'title_length'            => $issue->title_length,
                    'meta_description_length' => $issue->meta_description_length,
                    'img_url'                 => $issue->img_url,
                    'fix_text'                => $issue->fix_text,
                    'status_fix'              => $issue->status_fix,
                    'created_at'              => $issue->created_at,
                    'updated_at'              => $issue->updated_at,
                    'archived_at'             => now(),
                ];
            })->toArray();

            // 1) Insert into archive table
            SeoPageElementIssueArchive::insert($insertRows);

            // 2) Delete from main table
            SeoPageElementIssue::whereIn('id', $oldIssues->pluck('id'))->delete();
        });
    }

    // === Dispatch Job
    private function dispatchFixGenerationJobs()
    {
        $issueTypes = ['titleTags', 'metaKeywords', 'metaDescription', 'missingImageAltText', 'missingHeadings'];

        $additionalTypes = ['og_title', 'og_description', 'og_url', 'twitter_card', 'twitter_site', 'twitter_title', 'twitter_description'];

        $delayCounter = 0;

        foreach ($issueTypes as $index => $type) {
            $hasIssues = SeoPageElementIssue::where('project_id', $this->project->id)
                ->where('element_type', $type)
                ->exists();

            if ($hasIssues) {
                // Dispatch with staggered delay to prevent rate limiting
                $delay = $delayCounter * 10; // 10 seconds between each type

                GenerateSeoFixesJob::dispatch($this->project->id, $type)
                    ->onQueue('seo-fixes')
                    ->delay(now()->addSeconds($delay));

                $delayCounter++; // Increment counter after dispatching

            }
        }

        foreach ($additionalTypes as $type) {
            $hasIssues = \App\Models\SeoAuditAdditionalData::where('project_id', $this->project->id)
                ->exists();

            if ($hasIssues) {
                $delay = $delayCounter * 10;
                GenerateSeoFixesJob::dispatch($this->project->id, $type)
                    ->onQueue('seo-fixes')
                    ->delay(now()->addSeconds($delay));
                $delayCounter++;
            }
        }
        FinalSeoJob::dispatch($this->userId)
            ->onQueue('seo-fixes')
            ->delay(now()->addSeconds($delayCounter * 10));
    }
}
