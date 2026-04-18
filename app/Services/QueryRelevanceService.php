<?php

namespace App\Services;

use App\Models\QueryRelevanceAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QueryRelevanceService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getQueryRelevanceAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = QueryRelevanceAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached query relevance analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new query relevance analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // Fetch page structure
        $pageStructure = $this->fetchPageStructure($url);
        
        if (!$pageStructure) {
            throw new \Exception('Failed to fetch page structure from URL');
        }

        // Analyze relevance using OpenAI
        $analysisResult = $this->analyzeRelevanceWithAI($pageStructure, $keyword);

        // Save to database
        $queryRelevanceAnalysis = QueryRelevanceAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'title_relevance_score' => $analysisResult['title_relevance_score'],
            'headings_relevance_score' => $analysisResult['headings_relevance_score'],
            'overall_relevance_score' => $analysisResult['overall_relevance_score'],
            'page_title' => $pageStructure['title'],
            'headings_data' => $pageStructure['headings'],
            'raw_analysis_result' => $analysisResult
        ]);

        return $this->formatResponse($queryRelevanceAnalysis);
    }

    protected function fetchPageStructure($url)
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])
            ->timeout(45)
            ->retry(2, 700)
            ->get($url);

            if (!$response->successful()) {
                return null;
            }

            $html = $response->body();
            
            // Parse HTML structure
            return $this->parseHtmlStructure($html);

        } catch (\Exception $e) {
            Log::error('Error fetching page structure for query relevance analysis', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    protected function parseHtmlStructure($html)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new \DOMXPath($dom);

        // Extract title
        $titleNode = $xpath->query('//title')->item(0);
        $title = $titleNode ? trim($titleNode->textContent) : '';

        // Extract headings (H1-H6)
        $headings = [];
        $headingNodes = $xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6');
        
        foreach ($headingNodes as $heading) {
            $headingText = trim($heading->textContent);
            if (!empty($headingText)) {
                $headings[] = $headingText;
            }
        }

        libxml_clear_errors();
        
        return [
            'title' => $title,
            'headings' => $headings
        ];
    }

    protected function analyzeRelevanceWithAI($pageStructure, $keyword)
    {
        $prompt = $this->buildAnalysisPrompt($pageStructure, $keyword);
        
        try {
            if (method_exists($this->openaiService, 'generateText')) {
                $response = $this->openaiService->generateText($prompt);
            } elseif (method_exists($this->openaiService, 'callOpenAi')) {
                $response = $this->openaiService->callOpenAi([
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert SEO analyst specializing in query relevance analysis. Analyze how well page titles and headings align with target keywords.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.1,
                    'max_tokens' => 1500
                ]);
            } else {
                $response = $this->makeDirectOpenAICall($prompt);
            }

            // Handle different response formats
            if (is_array($response) && isset($response['choices'][0]['message']['content'])) {
                $content = $response['choices'][0]['message']['content'];
            } elseif (is_string($response)) {
                $content = $response;
            } else {
                throw new \Exception('Unexpected OpenAI response format');
            }

            // Extract JSON from response
            $jsonMatch = [];
            if (preg_match('/\{.*\}/s', $content, $jsonMatch)) {
                $analysisResult = json_decode($jsonMatch[0], true);
                
                if (!$analysisResult) {
                    throw new \Exception('Failed to parse OpenAI JSON response');
                }
                
                return $analysisResult;
            }

            throw new \Exception('No valid JSON found in OpenAI response');

        } catch (\Exception $e) {
            Log::error('OpenAI query relevance analysis failed', [
                'error' => $e->getMessage(),
                'keyword' => $keyword
            ]);
            
            // Return fallback analysis based on basic keyword matching
            return $this->performFallbackAnalysis($pageStructure, $keyword);
        }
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
        ])->timeout(90)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert SEO analyst specializing in query relevance analysis. Analyze how well page titles and headings align with target keywords.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1,
            'max_tokens' => 1500
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API call failed: ' . $response->body());
        }

        return $response->json();
    }

    protected function buildAnalysisPrompt($pageStructure, $keyword)
    {
        $title = $pageStructure['title'];
        $headings = implode("\n", $pageStructure['headings']);
    
        return "Analyze the query relevance for the target keyword: '{$keyword}'
    
    PAGE TITLE:
    {$title}
    
    HEADINGS:
    {$headings}
    
    Please return your analysis as JSON in this exact format:
    {
      \"title_relevance_score\": <0-100>,
      \"headings_relevance_score\": <0-100>,
      \"overall_relevance_score\": <0-100>,
      \"title_analysis\": \"detailed explanation of title relevance\",
      \"headings_analysis\": \"detailed explanation of headings relevance\",
      \"recommendations\": [\"recommendation 1\", \"recommendation 2\"]
    }
    
    ANALYSIS CRITERIA:
    
    1. Title Relevance (0-100):
       - Exact keyword match: 90-100
       - Partial keyword match: 60-89
       - Synonyms/related terms: 30-59
       - No relevance: 0-29
       - Consider keyword placement (earlier is stronger), intent fit, and naturalness.
       - Reward clarity; penalize stuffing or awkward phrasing.
    
    2. Headings Relevance (0-100):
       - Count headings containing the keyword or close variations.
       - Weight H1 > H2 > H3–H6.
       - Evaluate semantic coverage of subtopics; reward variety of natural variants.
       - Penalize shallow/thin sections or repetitive phrasing.
    
    3. Overall Relevance Score:
       - Weighted: 40% title + 60% headings.
       - Bonus for consistent thematic alignment with user intent.
       - Penalty for keyword stuffing or irrelevant sections.
    
    4. Recommendations:
       - Provide concrete, shippable edits for title and headings.
       - Identify missing keyword opportunities and subtopics.
    
    Return only the JSON, no additional text.";
    }
    

    protected function performFallbackAnalysis($pageStructure, $keyword)
    {
        $title = strtolower($pageStructure['title']);
        $keyword_lower = strtolower($keyword);
        $keyword_words = explode(' ', $keyword_lower);
        
        // Analyze title relevance
        $titleScore = 0;
        if (strpos($title, $keyword_lower) !== false) {
            $titleScore = 85; // Exact match
        } else {
            // Check for partial matches
            $matchCount = 0;
            foreach ($keyword_words as $word) {
                if (strlen($word) > 2 && strpos($title, $word) !== false) {
                    $matchCount++;
                }
            }
            $titleScore = min(70, ($matchCount / count($keyword_words)) * 70);
        }
        
        // Analyze headings relevance
        $headings = $pageStructure['headings'];
        $headingsScore = 0;
        $relevantHeadings = 0;
        
        foreach ($headings as $heading) {
            $heading_lower = strtolower($heading);
            if (strpos($heading_lower, $keyword_lower) !== false) {
                $relevantHeadings++;
            } else {
                // Check for partial matches
                foreach ($keyword_words as $word) {
                    if (strlen($word) > 2 && strpos($heading_lower, $word) !== false) {
                        $relevantHeadings += 0.5;
                        break;
                    }
                }
            }
        }
        
        if (count($headings) > 0) {
            $headingsScore = min(100, ($relevantHeadings / count($headings)) * 100);
        }
        
        // Calculate overall score
        $overallScore = round(($titleScore * 0.4) + ($headingsScore * 0.6));
        
        return [
            'title_relevance_score' => round($titleScore),
            'headings_relevance_score' => round($headingsScore),
            'overall_relevance_score' => $overallScore,
            'title_analysis' => $titleScore > 70 ? 'Good keyword alignment in title' : 'Title could better target the keyword',
            'headings_analysis' => $headingsScore > 50 ? 'Headings show good keyword coverage' : 'Headings need better keyword optimization',
            'recommendations' => [
                $titleScore < 70 ? 'Include target keyword in page title' : 'Title optimization is good',
                $headingsScore < 50 ? 'Add target keyword to more headings' : 'Heading optimization is adequate'
            ]
        ];
    }

    protected function formatResponse($queryRelevanceAnalysis)
    {
        return [
            'title_relevance_score' => $queryRelevanceAnalysis->title_relevance_score,
            'headings_relevance_score' => $queryRelevanceAnalysis->headings_relevance_score,
            'overall_relevance_score' => $queryRelevanceAnalysis->overall_relevance_score,
            'page_title' => $queryRelevanceAnalysis->page_title,
            'headings_data' => $queryRelevanceAnalysis->headings_data ?? []
        ];
    }
}
