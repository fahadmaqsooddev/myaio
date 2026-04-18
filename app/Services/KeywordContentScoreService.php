<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\KeywordContentScore;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class KeywordContentScoreService
{
    protected $apiKey;
    protected $apiUrl;
    protected $serpUrl;
    protected $serpApiKey;
    protected $dataForSeoUser;
    protected $dataForSeoPass;

    public function __construct()
    {
        $this->apiKey = env('SEOREVIEWTOOL_API_KEY');
        $this->apiUrl = "https://api.seoreviewtools.com/seo-content-analysis-4-1/";
        $this->serpUrl = env('SERP_API_URL');
        $this->serpApiKey = env('SEOREVIEWTOOL_API_KEY');
        $this->dataForSeoUser = env('DATAFORSEO_LOGIN');
        $this->dataForSeoPass = env('DATAFORSEO_PASSWORD');
    }

    /**
     * Fetch content score + average referring domains (DataForSEO)
     */
    public function fetchScores(int $auditId, string $url, array $keywords, string $location): array
    {
        $results = [];

        // Load all existing scores at once (1 SQL query)
        $existingScores = KeywordContentScore::where('audit_id', $auditId)
            ->whereIn('keyword', $keywords)
            ->get()
            ->keyBy('keyword');

        // Pre-build related keywords for each keyword
        $relatedForKeyword = [];
        foreach ($keywords as $kw) {
            $relatedForKeyword[$kw] = collect($keywords)
                ->reject(fn($k) => trim(strtolower($k)) === trim(strtolower($kw)))
                ->map('trim')
                ->unique()
                ->implode('|');
        }

        foreach ($keywords as $keyword) {
            $keywordStart = microtime(true);

            Log::info("🔍 Processing keyword: {$keyword}", [
                'audit_id' => $auditId,
                'url' => $url,
                'location' => $location
            ]);

            $relatedKeywords = $relatedForKeyword[$keyword];
            $existing = $existingScores[$keyword] ?? null;

            // Check cache
            if ($existing && $existing->updated_at >= now()->subDays(7)) {
                $results[] = [
                    'audit_id' => $auditId,
                    'keyword' => $keyword,
                    'content_score' => $existing->content_score,
                    'source' => 'database',
                    'status_code' => 200,
                    'execution_time' => round(microtime(true) - $keywordStart, 2)
                ];
                continue;
            }

            try {
                // 🔍 Log request
                Log::info("📤 SEOReviewTools Request Payload", [
                    'endpoint' => $this->apiUrl,
                    'query_params' => [
                        'url'     => $url,
                        'keyword' => $keyword,
                        'relatedkeywords' => $relatedKeywords,
                        'key'     => $this->apiKey,
                    ]
                ]);

                // API request
                $contentResponse = Http::timeout(45)->get($this->apiUrl, [
                    'url'     => $url,
                    'keyword' => $keyword,
                    'relatedkeywords' => $relatedKeywords,
                    'key'     => $this->apiKey,
                ]);

                if (!$contentResponse->successful()) {
                    $results[] = $this->errorResult($auditId, $keyword, $contentResponse->status(), "Content API failed");
                    continue;
                }

                $score = $contentResponse->json()['data']['Overview']['Overall SEO score'] ?? 0;

                KeywordContentScore::updateOrCreate(
                    ['audit_id' => $auditId, 'keyword' => $keyword],
                    ['content_score' => $score, 'updated_at' => now()]
                );

                $results[] = [
                    'audit_id' => $auditId,
                    'keyword' => $keyword,
                    'content_score' => $score,
                    'source' => 'api',
                    'status_code' => 200,
                    'execution_time' => round(microtime(true) - $keywordStart, 2)
                ];

            } catch (\Exception $e) {
                $results[] = $this->errorResult($auditId, $keyword, 500, $e->getMessage());
            }
        }

        return $results;
    }


    public function fetchAverageReferringDomains(int $auditId, string $url, array $keywords, string $location): array{

        $results = [];

        $relatedKeywords = is_array($keywords)
            ? implode('|', array_map('trim', $keywords))
            : str_replace(',', '|', $keywords);

        foreach ($keywords as $keyword) {
            $keywordStart = microtime(true);

            Log::info("🔍 Processing keyword: {$keyword}", [
                'audit_id' => $auditId,
                'url' => $url,
                'location' => $location
            ]);

            $existing = KeywordContentScore::where('audit_id', $auditId)
                ->where('keyword', $keyword)
                ->first();

            $relatedKeywords = collect($keywords)
                ->reject(fn($k) => trim(strtolower($k)) === trim(strtolower($keyword)))
                ->map('trim')
                ->unique()
                ->implode('|');

            // ✅ Cache check (7 days)
            if ($existing && Carbon::parse($existing->updated_at)->greaterThanOrEqualTo(now()->subDays(7))) {
                $results[] = [
                    'audit_id' => $existing->audit_id,
                    'keyword' => $existing->keyword,
                    'average_referring_domains' => $existing->average_referring_domains,
                    'source' => 'database',
                    'status_code' => 200,
                    'execution_time' => round(microtime(true) - $keywordStart, 2)
                ];
                continue;
            }

            try {
                // ✅ Step 1: SERP API
                $serpResponse = Http::timeout(30)->get($this->serpUrl, [
                    'keyword'  => $keyword,
                    'hl'       => 'English',
                    'location' => $location,
                    'key'      => $this->serpApiKey,
                ]);

                if (!$serpResponse->successful()) {
                    $results[] = $this->errorResult($auditId, $keyword, $serpResponse->status(), "SERP API failed");
                    continue;
                }

                $serpData = $serpResponse->json();
                $competitorUrls = collect($serpData['data']['data'] ?? [])
                    ->pluck('url')
                    ->filter(fn($u) => filter_var($u, FILTER_VALIDATE_URL))
                    ->unique()
                    ->take(6)
                    ->values()
                    ->toArray();

                array_unshift($competitorUrls, $url);
                $urlsToAnalyze = array_slice($competitorUrls, 0, 7);

                // ✅ Step 3: Referring Domains (DataForSEO)
                $refCounts = [];
                foreach ($urlsToAnalyze as $targetUrl) {
                    try {
                        $payload = [[ "target" => $targetUrl, "target_type" => "url" ]];
                        $refResponse = Http::timeout(60)
                            ->withBasicAuth($this->dataForSeoUser, $this->dataForSeoPass)
                            ->post("https://api.dataforseo.com/v3/backlinks/referring_domains/live", $payload);

                        if ($refResponse->successful()) {
                            $refData = $refResponse->json();
                            $count = $refData['tasks'][0]['result'][0]['total_count'] ?? 0;
                            $refCounts[] = $count;
                        }
                    } catch (\Exception $e) {
                        Log::error("❌ Referring domain exception", [
                            'url' => $targetUrl,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                $averageRefDomains = !empty($refCounts)
                    ? round(array_sum($refCounts) / count($refCounts))
                    : null;

                KeywordContentScore::updateOrCreate(
                    ['audit_id' => $auditId, 'keyword' => $keyword],
                    [
                        'average_referring_domains' => $averageRefDomains,
                        'updated_at' => now(),
                    ]
                );

                $results[] = [
                    'audit_id' => $auditId,
                    'keyword' => $keyword,
                    'average_referring_domains' => $averageRefDomains,
                    'source' => 'api',
                    'status_code' => 200,
                    'execution_time' => round(microtime(true) - $keywordStart, 2)
                ];
            } catch (\Exception $e) {
                $results[] = $this->errorResult($auditId, $keyword, 500, $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Standardized error result format
     */
    protected function errorResult($auditId, $keyword, $status, $message)
    {
        return [
            'audit_id' => $auditId,
            'keyword' => $keyword,
            'content_score' => null,
            'average_referring_domains' => null,
            'source' => 'error',
            'status_code' => $status,
            'error_message' => $message,
            'execution_time' => null
        ];
    }
}
