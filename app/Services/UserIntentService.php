<?php

namespace App\Services;

use App\Models\UserIntentAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserIntentService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getUserIntentAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = UserIntentAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached user intent analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            // Load the relationship to get the main analysis score
            $existing->load('contentQualityAnalysis');
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new user intent analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // Analyze your content type
        $yourContentType = $this->analyzeContentType($url);
        
        // Get SERP data from DataForSEO
        $serpData = $this->getSerpData($keyword);
        
        // Analyze SERP content types and find dominant type
        $serpAnalysis = $this->analyzeSerpContentTypes($serpData);
        
        // Calculate intent alignment score
        $intentScore = $this->calculateIntentAlignmentScore($yourContentType, $serpAnalysis);

        // Save to database
        $userIntentAnalysis = UserIntentAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'your_content_type' => $yourContentType,
            'serp_dominant_content_type' => $serpAnalysis['dominant_type'],
            'intent_alignment_score' => $intentScore,
            'serp_urls_data' => $serpAnalysis['urls_data'],
            'raw_analysis_result' => [
                'your_content_type' => $yourContentType,
                'serp_analysis' => $serpAnalysis,
                'intent_score' => $intentScore
            ]
        ]);

        // Load the relationship to get the main analysis score
        $userIntentAnalysis->load('contentQualityAnalysis');
        return $this->formatResponse($userIntentAnalysis);
    }

    protected function analyzeContentType($url)
    {
        try {
            // Fetch article content
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(30)->get($url);

            if (!$response->successful()) {
                return 'Unknown';
            }

            $html = $response->body();
            $text = strip_tags($html);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim(substr($text, 0, 10000));

            // Analyze with OpenAI
            return $this->analyzeContentTypeWithAI($text, $url);

        } catch (\Exception $e) {
            Log::error('Error analyzing content type', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return 'Unknown';
        }
    }

    protected function analyzeContentTypeWithAI($text, $url)
    {
        $prompt = "Analyze the following content and classify its type. Return only one of these content types:
        - Tutorial/Guide
        - Informational Article
        - Product Review
        - Comparison
        - List/Listicle
        - How-To Guide
        - News Article
        - Research/Study
        - FAQ
        - Opinion/Editorial
    
        Content to analyze:
        URL: {$url}
    
        TEXT:
        {$text}
    
        Return only the content type classification, nothing else.";
    
        try {
            if (method_exists($this->openaiService, 'generateText')) {
                $response = $this->openaiService->generateText($prompt);
            } elseif (method_exists($this->openaiService, 'callOpenAi')) {
                $response = $this->openaiService->callOpenAi([
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert content classifier. Classify content types accurately based on structure and purpose.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.1,
                    'max_tokens' => 50
                ]);
            } else {
                $response = $this->makeDirectOpenAICall($prompt);
            }
    
            // Extract content type from response
            if (is_array($response) && isset($response['choices'][0]['message']['content'])) {
                $contentType = trim($response['choices'][0]['message']['content']);
            } elseif (is_string($response)) {
                $contentType = trim($response);
            } else {
                return 'Unknown';
            }
    
            return $contentType ?: 'Unknown';
    
        } catch (\Exception $e) {
            Log::error('OpenAI content type analysis failed', [
                'error' => $e->getMessage(),
                'url' => $url
            ]);
            return 'Unknown';
        }
    }
    

    protected function getSerpData($keyword): array
    {
        try {
            $login = config('services.dataforseo.login');
            $password = config('services.dataforseo.password');

            if (!$login || !$password) {
                Log::warning('DataForSEO credentials not configured');
                return [];
            }
            if (!is_string($keyword) || trim($keyword) === '') {
                Log::warning('SERP keyword missing/empty');
                return [];
            }

            // 1) Create task
            $taskResponse = Http::withBasicAuth($login, $password)
                ->retry(2, 500, throw: false)
                ->timeout(30)
                ->post('https://api.dataforseo.com/v3/serp/google/organic/task_post', [[
                    "keyword"       => $keyword,
                    "location_code" => 2840,     // US
                    "language_code" => "en",
                    "device"        => "desktop"
                ]]);

            if (!$taskResponse->successful()) {
                Log::error('DFSEO task_post failed', ['status' => $taskResponse->status(), 'body' => $taskResponse->body()]);
                return [];
            }

            $taskData = $taskResponse->json();
            $taskId = $taskData['tasks'][0]['id'] ?? null;
            if (!$taskId) {
                Log::error('DFSEO: task id missing', $taskData);
                return [];
            }

            // 2) Poll tasks_ready (up to ~30s)
            $ready = $this->pollTasksReady($login, $password, $taskId, 10, 3);
            if (!$ready) {
                Log::info('DFSEO: tasks_ready did not include id; will try fetching anyway');
            }

            // 3) Fetch ADVANCED result
            $resultResponse = Http::withBasicAuth($login, $password)
                ->retry(2, 800, throw: false)
                ->timeout(45)
                ->get("https://api.dataforseo.com/v3/serp/google/organic/task_get/advanced/{$taskId}");

            if (!$resultResponse->successful()) {
                Log::error('DFSEO task_get advanced failed', ['status' => $resultResponse->status(), 'body' => $resultResponse->body()]);
                return [];
            }

            $resultData = $resultResponse->json();
            $task = $resultData['tasks'][0] ?? null;

            // status_code 20000 = ok
            if (!$task || ($task['status_code'] ?? 0) !== 20000) {
                Log::warning('DFSEO: unexpected task status', $resultData);
                return [];
            }

            $resultBlocks = $task['result'] ?? [];
            if (empty($resultBlocks)) {
                Log::warning('DFSEO: no result blocks');
                return [];
            }

            return $this->processSerpResults($resultBlocks);

        } catch (\Throwable $e) {
            Log::error('DataForSEO SERP data fetch failed', ['error' => $e->getMessage(), 'keyword' => $keyword]);
            return [];
        }
    }


    /**
     * Parse ADVANCED result blocks → top 20 organic items (url/title/description).
     */
    protected function processSerpResults($resultBlocks): array
    {
        $serpUrls = [];
        foreach ($resultBlocks as $block) {
            $items = $block['items'] ?? [];
            foreach ($items as $item) {
                if (count($serpUrls) >= 20) break 2;
                if (($item['type'] ?? '') !== 'organic') continue;

                $url  = $item['url'] ?? ($item['link'] ?? null);
                if (!$url) continue;

                $serpUrls[] = [
                    'url'         => $url,
                    'title'       => $item['title'] ?? ($item['description'] ?? ''),
                    'description' => $item['description'] ?? '',
                ];
            }
        }
        if (empty($serpUrls)) {
            Log::warning('DFSEO: no organic items parsed from advanced blocks');
        }
        return $serpUrls;
    }


    protected function analyzeSerpContentTypes($serpData)
    {
        $contentTypes = [];
        $urlsData = [];

        foreach ($serpData as $index => $item) {
            if ($index >= 10) break; // Analyze top 10 for performance
            
            $contentType = $this->classifyUrlContentType($item);
            $contentTypes[] = $contentType;
            
            $urlsData[] = [
                'url' => $item['url'],
                'contentType' => $contentType
            ];

            // Rate limiting
            if ($index > 0 && $index % 3 === 0) {
                sleep(1);
            }
        }

        // Find dominant content type
        $typeCounts = array_count_values($contentTypes);
        arsort($typeCounts);
        $dominantType = array_key_first($typeCounts) ?: 'Unknown';

        return [
            'dominant_type' => $dominantType,
            'type_distribution' => $typeCounts,
            'urls_data' => $urlsData
        ];
    }

    protected function classifyUrlContentType($serpItem)
    {
        try {
            // Analyze based on title and description first (faster)
            $title = $serpItem['title'] ?? '';
            $description = $serpItem['description'] ?? '';
            $url = $serpItem['url'] ?? '';

            $combinedText = $title . ' ' . $description;

            // Quick classification based on patterns
            if (preg_match('/\b(how\s+to|tutorial|guide|step\s+by\s+step)\b/i', $combinedText)) {
                return 'Tutorial/Guide';
            }
            if (preg_match('/\b(review|rating|pros\s+and\s+cons)\b/i', $combinedText)) {
                return 'Product Review';
            }
            if (preg_match('/\b(vs|versus|comparison|compare)\b/i', $combinedText)) {
                return 'Comparison';
            }
            if (preg_match('/\b(\d+\s+ways|\d+\s+tips|\d+\s+best|top\s+\d+)\b/i', $combinedText)) {
                return 'List/Listicle';
            }

            // For more detailed analysis, fetch the page content
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ])->timeout(15)->get($url);

            if ($response->successful()) {
                $html = $response->body();
                $text = strip_tags($html);
                $text = trim(substr($text, 0, 5000));

                if (strlen($text) > 100) {
                    return $this->analyzeContentTypeWithAI($text, $url);
                }
            }

            return 'Informational Article';

        } catch (\Exception $e) {
            Log::warning('Error classifying SERP content type', [
                'url' => $serpItem['url'] ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            return 'Informational Article';
        }
    }

    protected function calculateIntentAlignmentScore($yourType, $serpAnalysis)
    {
        $dominantType = $serpAnalysis['dominant_type'];
        $typeDistribution = $serpAnalysis['type_distribution'];

        // Perfect match with dominant type
        if ($yourType === $dominantType) {
            return 100;
        }

        // Check if your type is present in SERP
        if (isset($typeDistribution[$yourType])) {
            $yourTypeCount = $typeDistribution[$yourType];
            $totalCount = array_sum($typeDistribution);
            $yourTypePercentage = ($yourTypeCount / $totalCount) * 100;

            // Score based on percentage presence
            if ($yourTypePercentage >= 30) return 75;
            if ($yourTypePercentage >= 20) return 50;
            if ($yourTypePercentage >= 10) return 25;
            return 15; // Present but minimal
        }

        // Not present in SERP top results
        return 5;
    }

    protected function makeDirectOpenAICall($prompt)
    {
        $apiKey = config('services.openai.api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenAI API key not configured');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert content classifier. Classify content types accurately based on structure and purpose.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1,
            'max_tokens' => 50
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API call failed: ' . $response->body());
        }

        return $response->json();
    }

    protected function formatResponse($userIntentAnalysis)
    {
        // Get the main analysis score if detailed data is empty or different
        $mainAnalysisScore = null;
        if ($userIntentAnalysis->contentQualityAnalysis) {
            $mainAnalysisScore = $userIntentAnalysis->contentQualityAnalysis->user_intent;
        }
        
        // Use main analysis score if detailed score is null or significantly different
        $detailedScore = $userIntentAnalysis->intent_alignment_score;
        $finalScore = $detailedScore ?? $mainAnalysisScore;
        
        // Generate description based on final score
        $description = $this->getDescriptionFromScore($finalScore, $userIntentAnalysis->your_content_type, $userIntentAnalysis->serp_dominant_content_type);

        return [
            'score' => $finalScore,
            'description' => $description,
            'your_content_type' => $userIntentAnalysis->your_content_type,
            'serp_dominant_content_type' => $userIntentAnalysis->serp_dominant_content_type,
            'serp_urls_data' => $userIntentAnalysis->serp_urls_data ?? []
        ];
    }

    protected function getDescriptionFromScore($score, $yourType, $dominantType)
    {
        if ($score >= 90) {
            return "Perfect alignment! Your content type matches the dominant SERP content type.";
        }
        if ($score >= 70) {
            return "Strong alignment. Your content type is well-represented in search results.";
        }
        if ($score >= 40) {
            return "Moderate alignment. Your content type appears in search results but isn't dominant.";
        }
        if ($score >= 15) {
            return "Your content type is present in SERPs but not dominant.";
        }
        
        return "Low alignment. Your content type differs significantly from what users typically find.";
    }

    protected function pollTasksReady(string $login, string $password, string $taskId, int $tries = 10, int $sleepSeconds = 3): bool
    {
        for ($i = 0; $i < $tries; $i++) {
            $readyResp = Http::withBasicAuth($login, $password)
                ->retry(1, 300, throw: false)
                ->timeout(15)
                ->get('https://api.dataforseo.com/v3/serp/google/organic/tasks_ready');

            if ($readyResp->successful()) {
                $readyData = $readyResp->json();
                $ids = collect($readyData['tasks'] ?? [])->pluck('id')->all();
                if (in_array($taskId, $ids, true)) {
                    return true;
                }
            }
            sleep($sleepSeconds);
        }
        return false;
    }

}
