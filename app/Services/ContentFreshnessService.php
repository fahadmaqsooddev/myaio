<?php

namespace App\Services;

use App\Models\ContentFreshnessAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ContentFreshnessService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getContentFreshnessAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = ContentFreshnessAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached content freshness analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            
            // Load the relationship to get the main analysis score
            $existing->load('contentQualityAnalysis');
            
            // Update main analysis table with the score if not already set
            $this->updateMainAnalysisScore($contentQualityAnalysisId, $this->calculateFreshnessScore($existing));
            
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new content freshness analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // Get your content publication date
        $yourPublicationDate = $this->extractPublicationDate($url);

        // Get SERP data from DataForSEO
        $serpData = $this->getSerpData($keyword);

        // Analyze freshness
        $analysisResult = $this->analyzeFreshness($yourPublicationDate, $serpData, $keyword);

        // Save to database
        $contentFreshnessAnalysis = ContentFreshnessAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'your_publication_date' => $analysisResult['your_publication_date'],
            'your_freshness_status' => $analysisResult['your_freshness_status'],
            'your_age_in_days' => $analysisResult['your_age_in_days'],
            'average_serp_age_days' => $analysisResult['average_serp_age_days'],
            'serp_urls' => $analysisResult['serp_urls'],
            'raw_analysis_result' => $analysisResult
        ]);

        // Update main analysis table with the calculated score
        $score = $this->calculateFreshnessScore($contentFreshnessAnalysis);
        $this->updateMainAnalysisScore($contentQualityAnalysisId, $score);

        // Load the relationship to get the main analysis score
        $contentFreshnessAnalysis->load('contentQualityAnalysis');
        return $this->formatResponse($contentFreshnessAnalysis);
    }

    /**
     * Try to extract a publication (or modified) date from a page.
     */
    protected function extractPublicationDate(string $url): ?Carbon
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(30)->get($url);

            if (!$response->successful()) {
                return null;
            }

            $html = $response->body();

            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $xp = new \DOMXPath($dom);

            // 1) Common meta/time selectors (published then modified)
            $selectors = [
                '//meta[@property="article:published_time"]/@content',
                '//meta[@name="publishdate"]/@content',
                '//meta[@name="pubdate"]/@content',
                '//meta[@name="datePublished"]/@content',
                '//meta[@itemprop="datePublished"]/@content',
                '//time[@datetime]/@datetime',
                // fallbacks (modified)
                '//meta[@property="article:modified_time"]/@content',
                '//meta[@name="lastmod"]/@content',
                '//meta[@itemprop="dateModified"]/@content',
            ];
            foreach ($selectors as $q) {
                $n = $xp->query($q);
                if ($n->length) {
                    try {
                        return Carbon::parse($n->item(0)->nodeValue);
                    } catch (\Exception $e) {
                        // continue to next selector
                    }
                }
            }

            // 2) JSON-LD (single or array or @graph)
            foreach ($xp->query('//script[@type="application/ld+json"]') as $script) {
                $raw = trim($script->textContent);
                if ($raw === '') {
                    continue;
                }

                // Some sites add invalid JSON with trailing commas – best-effort fix
                $raw = preg_replace('/,\s*([\]}])/m', '$1', $raw);

                $data = json_decode($raw, true);
                if (!$data) {
                    continue;
                }

                $candidates = is_array($data) ? $data : [$data];
                foreach ($candidates as $node) {
                    if (isset($node['@graph']) && is_array($node['@graph'])) {
                        foreach ($node['@graph'] as $g) {
                            $d = $g['datePublished'] ?? $g['dateCreated'] ?? $g['dateModified'] ?? null;
                            if ($d) {
                                try { return Carbon::parse($d); } catch (\Exception $e) {}
                            }
                        }
                    } else {
                        $d = $node['datePublished'] ?? $node['dateCreated'] ?? $node['dateModified'] ?? null;
                        if ($d) {
                            try { return Carbon::parse($d); } catch (\Exception $e) {}
                        }
                    }
                }
            }

            libxml_clear_errors();
            return null;

        } catch (\Exception $e) {
            Log::error('Error extracting publication date', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        }
    }

    protected function getSerpData(string $keyword): array
    {
        // Try DataForSEO first
        $dataForSeoData = $this->getDataForSeoSerpData($keyword);
        if ($dataForSeoData) {
            return $dataForSeoData;
        }

        // Fallback to SEOReviewTool (if available)
        return $this->getSeoReviewToolData($keyword);
    }

    /**
     * DataForSEO: POST task, wait (tasks_ready), fetch ADVANCED result, parse.
     */
    protected function getDataForSeoSerpData(string $keyword): ?array
    {
        try {
            $login = config('services.dataforseo.login');
            $password = config('services.dataforseo.password');

            if (!$login || !$password) {
                Log::warning('DataForSEO credentials not configured');
                return null;
            }

            // 1) POST task
            $taskResponse = Http::withBasicAuth($login, $password)
                ->timeout(30)
                ->post('https://api.dataforseo.com/v3/serp/google/organic/task_post', [[
                    "keyword"       => $keyword,
                    "location_code" => 2840,     // United States
                    "language_code" => "en",
                    "device"        => "desktop"
                ]]);

            if (!$taskResponse->successful()) {
                Log::error('DataForSEO task_post failed', [
                    'status' => $taskResponse->status(),
                    'body'   => $taskResponse->body()
                ]);
                return null;
            }

            $taskData = $taskResponse->json();
            $taskId = $taskData['tasks'][0]['id'] ?? null;
            if (!$taskId) {
                Log::error('DataForSEO: task id missing', $taskData);
                return null;
            }

            // 2) Poll tasks_ready (up to ~30s)
            $ready = false;
            for ($i = 0; $i < 10; $i++) {
                $readyResp = Http::withBasicAuth($login, $password)
                    ->timeout(15)
                    ->get('https://api.dataforseo.com/v3/serp/google/organic/tasks_ready');

                if ($readyResp->successful()) {
                    $readyData = $readyResp->json();
                    $ids = collect($readyData['tasks'] ?? [])->pluck('id')->all();
                    if (in_array($taskId, $ids, true)) {
                        $ready = true;
                        break;
                    }
                }
                usleep(3_000_000); // 3s
            }
            if (!$ready) {
                Log::info('DataForSEO: proceeding without tasks_ready match; trying to fetch result');
            }

            // 3) GET result (ADVANCED)
            $resultResponse = Http::withBasicAuth($login, $password)
                ->timeout(45)
                ->get("https://api.dataforseo.com/v3/serp/google/organic/task_get/advanced/{$taskId}");

            if (!$resultResponse->successful()) {
                Log::error('DataForSEO task_get advanced failed', [
                    'task_id' => $taskId,
                    'status'  => $resultResponse->status(),
                    'body'    => $resultResponse->body()
                ]);
                return null;
            }

            $resultData = $resultResponse->json();

            // Defensive: status check + result presence
            $task = $resultData['tasks'][0] ?? null;
            if (!$task || ($task['status_code'] ?? 0) !== 20000) {
                Log::warning('DataForSEO: unexpected task status', $resultData);
                return null;
            }

            $resultBlocks = $task['result'] ?? [];
            if (empty($resultBlocks)) {
                Log::warning('DataForSEO: no result blocks', $task);
                return null;
            }

            // 4) Parse all items from all blocks
            return $this->processDataForSeoResults($resultBlocks);

        } catch (\Exception $e) {
            Log::error('DataForSEO API error', [
                'error'   => $e->getMessage(),
                'keyword' => $keyword
            ]);
            return null;
        }
    }

    /**
     * Filter: keep article-like URLs only (not socials/homepages/assets).
     */
    protected function isArticleLikeUrl(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST) ?: '';
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        // ban list (social/video/job/cdn)
        $banHosts = [
            'facebook.com','www.facebook.com','instagram.com','www.instagram.com',
            'twitter.com','x.com','www.youtube.com','youtube.com','t.co','linkedin.com',
            'myworkdayjobs.com','disneyplus.com','cengage.com','nifc.gov'
        ];
        foreach ($banHosts as $b) {
            if (stripos($host, $b) !== false) return false;
        }

        // homepages / shallow paths usually no pub date
        $depth = substr_count(trim($path, '/'), '/');
        if ($path === '/' || $path === '' || $depth < 1) return false;

        // file types that are usually not articles
        if (preg_match('/\.(pdf|jpg|jpeg|png|gif|mp4|webm)$/i', $path)) return false;

        return true;
    }

    /**
     * Parse DataForSEO advanced result blocks to a normalized list.
     */
    protected function processDataForSeoResults($resultBlocks): array
    {
        $serpUrls = [];
        $count = 0;

        foreach ($resultBlocks as $block) {
            $items = $block['items'] ?? [];
            foreach ($items as $item) {
                if ($count >= 20) break 2; // top 20 overall

                $type = $item['type'] ?? 'organic';
                $url  = $item['url']  ?? ($item['link'] ?? null);

                if (!$url || $type !== 'organic') continue;
                if (!$this->isArticleLikeUrl($url)) continue;

                // Publication date via page scrape (can be null)
                $pub = $this->extractPublicationDate($url);
                $age = $pub ? abs(Carbon::now()->diffInDays($pub)) : null;

                $serpUrls[] = [
                    'url'              => $url,
                    'title'            => $item['title'] ?? ($item['description'] ?? ''),
                    'publication_date' => $pub ? $pub->format('Y-m-d') : null,
                    'age_in_days'      => $age,
                ];
                $count++;

                // be gentle: brief pause every few lookups
                if ($count % 5 === 0) {
                    usleep(400_000); // 0.4s
                }
            }
        }

        if (empty($serpUrls)) {
            Log::warning('DataForSEO: no article-like organic items parsed');
        }
        return $serpUrls;
    }

    protected function getSeoReviewToolData(string $keyword): array
    {
        // Placeholder for SEOReviewTool integration
        return [];
    }

    /**
     * Freshness analysis (uses safe averaging + null when no SERP ages).
     */
