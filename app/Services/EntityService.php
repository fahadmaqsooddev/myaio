<?php

namespace App\Services;

use App\Models\EntityAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EntityService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    /**
     * Main entrypoint.
     */
    public function getEntityAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // 1) Return cached, if exists
        $existing = EntityAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached entity analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            
            // Update main analysis table with the score if not already set
            $this->updateMainAnalysisScore($contentQualityAnalysisId, $existing->entity_score);
            
            return $this->formatResponse($existing);
        }

        Log::info('Performing new entity analysis', compact('userId', 'url', 'keyword'));

        // 2) Try fetching article text (best effort; not fatal)
        $articleText = $this->fetchArticleText($url);

        // 3) Analyze with OpenAI
        $analysisResult = null;

        try {
            if ($articleText && mb_strlen($articleText, 'UTF-8') > 50) {
                $analysisResult = $this->analyzeWithOpenAI($articleText, $keyword, $url);
            } else {
                Log::warning('Article text missing/too short; using fallback entity expansion', ['url' => $url]);
                $analysisResult = $this->fallbackEntityExpansion($keyword, $url);
            }
        } catch (\Throwable $e) {
            Log::error('Primary entity analysis failed; attempting fallback', ['err' => $e->getMessage()]);
            $analysisResult = $this->fallbackEntityExpansion($keyword, $url);
        }

        // 4) Normalize / recompute frequency & counts (trust our numbers, not model’s)
        $entities = $analysisResult['entities'] ?? [];
        $entities = array_values(array_filter($entities, fn($e) => !empty($e['name'])));

        if ($articleText) {
            $entities = $this->recomputeFrequencies($articleText, $entities);
        } else {
            // No text => keep frequencies as provided (or zero)
            foreach ($entities as &$e) {
                if (!isset($e['frequency']) || !is_int($e['frequency'])) {
                    $e['frequency'] = 0;
                }
            }
            unset($e);
        }

        $entitiesCount = count($entities);
        $entityScore   = $analysisResult['entity_score'] ?? $this->computeEntityScore($entities, $keyword);

        $analysisResult['entities']       = $entities;
        $analysisResult['entities_count'] = $entitiesCount;
        $analysisResult['entity_score']   = $entityScore;

        // 5) Persist
        $entityAnalysis = EntityAnalysis::create([
            'user_id'                      => $userId,
            'content_quality_analysis_id'  => $contentQualityAnalysisId,
            'url'                          => $url,
            'keyword'                      => $keyword,
            'entities_count'               => $entitiesCount,
            'entities_data'                => $entities,
            'entity_score'                 => $entityScore,
            'raw_analysis_result'          => $analysisResult
        ]);

        // Update main analysis table with the calculated score
        $this->updateMainAnalysisScore($contentQualityAnalysisId, $entityScore);

        return $this->formatResponse($entityAnalysis);
    }

    /**
     * Fetch & clean readable text from a URL (best effort).
     */
    protected function fetchArticleText(string $url): ?string
    {
        try {
            $response = Http::withHeaders([
                'User-Agent'        => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                'Accept'            => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language'   => 'en-US,en;q=0.9',
                'Referer'           => $url,
            ])
            ->withOptions([
                'allow_redirects' => true,
            ])
            ->timeout(45)
            ->retry(2, 700)
            ->get($url);

            if (!$response->successful()) {
                Log::warning('Fetch failed for article', ['url' => $url, 'status' => $response->status()]);
                return null;
            }

            $html = (string) $response->body();

            // Remove scripts/styles/etc (keep <noscript> – some sites put real content there)
            $html = preg_replace('#<(script|style|svg|canvas|iframe|template)[\s\S]*?</\1>#i', ' ', $html);

            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $xp  = new \DOMXPath($dom);

            // Remove obvious boilerplate
            $rmQueries = [
                '//header', '//footer', '//nav', '//aside', '//form',
                '//*[@role="navigation"]', '//*[@aria-hidden="true"]',
                '//*[contains(@class,"cookie") or contains(@id,"cookie")]',
                '//*[contains(@class,"consent") or contains(@id,"consent")]',
                '//*[contains(@class,"newsletter") or contains(@id,"newsletter")]',
            ];
            foreach ($rmQueries as $q) {
                foreach ($xp->query($q) as $node) {
                    $node->parentNode?->removeChild($node);
                }
            }

            // Try common article containers; fall back to <body>
            $main = $xp->query(
                implode(' | ', [
                    '//main',
                    '//article',
                    '//*[(contains(@class,"article") or contains(@class,"content") or contains(@class,"entry-content") or contains(@class,"post-content") or contains(@class,"rich-text"))]',
                    '//*[@id="content" or @role="main"]',
                ])
            )->item(0) ?: $xp->query('//body')->item(0);

            $text = '';
            if ($main) {
                $text = $main->textContent ?? '';
            }

            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);

            // Limit length to keep tokens in check
            $text = mb_substr($text, 0, 15000, 'UTF-8');

            libxml_clear_errors();
            return $text ?: null;

        } catch (\Throwable $e) {
            Log::error('Error fetching article text', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Build a strict prompt that enforces JSON & minimum entity count.
     */
    protected function buildAnalysisPrompt(string $text, string $keyword, string $url): string
    {
        $trimmed = mb_substr($text, 0, 12000, 'UTF-8');
    
        return <<<PROMPT
    You are an expert entity extractor for SEO. Analyze the ARTICLE TEXT for entities relevant to the topic: "{$keyword}" (URL: {$url}).
    
    Rules:
    - ALWAYS return JSON only (no markdown fences, no commentary).
    - Return AT LEAST 25 entities when article text length >= 800 characters; otherwise at least 15 entities.
    - Allowed types: PERSON, ORGANIZATION, LOCATION, MEDICAL, CONCEPT, TECHNIQUE, CONDITION, BENEFIT, PRACTICE, BODY_PART, HORMONE, NEUROSTRUCTURE.
    - "relevance": 1–10 score for how strongly the entity relates to "{$keyword}".
    - "frequency": rough count (client will recompute exactly).
    - Deduplicate by canonical name (case-insensitive).
    
    Return JSON exactly in this shape (no trailing commas):
    {
      "entities_count": <number>,
      "entities": [
        {"name":"...", "type":"...", "relevance": <1-10>, "frequency": <integer>}
      ],
      "entity_score": <0-100>
    }
    
    ARTICLE TEXT:
    {$trimmed}
    PROMPT;
    }
    

    /**
     * Primary OpenAI call with strict JSON response.
     */
    protected function analyzeWithOpenAI(string $text, string $keyword, string $url): array
    {
        $prompt = $this->buildAnalysisPrompt($text, $keyword, $url);

        // Call via injected service if available; otherwise direct HTTP call.
        if (method_exists($this->openaiService, 'callOpenAi')) {
            $response = $this->openaiService->callOpenAi([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert entity extraction specialist for SEO. Output strict JSON only.'],
                    ['role' => 'user',   'content' => $prompt]
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.1,
                'max_tokens' => 2000,
            ]);
        } elseif (method_exists($this->openaiService, 'generateText')) {
            // Fallback generic method (cannot enforce JSON format here)
            $response = $this->openaiService->generateText($prompt);
        } else {
            $response = $this->makeDirectOpenAICall($prompt);
        }

        // Normalize content string
        $content = is_array($response)
            ? ($response['choices'][0]['message']['content'] ?? '')
            : (string) $response;

        // Parse JSON safely
        $json = $this->safeJsonDecode($content);
        if (!$json) {
            // Try to pull the first JSON-looking segment
            if (preg_match('/\{.*\}/s', $content, $m)) {
                $json = json_decode($m[0], true);
            }
        }

        if (!is_array($json)) {
            throw new \Exception('OpenAI did not return valid JSON.');
        }

        // Ensure structure
        $json['entities']       = array_values($json['entities'] ?? []);
        $json['entities_count'] = count($json['entities']);
        $json['entity_score']   = $json['entity_score'] ?? 60;

        return $json;
    }

    /**
     * Fallback: generate entities from keyword + URL only (no article text).
     */
    protected function fallbackEntityExpansion(string $keyword, string $url): array
    {
        $prompt = <<<PROMPT
Generate at least 20 topic-specific entities related to "{$keyword}" using the context of URL "{$url}".
Return JSON only with this exact shape:

{
  "entities_count": <number>,
  "entities": [
    {"name":"...", "type":"CONCEPT|TECHNIQUE|BENEFIT|CONDITION|MEDICAL|NEUROSTRUCTURE|HORMONE|PRACTICE|ORGANIZATION|PERSON", "relevance": <1-10>, "frequency": 0}
  ],
  "entity_score": 60
}
PROMPT;

        $response = $this->makeDirectOpenAICall($prompt);
        $content  = is_array($response)
            ? ($response['choices'][0]['message']['content'] ?? '')
            : (string) $response;

        $json = $this->safeJsonDecode($content);
        if (!is_array($json)) {
            $json = ['entities' => [], 'entities_count' => 0, 'entity_score' => 60];
        }

        $json['entities']       = array_values($json['entities'] ?? []);
        $json['entities_count'] = count($json['entities']);

        return $json;
    }

    /**
     * Direct OpenAI HTTP call (JSON-enforced).
     */
    protected function makeDirectOpenAICall(string $prompt)
    {
        $apiKey = config('services.openai.api_key');
        if (!$apiKey) {
            throw new \Exception('OpenAI API key not configured');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are an expert entity extraction specialist for SEO. Output strict JSON only.'],
                ['role' => 'user',   'content' => $prompt]
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.1,
            'max_tokens'  => 2000,
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API call failed: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Recompute frequencies using the raw article text (case-insensitive, word boundary).
     */
    protected function recomputeFrequencies(string $text, array $entities): array
    {
        $lower = mb_strtolower($text, 'UTF-8');

        foreach ($entities as &$e) {
            $needle = mb_strtolower($e['name'] ?? '', 'UTF-8');
            if ($needle === '') { $e['frequency'] = 0; continue; }

            // Count with rough word boundaries
            $pattern = '/\b' . preg_quote($needle, '/') . '\b/u';
            $count   = preg_match_all($pattern, $lower);
            $e['frequency'] = $count ?: 0;
        }
        unset($e);

        return $entities;
    }

    /**
     * Compute an entity score if the model didn't supply one (simple heuristic).
     */
    protected function computeEntityScore(array $entities, string $keyword): int
    {
        $score = 50;
        foreach ($entities as $e) {
            $rel = (int)($e['relevance'] ?? 5);
            if ($rel >= 8) { $score += 2; }
            elseif ($rel >= 5) { $score += 1; }
        }
        return max(0, min(100, $score));
    }

    /**
     * Safe JSON decode from a string that should be JSON (or contains JSON).
     */
    protected function safeJsonDecode(?string $content): ?array
    {
        if (!is_string($content) || $content === '') return null;

        $trim = trim($content);

        // If it already looks like pure JSON
        if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
            $decoded = json_decode($trim, true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }

        // Try to extract first JSON object
        if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $trim, $m)) {
            $decoded = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }

        return null;
    }

    /**
     * Normalize the response for the API layer/UI.
     */
    protected function formatResponse($entityAnalysis): array
    {
        $entities = $entityAnalysis->entities_data ?? [];
        return [
            'entities_count' => count($entities),
            'entities'       => $entities,
            'entity_score'   => (int) $entityAnalysis->entity_score,
        ];
    }

    /**
     * Update the main ContentQualityAnalysis table with the entity score
     */
    protected function updateMainAnalysisScore($contentQualityAnalysisId, $score)
    {
        try {
            $mainAnalysis = \App\Models\ContentQualityAnalysis::find($contentQualityAnalysisId);
            if ($mainAnalysis && $score !== null) {
                // Update if current score is null or different from calculated score
                if ($mainAnalysis->entity_score === null || $mainAnalysis->entity_score != $score) {
                    $mainAnalysis->update(['entity_score' => $score]);
                    Log::info('Updated main analysis with entity score', [
                        'analysis_id' => $contentQualityAnalysisId,
                        'old_score' => $mainAnalysis->entity_score,
                        'new_score' => $score
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to update main analysis with entity score', [
                'analysis_id' => $contentQualityAnalysisId,
                'error' => $e->getMessage()
            ]);
        }
    }
}
