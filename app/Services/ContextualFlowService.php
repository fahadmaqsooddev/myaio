<?php

namespace App\Services;

use App\Models\ContextualFlowAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DOMDocument;
use DOMXPath;

class ContextualFlowService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    /**
     * Main entry: cache → fetch/parse → analyze → persist → return DTO.
     */
    public function getContextualFlowAnalysis(int $userId, int $contentQualityAnalysisId, string $url, ?string $keyword = null): array
    {
        // 1) cache-first
        $existing = ContextualFlowAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached contextual flow analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId,
            ]);

            return $this->formatResponse($existing);
        }

        Log::info('Performing new contextual flow analysis', [
            'user_id' => $userId,
            'url'     => $url,
            'keyword' => $keyword,
        ]);

        // 2) fetch + parse (resilient)
        $contentStructure = $this->fetchArticleStructure($url);

        // Build resilient fallbacks instead of throwing
        if (!$contentStructure || empty($contentStructure['structure'])) {
            Log::warning('Contextual flow: empty structure, building minimal fallback', ['url' => $url]);

            $contentStructure = $this->buildAutoStructureFromPlainText(
                $contentStructure['plain_text'] ?? null,
                $url
            );

            if (empty($contentStructure['structure'])) {
                // Persist a minimal neutral result so UI can render
                $fallback = $this->createFallbackResponse([
                    'structure' => [
                        ['heading' => 'Introduction (auto)', 'level' => 2, 'content' => '', 'position' => 1],
                        ['heading' => 'Body (auto)',         'level' => 2, 'content' => '', 'position' => 2],
                    ],
                    'total_sections' => 2,
                ]);

                $saved = ContextualFlowAnalysis::create([
                    'user_id'                     => $userId,
                    'content_quality_analysis_id' => $contentQualityAnalysisId,
                    'url'                         => $url,
                    'keyword'                     => $keyword,
                    'flow_score'                  => $fallback['flow_score'],
                    'flow_data'                   => $fallback['flow_data'],
                    'chart_data'                  => $fallback['chart_data'],
                    'raw_analysis_result'         => $fallback,
                ]);

                return $this->formatResponse($saved);
            }
        }

        // 3) analyze with OpenAI (with fallback)
        $analysisResult = $this->analyzeWithOpenAI($contentStructure, (string) $keyword);

        // 4) normalize & validate
        $analysisResult = $this->validateAndNormalizeResult($analysisResult, $contentStructure['total_sections']);

        // 5) persist
        $saved = ContextualFlowAnalysis::create([
            'user_id'                     => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url'                         => $url,
            'keyword'                     => $keyword,
            'flow_score'                  => $analysisResult['flow_score'],
            'flow_data'                   => $analysisResult['flow_data'],
            'chart_data'                  => $analysisResult['chart_data'],
            'raw_analysis_result'         => $analysisResult,
        ]);

        return $this->formatResponse($saved);
    }

    /**
     * Try rendered fetch (DataForSEO) → fallback to raw HTTP → parse → structure.
     * Attaches 'plain_text' for upstream fallbacks.
     */
    protected function fetchArticleStructure(string $url): ?array
    {
        $html = null;
        $source = 'raw';

        // 1) DataForSEO rendered HTML (if implemented)
        try {
            $dfLogin = config('services.dataforseo.login', env('DATAFORSEO_LOGIN'));
            $dfPass  = config('services.dataforseo.password', env('DATAFORSEO_PASSWORD'));
            if ($dfLogin && $dfPass) {
                $rendered = $this->fetchRenderedWithDataForSEO($url, $dfLogin, $dfPass);
                if ($rendered && mb_strlen($rendered) > 1000) {
                    $html = $rendered;
                    $source = 'rendered(dataforseo)';
                }
            }
        } catch (\Throwable $e) {
            Log::warning('DataForSEO render fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
        }

        // 2) Raw GET fallback
        if (!$html) {
            try {
                $resp = Http::withHeaders([
                        'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                        'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.9',
                    ])
                    ->timeout(45)
                    ->retry(2, 800, throw: false)
                    ->get($url);

                if ($resp->successful()) {
                    $html = $resp->body();
                    $source = 'raw';
                }
            } catch (\Throwable $e) {
                Log::error('Raw fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
            }
        }

        if (!$html) {
            return null;
        }

        // 3) Readability (strip boilerplate) — graceful fallback if library missing
        $cleanContainerHtml = $this->extractMainContentHtml($html);
        $usedHtml = $cleanContainerHtml ?: $html;

        // 4) Build a plain-text snapshot for worst-case fallback
        $plainText = $this->extractPlainText($usedHtml);

        // 5) Build structure from headings (with fallback when missing)
        $structure = $this->parseContentStructure($usedHtml);
        if (!$structure || ($structure['total_sections'] ?? 0) === 0) {
            $structure = $this->buildAutoStructureFromPlainText($plainText, $url);
        }

        Log::info('ContextualFlowService fetch summary', [
            'url'      => $url,
            'origin'   => $source,
            'sections' => $structure['total_sections'] ?? 0,
            'html_len' => mb_strlen($html),
            'cleaned'  => (bool) $cleanContainerHtml,
        ]);

        $structure['plain_text'] = $plainText;

        return $structure;
    }

    /**
     * DataForSEO rendered HTML (placeholder: log + return null).
     * Replace with your task→poll→result flow to get true rendered HTML.
     */
    protected function fetchRenderedWithDataForSEO(string $url, string $login, string $password): ?string
    {
        Log::info('DataForSEO renderer not implemented yet; returning null', ['url' => $url]);
        return null;
    }

    /**
     * Try to get the main article content using Readability.
     */
    protected function extractMainContentHtml(string $html): ?string
    {
        try {
            if (!class_exists(\andreskrey\Readability\Readability::class)) {
                Log::notice('Readability not installed; skipping content extraction');
                return null;
            }
            $dom = new DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $readability = new \andreskrey\Readability\Readability(new \andreskrey\Readability\Configuration([
                'fixRelativeURLs' => false,
            ]));
            $readability->parse($dom);
            $content = $readability->getContent(); // HTML
            return $content ?: null;
        } catch (\Throwable $e) {
            Log::warning('Readability failed', ['error' => $e->getMessage()]);
        }
        return null;
    }

    /**
     * Very tolerant plain-text extractor (removes scripts/styles and collapses whitespace).
     */
    protected function extractPlainText(string $html): string
    {
        // Remove scripts/styles
        $stripped = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $html);
        // Remove tags
        $text = trim(strip_tags($stripped ?? ''));
        // Collapse whitespace
        $text = preg_replace('/\s+/u', ' ', $text ?? '') ?: '';
        return trim((string) $text);
    }

    /**
     * Build structured sections from headings; fallback to chunked paragraphs or text nodes.
     */
    protected function parseContentStructure(string $html): ?array
    {
        \libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new DOMXPath($dom);

        // Prefer the biggest content container if present
        $main = $xpath->query('//main | //article | //*[@role="main"] | //*[@id="content"]')->item(0);
        if (!$main) {
            $main = $xpath->query('//body')->item(0);
        }
        if (!$main) {
            \libxml_clear_errors();
            return null;
        }

        $headings = $xpath->query('.//h1 | .//h2 | .//h3 | .//h4 | .//h5 | .//h6', $main);
        $structure = [];

        if ($headings->length > 0) {
            foreach ($headings as $idx => $h) {
                $headingText = trim(preg_replace('/\s+/u', ' ', $h->textContent ?? ''));
                if ($headingText === '') continue;

                $content = $this->getContentAfterHeading($h, $xpath);
                $structure[] = [
                    'heading'  => $headingText,
                    'level'    => (int) substr($h->nodeName, 1),
                    'content'  => $content,
                    'position' => $idx + 1,
                ];
            }
        } else {
            // Paragraph fallback
            $paras = $xpath->query('.//p', $main);
            if ($paras->length === 0) {
                // Sweep generic text nodes to build chunks
                $texts = $xpath->query('.//text()[normalize-space()]', $main);
                $buf = '';
                $chunks = [];
                foreach ($texts as $t) {
                    $buf .= ' ' . trim(preg_replace('/\s+/u', ' ', $t->textContent ?? ''));
                    if (mb_strlen($buf) > 1000) {
                        $chunks[] = trim($buf);
                        $buf = '';
                    }
                }
                if ($buf !== '') $chunks[] = trim($buf);

                foreach (array_slice($chunks, 0, 8) as $i => $c) {
                    $structure[] = [
                        'heading'  => 'Section ' . ($i + 1) . ' (auto)',
                        'level'    => 2,
                        'content'  => $c,
                        'position' => $i + 1,
                    ];
                }
            } else {
                $chunk = '';
                $count = 0;
                $chunks = [];
                foreach ($paras as $p) {
                    $t = trim(preg_replace('/\s+/u', ' ', $p->textContent ?? ''));
                    if ($t === '') continue;

                    $chunk .= ' ' . $t;
                    $count++;

                    if ($count >= 4 || mb_strlen($chunk) > 1200) {
                        $chunks[] = trim($chunk);
                        $chunk = '';
                        $count = 0;
                    }
                }
                if ($chunk !== '') $chunks[] = trim($chunk);

                foreach ($chunks as $i => $c) {
                    $structure[] = [
                        'heading'  => 'Section ' . ($i + 1) . ' (auto)',
                        'level'    => 2,
                        'content'  => $c,
                        'position' => $i + 1,
                    ];
                }
            }
        }

        \libxml_clear_errors();

        return [
            'structure'      => $structure,
            'total_sections' => count($structure),
        ];
    }

    /**
     * Robust traversal: collect following siblings until next heading of same/higher level.
     */
    protected function getContentAfterHeading(\DOMNode $heading, DOMXPath $xpath): string
    {
        $level = (int) substr($heading->nodeName, 1);
        $content = '';

        for ($node = $heading->nextSibling; $node; $node = $node->nextSibling) {
            if ($node->nodeType === XML_ELEMENT_NODE) {
                $name = strtolower($node->nodeName);
                if (preg_match('/^h[1-6]$/', $name)) {
                    $nextLevel = (int) substr($name, 1);
                    if ($nextLevel <= $level) break;
                }
                if (in_array($name, ['p','ul','ol','li','blockquote','figure','figcaption','table','thead','tbody','tr','td','section','div'])) {
                    $text = trim(preg_replace('/\s+/u', ' ', $node->textContent ?? ''));
                    if ($text !== '') $content .= ' ' . $text;
                }
            } elseif ($node->nodeType === XML_TEXT_NODE) {
                $t = trim(preg_replace('/\s+/u', ' ', $node->textContent ?? ''));
                if ($t !== '') $content .= ' ' . $t;
            }

            if (mb_strlen($content) > 3000) break;
        }

        return trim($content);
    }

    /**
     * When DOM parsing finds no headings/paragraphs, build sections from plain text.
     */
    protected function buildAutoStructureFromPlainText(?string $plainText, string $url): array
    {
        $plainText = trim((string) $plainText);
        if ($plainText === '') {
            // Last-ditch: synthesize two sections
            return [
                'structure'      => [
                    ['heading' => 'Section 1 (auto)', 'level' => 2, 'content' => '', 'position' => 1],
                    ['heading' => 'Section 2 (auto)', 'level' => 2, 'content' => '', 'position' => 2],
                ],
                'total_sections' => 2,
            ];
        }

        // Split by double newlines into paragraph-ish chunks
        $chunks = preg_split("/\n{2,}/u", $plainText) ?: [];
        $chunks = array_values(array_filter(array_map('trim', $chunks), fn($c) => $c !== ''));

        // Create up to 8 sections
        $structure = [];
        foreach (array_slice($chunks, 0, 8) as $i => $c) {
            $structure[] = [
                'heading'  => 'Section ' . ($i + 1) . ' (auto)',
                'level'    => 2,
                'content'  => mb_substr($c, 0, 1200),
                'position' => $i + 1,
            ];
        }

        if (empty($structure)) {
            $structure[] = ['heading' => 'Section 1 (auto)', 'level' => 2, 'content' => mb_substr($plainText, 0, 1200), 'position' => 1];
        }

        return [
            'structure'      => $structure,
            'total_sections' => count($structure),
        ];
    }

    /**
     * Call OpenAI with response_format=json_object and decode safely.
     */
    protected function analyzeWithOpenAI(array $contentStructure, string $keyword): array
    {
        $prompt = $this->buildAnalysisPrompt($contentStructure, $keyword);

        try {
            if (method_exists($this->openaiService, 'callOpenAi')) {
                $response = $this->openaiService->callOpenAi([
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an expert content flow analyst. Return ONLY valid JSON matching the schema. No markdown, no explanations.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.1,
                    'max_tokens'  => 2000,
                ]);
            } else {
                $response = $this->makeDirectOpenAICall($prompt);
            }

            // Extract textual content
            $content = $this->coerceResponseToString($response) ?? '';

            // Try to extract JSON from content
            $decoded = $this->safeJsonDecode($content);
            if ($decoded && is_array($decoded)) {
                return $decoded;
            }

            Log::warning('OpenAI contextual flow: creating fallback response due to parse failure', [
                'content_preview' => mb_substr($content, 0, 200)
            ]);

            return $this->createFallbackResponse($contentStructure);

        } catch (\Throwable $e) {
            Log::error('OpenAI contextual flow analysis failed', [
                'error' => $e->getMessage(),
                'keyword' => $keyword
            ]);

            return $this->createFallbackResponse($contentStructure);
        }
    }

    /**
     * Improved JSON extraction with multiple strategies
     */
    private function safeJsonDecode(string $content): ?array
    {
        $content = trim($content);

        // Remove markdown code blocks if present
        $content = preg_replace('/```(?:json)?\s*(.*?)\s*```/s', '$1', $content);
        $content = trim($content);

        // Try direct decode first
        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Try to find JSON object within the content
        if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $content, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        // Try to extract from the first { to the last }
        $firstBrace = strpos($content, '{');
        $lastBrace = strrpos($content, '}');

        if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace) {
            $jsonStr = substr($content, $firstBrace, $lastBrace - $firstBrace + 1);
            $decoded = json_decode($jsonStr, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Create a fallback response when OpenAI analysis fails.
     */
    protected function createFallbackResponse(array $contentStructure): array
    {
        $sections = $contentStructure['structure'] ?? [];
        // If still empty, synthesize two sections to avoid zero transitions
        if (count($sections) < 2) {
            $sections = [
                ['heading' => 'Section 1 (auto)', 'level' => 2, 'content' => '', 'position' => 1],
                ['heading' => 'Section 2 (auto)', 'level' => 2, 'content' => '', 'position' => 2],
            ];
        }

        $flowData = [];
        $labels = [];
        $scores = [];

        for ($i = 0; $i < count($sections) - 1; $i++) {
            $score = 50; // Neutral score

            $flowData[] = [
                'index' => $i + 1,
                'fromHeading' => $sections[$i]['heading'] ?? "Section " . ($i + 1),
                'toHeading'   => $sections[$i + 1]['heading'] ?? "Section " . ($i + 2),
                'score' => $score,
                'transition_quality' => 'adequate',
                'logical_connection' => 5,
                'reason' => 'Analysis unavailable - using default scoring',
                'suggested_bridge_sentence' => ''
            ];

            $labels[] = (string)($i + 1);
            $scores[] = $score;
        }

        return [
            'flow_score' => 50,
            'flow_data'  => $flowData,
            'chart_data' => [
                'labels' => $labels,
                'scores' => $scores
            ]
        ];
    }

    /**
     * Build a focused prompt for better JSON response.
     */
    protected function buildAnalysisPrompt(array $contentStructure, string $keyword): string
    {
        $sections = $contentStructure['structure'] ?? [];
        $sectionsText = '';
    
        // Limit to first 10 sections to avoid token limits
        $limitedSections = array_slice($sections, 0, 10);
    
        foreach ($limitedSections as $i => $section) {
            $sectionsText .= sprintf(
                "Section %d: %s\nContent: %s\n\n",
                $i + 1,
                $section['heading'],
                mb_substr($section['content'] ?? '', 0, 300) . '...'
            );
        }
    
        return "Analyze content flow for topic: {$keyword}
    
    SECTIONS:
    {$sectionsText}
    
    Return JSON with this exact structure:
    {
      \"flow_score\": <0-100>,
      \"flow_data\": [
        {
          \"index\": <integer>,           // transition index (1 = between section 1 and 2)
          \"fromHeading\": \"Section 1 title\",
          \"toHeading\": \"Section 2 title\",
          \"score\": <0-100>,
          \"transition_quality\": \"smooth|adequate|choppy|abrupt\",
          \"logical_connection\": <1-10>,
          \"reason\": \"brief justification\",
          \"suggested_bridge_sentence\": \"optional concrete bridge\"
        }
      ],
      \"chart_data\": {
        \"labels\": [\"1\",\"2\",\"3\"],
        \"scores\": [75,60,85]
      }
    }
    
    Rules:
    - Score each consecutive transition 0–100 on logical flow and coherence.
    - Set transition_quality and logical_connection consistently with the score.
    - Include ALL consecutive pairs in the provided order.
    - Keep arrays deduplicated; ensure counts align.
    - Return only valid JSON";
    }
    

    /**
     * Direct OpenAI call (when no wrapper service is available).
     */
    protected function makeDirectOpenAICall(string $prompt): array
    {
        $apiKey = config('services.openai.api_key') ?? env('OPENAI_API_KEY');
        if (!$apiKey) {
            throw new \RuntimeException('OpenAI API key not configured');
        }

        $resp = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])
            ->timeout(90)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert content flow analyst. Output pure JSON only.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.1,
                'max_tokens'  => 1200,
            ]);

        if (!$resp->successful()) {
            throw new \RuntimeException('OpenAI call failed: ' . $resp->body());
        }

        return $resp->json();
    }

    /**
     * Ensure lengths are sane, chart_data aligns with flow_data, clamp scores.
     */
    protected function validateAndNormalizeResult(array $result, int $totalSections): array
    {
        $result['flow_score'] = isset($result['flow_score']) ? (int) $result['flow_score'] : 0;
        $result['flow_score'] = max(0, min(100, $result['flow_score']));

        $expectedTransitions = max(0, $totalSections - 1);
        $flowData = is_array($result['flow_data'] ?? null) ? $result['flow_data'] : [];
        $norm = [];
        $i = 1;

        foreach ($flowData as $row) {
            $from = trim((string)($row['fromHeading'] ?? ''));
            $to   = trim((string)($row['toHeading'] ?? ''));

            if ($from === '' || $to === '') continue;

            $score   = max(0, min(100, (int)($row['score'] ?? 0)));
            $logic   = max(1, min(10, (int)($row['logical_connection'] ?? 5)));
            $quality = (string)($row['transition_quality'] ?? 'adequate');
            if (!in_array($quality, ['smooth','adequate','choppy','abrupt'], true)) {
                $quality = 'adequate';
            }

            $norm[] = [
                'index' => $i++,
                'fromHeading' => $from,
                'toHeading'   => $to,
                'score' => $score,
                'transition_quality' => $quality,
                'logical_connection' => $logic,
                'reason' => (string)($row['reason'] ?? ''),
                'suggested_bridge_sentence' => (string)($row['suggested_bridge_sentence'] ?? ''),
            ];

            if (count($norm) >= $expectedTransitions) break;
        }

        // If model returned fewer transitions than expected, pad neutrals
        while (count($norm) < $expectedTransitions) {
            $idx = count($norm) + 1;
            $norm[] = [
                'index' => $idx,
                'fromHeading' => "Section {$idx}",
                'toHeading'   => "Section " . ($idx + 1),
                'score' => 50,
                'transition_quality' => 'adequate',
                'logical_connection' => 5,
                'reason' => 'Auto padded',
                'suggested_bridge_sentence' => '',
            ];
        }

        // Build chart data deterministically
        $labels = [];
        $scores = [];
        foreach ($norm as $k => $r) {
            $labels[] = (string)($k + 1);
            $scores[] = (int)$r['score'];
        }

        $result['flow_data']  = $norm;
        $result['chart_data'] = ['labels' => $labels, 'scores' => $scores];

        return $result;
    }

    /**
     * Output DTO for your controller.
     */
    protected function formatResponse(ContextualFlowAnalysis $model): array
    {
        return [
            'flow_score' => (int) $model->flow_score,
            'flow_data'  => $model->flow_data ?? [],
            'chart_data' => $model->chart_data ?? ['labels' => [], 'scores' => []],
        ];
    }

    /**
     * Coerce any possible response shape (array/object/Response/string) to a string
     * containing the model's textual output.
     */
    private function coerceResponseToString($response): ?string
    {
        // Laravel HTTP response instance
        if ($response instanceof \Illuminate\Http\Client\Response) {
            $json = $response->json();
            if (isset($json['choices'][0]['message']['content'])) {
                return (string) $json['choices'][0]['message']['content'];
            }
            if (isset($json['choices'][0]['text'])) {
                return (string) $json['choices'][0]['text'];
            }
            return json_encode($json);
        }

        // Array from OpenAI or wrapper
        if (is_array($response)) {
            if (isset($response['choices'][0]['message']['content'])) {
                return (string) $response['choices'][0]['message']['content'];
            }
            if (isset($response['choices'][0]['text'])) {
                return (string) $response['choices'][0]['text'];
            }
            if (isset($response['output_text'])) {
                return (string) $response['output_text'];
            }
            if (isset($response['flow_score'], $response['flow_data'])) {
                return json_encode($response);
            }
            return json_encode($response);
        }

        if (is_string($response)) {
            return $response;
        }

        return is_scalar($response) ? (string) $response : json_encode($response);
    }
}