protected function analyzeFreshness(?Carbon $yourPublicationDate, array $serpData, string $keyword): array
{
    $yourAgeInDays = null;
    $freshnessStatus = null;

    // Agar apni page ka date available hai
    if ($yourPublicationDate) {
        $yourAgeInDays = Carbon::now()->diffInDays($yourPublicationDate);
        $freshnessStatus = $this->getFreshnessStatus($yourAgeInDays);
    }

    // SERP ages calculate karo
    $validAges = array_values(array_filter(
        array_map(fn($x) => isset($x['age_in_days']) ? (int)$x['age_in_days'] : null, $serpData),
        fn($v) => is_int($v) && $v >= 0
    ));
    $averageSerpAge = count($validAges) ? (int) round(array_sum($validAges) / count($validAges)) : null;

    // Agar apni publish date missing hai -> fallback on average SERP
    if (!$freshnessStatus && $averageSerpAge !== null) {
        $yourAgeInDays = $averageSerpAge;
        $freshnessStatus = $this->getFreshnessStatus($averageSerpAge);
    }

    // Agar dono hi missing hain -> ek default status de do (e.g. "Not Enough Data")
    if (!$freshnessStatus) {
        $freshnessStatus = 'Not Enough Data';
    }

    // Format SERP URLs
    $formattedSerpUrls = array_map(function ($item) {
        $dateOut = '-';
        if (!empty($item['publication_date'])) {
            try {
                $dateOut = Carbon::parse($item['publication_date'])->format('F j, Y');
            } catch (\Exception $e) {
                $dateOut = '-';
            }
        }
        return [
            'url'  => $item['url'],
            'date' => $dateOut,
        ];
    }, $serpData);

    return [
        'your_publication_date' => $yourPublicationDate,
        'your_freshness_status' => $freshnessStatus,
        'your_age_in_days'      => $yourAgeInDays,
        'average_serp_age_days' => $averageSerpAge,
        'serp_urls'             => $formattedSerpUrls,
    ];
}



    protected function getFreshnessStatus(int $ageInDays): string
    {
        if ($ageInDays <= 7) return 'Ultra Recent';
        if ($ageInDays <= 30) return 'Very Recent';
        if ($ageInDays <= 90) return 'Recent';
        if ($ageInDays <= 180) return 'Fairly Recent';
        if ($ageInDays <= 365) return 'Moderately Fresh';
        if ($ageInDays <= 730) return 'Aging';
        return 'Outdated';
    }

    protected function formatResponse($contentFreshnessAnalysis): array
    {
        // Get the main analysis score if detailed data is empty or different
        $mainAnalysisScore = null;
        if ($contentFreshnessAnalysis->contentQualityAnalysis) {
            $mainAnalysisScore = $contentFreshnessAnalysis->contentQualityAnalysis->content_freshness;
        }
        
        // Calculate score from detailed data
        $detailedScore = $this->calculateFreshnessScore($contentFreshnessAnalysis);
        
        // Use main analysis score if detailed score is null or significantly different
        $finalScore = $detailedScore ?? $mainAnalysisScore;
        
        // Normalize your publication date for output
        $yourPubDateOut = '-';
        if (!empty($contentFreshnessAnalysis->your_publication_date)) {
            try {
                $yourPubDateOut = Carbon::parse($contentFreshnessAnalysis->your_publication_date)->format('F j, Y');
            } catch (\Exception $e) {
                $yourPubDateOut = '-';
            }
        }

        // Normalize SERP urls date field: "Publication date" -> "-"
        $serp = $contentFreshnessAnalysis->serp_urls ?? [];
        $serp = array_map(function ($i) {
            if (!isset($i['date']) || $i['date'] === 'Publication date' || $i['date'] === null || $i['date'] === '') {
                $i['date'] = '-';
            }
            return $i;
        }, is_array($serp) ? $serp : []);

        // Never show "Unknown"
        $statusOut = $contentFreshnessAnalysis->your_freshness_status === 'Unknown'
            ? '-'
            : ($contentFreshnessAnalysis->your_freshness_status ?? '-');

        return [
            'your_publication_date'  => $yourPubDateOut,
            'your_freshness_status'  => $statusOut,
            'your_age_in_days'       => $contentFreshnessAnalysis->your_age_in_days ?? null,
            'average_serp_age_days'  => $contentFreshnessAnalysis->average_serp_age_days,
            'serp_urls'              => $serp,
            'score'                  => $finalScore,
        ];
    }


    protected function calculateFreshnessScore($analysis): int
    {
        // 1) Normalize inputs
        $yourAge = is_numeric($analysis->your_age_in_days) ? (int) $analysis->your_age_in_days : 0;

        // avg null ho to 1000, lekin agar 0 aaya to bhi guard lagao
        $avgRaw = $analysis->average_serp_age_days;
        $averageSerpAge = is_numeric($avgRaw) ? (int) $avgRaw : null;
        if ($averageSerpAge === null) {
            $averageSerpAge = 1000; // fallback when we have no SERP age
        }

        // (Optional): Data not enough case ko neutral score do
        if (($analysis->your_freshness_status ?? '') === 'Not Enough Data') {
            return 50;
        }

        // 2) Base score by yourAge
        $score = 100;
        if ($yourAge <= 7)        $score = 100;
        elseif ($yourAge <= 30)   $score = 95;
        elseif ($yourAge <= 90)   $score = 85;
        elseif ($yourAge <= 180)  $score = 75;
        elseif ($yourAge <= 365)  $score = 65;
        elseif ($yourAge <= 730)  $score = 50;
        else                      $score = 30;

        // 3) Bonus, only if averageSerpAge > 0 (to avoid division by zero)
        if ($averageSerpAge > 0 && $yourAge < $averageSerpAge) {
            $bonus = (($averageSerpAge - $yourAge) / $averageSerpAge) * 20;
            if ($bonus > 20) $bonus = 20;
            $score += $bonus;
        }

        return max(0, min(100, (int) round($score)));
    }

    /**
     * Update the main ContentQualityAnalysis table with the freshness score
     */
    protected function updateMainAnalysisScore($contentQualityAnalysisId, $score)
    {
        try {
            $mainAnalysis = \App\Models\ContentQualityAnalysis::find($contentQualityAnalysisId);
            if ($mainAnalysis && $score !== null) {
                // Update if current score is null or different from calculated score
                if ($mainAnalysis->content_freshness === null || $mainAnalysis->content_freshness != $score) {
                    $mainAnalysis->update(['content_freshness' => $score]);
                    Log::info('Updated main analysis with content freshness score', [
                        'analysis_id' => $contentQualityAnalysisId,
                        'old_score' => $mainAnalysis->content_freshness,
                        'new_score' => $score
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to update main analysis with content freshness score', [
                'analysis_id' => $contentQualityAnalysisId,
                'error' => $e->getMessage()
            ]);
        }
    }

}
