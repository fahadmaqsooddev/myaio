<?php

namespace App\Services;

use App\Models\InformationGainAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InformationGainService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getInformationGainAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = InformationGainAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached information gain analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new information gain analysis', [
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
        $informationGainAnalysis = InformationGainAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'your_triples_count' => $analysisResult['your_triples']['count'],
            'your_triples' => $analysisResult['your_triples']['triples'],
            'serp_triples_count' => $analysisResult['serp_triples']['count'],
            'serp_triples' => $analysisResult['serp_triples']['triples'],
            'unique_triples_count' => $analysisResult['unique_triples']['count'],
            'unique_triples' => $analysisResult['unique_triples']['triples'],
            'raw_analysis_result' => $analysisResult
        ]);

        return $this->formatResponse($informationGainAnalysis);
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
            
            // Extract text content
            $text = strip_tags($html);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);

            // Limit text length for API efficiency
            return substr($text, 0, 15000);

        } catch (\Exception $e) {
            Log::error('Error fetching article text for information gain analysis', [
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
                            'content' => 'You are an expert content analyst specialized in information gain analysis. Extract knowledge triples and compare with SERP data.'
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
            Log::error('OpenAI information gain analysis failed', [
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
                    'content' => 'You are an expert content analyst specialized in information gain analysis. Extract knowledge triples and compare with SERP data.'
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

    protected function buildAnalysisPrompt(string $text, string $keyword)
    {
        $text = trim($text);
    
        return <<<PROMPT
    Analyze the following article text to extract information gain triples for the target topic: {$keyword}
    
    ARTICLE TEXT:
    {$text}
    
    Please return your analysis as JSON in this exact format:
    {
      "your_triples": {
        "count": <total_count>,
        "triples": ["knowledge statements from your content", ...up to 50]
      },
      "serp_triples": {
        "count": <count>,
        "triples": ["common knowledge found in typical SERP results", ...up to 50]
      },
      "unique_triples": {
        "count": <count>,
        "triples": ["unique insights not commonly found", ...up to 25]
      }
    }
    
    EXTRACTION RULES:
    
    1. YOUR TRIPLES
       - Extract all meaningful knowledge statements, facts, and insights from the provided article text.
       - Include: definitions, how-tos, processes, benefits/outcomes, mechanisms/causal links, constraints/limits, risks/mitigations,
         trade-offs, parameters/ranges with units, timelines/frequencies, roles/responsibilities, dependencies/interoperability,
         data sources/method notes (high level), edge cases, performance/acceptance criteria.
       - Format each as a clear, standalone statement.
    
    2. SERP TRIPLES
       - Identify knowledge that is typically present across competing search results for "{$keyword}".
       - Include: basic definitions, widely-known benefits, standard practices, generic statistics, common FAQs/checklists, conventional
         procedures/templates, widely-cited benchmarks/rules of thumb, typical pros/cons, common pitfalls, canonical terminology/patterns.
       - These should represent broadly available, non-differentiating information.
    
    3. UNIQUE TRIPLES
       - Capture knowledge statements that add novel/differentiating value versus typical SERP content.
       - Examples: specific implementation details; advanced techniques/tips; original findings or case-study insights; counterintuitive
         results; fine-grained parameter tuning tied to concrete conditions; edge-case playbooks; decision rules/heuristics not seen in
         standard guides; context-specific adaptations (industry/region/regulation/scale); tooling/version flags/configs that materially
         change outcomes; reproducible cost/latency/throughput breakdowns; proprietary/internal benchmarks/ablations.
       - Only include items that a reasonable reviewer would NOT expect to find in most top results for "{$keyword}".
    
    GLOBAL CONSTRAINTS:
    - Ensure each category's "count" equals the exact length of its "triples" array.
    - Deduplicate within each category; avoid near-duplicates and trivial rephrasings.
    - Keep statements concise, factual, and self-contained.
    - Return only the JSON, no additional text.
    PROMPT;
    }


    protected function formatResponse($informationGainAnalysis)
    {
        return [
            'your_triples' => [
                'count' => $informationGainAnalysis->your_triples_count,
                'triples' => $informationGainAnalysis->your_triples ?? []
            ],
            'serp_triples' => [
                'count' => $informationGainAnalysis->serp_triples_count,
                'triples' => $informationGainAnalysis->serp_triples ?? []
            ],
            'unique_triples' => [
                'count' => $informationGainAnalysis->unique_triples_count,
                'triples' => $informationGainAnalysis->unique_triples ?? []
            ],
            'score' => $this->calculateInformationGainScore($informationGainAnalysis)
        ];
    }

    protected function calculateInformationGainScore($analysis)
    {
        // Scoring logic based on uniqueness and depth
        $score = 50; // Base score
        
        // Reward total knowledge extraction
        $score += min($analysis->your_triples_count * 0.3, 15);
        
        // Heavily reward unique insights
        $score += min($analysis->unique_triples_count * 2, 25);
        
        // Calculate uniqueness ratio
        $totalTriples = $analysis->your_triples_count ?: 1;
        $uniquenessRatio = $analysis->unique_triples_count / $totalTriples;
        $score += $uniquenessRatio * 10;
        
        return max(0, min(100, round($score)));
    }
}
