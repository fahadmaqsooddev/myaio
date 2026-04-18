<?php

namespace App\Services;

use App\Models\FactualityAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FactualityService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getFactualityAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = FactualityAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached factuality analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            // Load the relationship to get the main analysis score
            $existing->load('contentQualityAnalysis');
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new factuality analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // Fetch article content
        $articleText = $this->fetchArticleText($url);
        
        if (!$articleText) {
            throw new \Exception('Failed to fetch article content from URL');
        }

        // Analyze with OpenAI
        $analysisResult = $this->analyzeWithOpenAI($articleText, $keyword);

        // Save to database
        $factualityAnalysis = FactualityAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'total_triples_count' => $analysisResult['total_triples']['count'],
            'total_triples' => $analysisResult['total_triples']['triples'],
            'eav_triples_count' => $analysisResult['eav_triples']['count'],
            'eav_triples' => $analysisResult['eav_triples']['triples'],
            'spo_triples_count' => $analysisResult['spo_triples']['count'],
            'spo_triples' => $analysisResult['spo_triples']['triples'],
            'numerical_triples_count' => $analysisResult['numerical_triples']['count'],
            'numerical_triples' => $analysisResult['numerical_triples']['triples'],
            'semantic_triples_count' => $analysisResult['semantic_triples']['count'],
            'semantic_triples' => $analysisResult['semantic_triples']['triples'],
            'raw_analysis_result' => $analysisResult
        ]);

        // Load the relationship to get the main analysis score
        $factualityAnalysis->load('contentQualityAnalysis');
        return $this->formatResponse($factualityAnalysis);
    }

    protected function fetchArticleText($url)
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
            
            // Extract text content (simplified)
            $text = strip_tags($html);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);

            // Limit text length for API efficiency
            return substr($text, 0, 15000);

        } catch (\Exception $e) {
            Log::error('Error fetching article text for factuality analysis', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    protected function analyzeWithOpenAI($text, $keyword)
    {
        $prompt = $this->buildAnalysisPrompt($text, $keyword);
        
        try {
            // Try different possible method names in your OpenAI service
            if (method_exists($this->openaiService, 'generateText')) {
                $response = $this->openaiService->generateText($prompt);
            } elseif (method_exists($this->openaiService, 'callOpenAi')) {
                $response = $this->openaiService->callOpenAi([
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert knowledge graph analyst. Extract semantic triples from the provided text and return precise metrics in the exact JSON format requested.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.1,
                    'max_tokens' => 2000
                ]);
            } else {
                // Fallback: direct HTTP call to OpenAI API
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
            Log::error('OpenAI factuality analysis failed', [
                'error' => $e->getMessage(),
                'keyword' => $keyword
            ]);
            throw $e;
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
                    'content' => 'You are an expert knowledge graph analyst. Extract semantic triples from the provided text and return precise metrics in the exact JSON format requested.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1,
            'max_tokens' => 2000
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API call failed: ' . $response->body());
        }

        return $response->json();
    }

    protected function buildAnalysisPrompt($text, $keyword)
    {
        return "Analyze the following article text and extract semantic triples for factuality analysis. The target topic is: {$keyword}
    
    ARTICLE TEXT:
    {$text}
    
    Please return your analysis as JSON in this exact format:
    {
      \"total_triples\": {
        \"count\": <total_count>,
        \"triples\": [\"triple1\", \"triple2\", \"triple3\", ...up to 20]
      },
      \"eav_triples\": {
        \"count\": <count>,
        \"triples\": [\"Entity-Attribute-Value relationships\", ...up to 10]
      },
      \"spo_triples\": {
        \"count\": <count>,
        \"triples\": [\"Subject-Predicate-Object relationships\", ...up to 15]
      },
      \"numerical_triples\": {
        \"count\": <count>,
        \"triples\": [\"Quantitative data and statistics\", ...up to 8]
      },
      \"semantic_triples\": {
        \"count\": <count>,
        \"triples\": [\"Content directly related to {$keyword}\", ...up to 12]
      }
    }
    
    EXTRACTION RULES:
    
    1. TOTAL TRIPLES — Extract all meaningful semantic relationships (subject–predicate–object). Prefer concrete, verifiable statements.
    2. EAV TRIPLES — Entity–Attribute–Value (e.g., \"Duration: 10–20 minutes\", \"Compression level: high\").
    3. SPO TRIPLES — Clear S–P–O (e.g., \"X library supports Y protocol\", \"Meditation reduces anxiety levels\").
    4. NUMERICAL TRIPLES — Include quantities, percentages, durations, ranges, counts, units (e.g., \"Accuracy: 92%\", \"Cycle time: 8 weeks\").
    5. SEMANTIC TRIPLES — Relationships directly relevant to \"{$keyword}\" that convey domain-specific insight.
    
    CONSTRAINTS:
    - Use natural-language statements for triples.
    - Ensure uniqueness within each array; keep counts in sync with array lengths.
    - Limit entries per category to the specified maxima.
    - Return only the JSON, no additional text.";
    }
    
    

    protected function formatResponse($factualityAnalysis)
    {
        // Get the main analysis score if detailed data is empty
        $mainAnalysisScore = null;
        if ($factualityAnalysis->contentQualityAnalysis) {
            $mainAnalysisScore = $factualityAnalysis->contentQualityAnalysis->factuality;
        }
        
        // Calculate score from detailed data
        $detailedScore = $this->calculateFactualityScore($factualityAnalysis);
        
        // Use main analysis score if detailed score is null but main score exists
        $finalScore = $detailedScore ?? $mainAnalysisScore;
        
        return [
            'total_triples' => [
                'count' => $factualityAnalysis->total_triples_count,
                'triples' => $factualityAnalysis->total_triples ?? []
            ],
            'eav_triples' => [
                'count' => $factualityAnalysis->eav_triples_count,
                'triples' => $factualityAnalysis->eav_triples ?? []
            ],
            'spo_triples' => [
                'count' => $factualityAnalysis->spo_triples_count,
                'triples' => $factualityAnalysis->spo_triples ?? []
            ],
            'numerical_triples' => [
                'count' => $factualityAnalysis->numerical_triples_count,
                'triples' => $factualityAnalysis->numerical_triples ?? []
            ],
            'semantic_triples' => [
                'count' => $factualityAnalysis->semantic_triples_count,
                'triples' => $factualityAnalysis->semantic_triples ?? []
            ],
            'score' => $finalScore
        ];
    }

    protected function calculateFactualityScore($analysis)
    {
        // Only calculate score if we have real data from AI analysis
        if ($analysis->total_triples_count === 0 && 
            $analysis->numerical_triples_count === 0 && 
            $analysis->semantic_triples_count === 0) {
            return null; // No fallback data
        }
        
        // Scoring logic based on triples quality and relevance
        $score = 0; // Start from 0, not 50
        
        // Reward total triples count (indicates comprehensive analysis)
        $score += min($analysis->total_triples_count * 0.5, 30);
        
        // Reward numerical data (indicates factual content)
        $score += min($analysis->numerical_triples_count * 3, 25);
        
        // Reward semantic relevance
        $score += min($analysis->semantic_triples_count * 2, 25);
        
        // Reward EAV and SPO triples
        $score += min($analysis->eav_triples_count * 1.5, 10);
        $score += min($analysis->spo_triples_count * 1.5, 10);
        
        return max(0, min(100, round($score)));
    }
    
}
