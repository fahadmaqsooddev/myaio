<?php

namespace App\Services;

use App\Models\ContentClarityAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentClarityService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getContentClarityAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // 1) Return cached
        $existing = ContentClarityAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached content clarity analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            return $this->formatResponse($existing);
        }

        Log::info('Performing new content clarity analysis', compact('userId', 'url', 'keyword'));

        // 2) Try to fetch text (best effort)
        $articleText = $this->fetchArticleText($url);

        // 3) Analyze (no fallback - only real analysis)
        try {
            if ($articleText && mb_strlen($articleText, 'UTF-8') >= 120) {
                Log::info('Fetched article text for analysis', [
                    'url' => $url,
                    'length' => mb_strlen($articleText, 'UTF-8'),
                ]);
                $analysisResult = $this->analyzeWithOpenAI($articleText, $keyword, $url);
            } else {
                Log::warning('Article text missing/too short; cannot perform analysis', [
                    'url' => $url,
                    'length' => $articleText ? mb_strlen($articleText, 'UTF-8') : 0,
                ]);
                throw new \Exception('Insufficient content for analysis');
            }
        } catch (\Throwable $e) {
            Log::error('Content clarity analysis failed', ['error' => $e->getMessage()]);
            throw $e; // Re-throw to indicate analysis failure
        }

        // 4) Persist
        $clarity = ContentClarityAnalysis::create([
            'user_id'                      => $userId,
            'content_quality_analysis_id'  => $contentQualityAnalysisId,
            'url'                          => $url,
            'keyword'                      => $keyword,
            'unnecessary_words_count'      => (int)($analysisResult['unnecessary_words']['count'] ?? 0),
            'unnecessary_words_matches'    => $analysisResult['unnecessary_words']['matches'] ?? [],
            'pronoun_count'                => (int)($analysisResult['pronoun_review']['total_count'] ?? 0),
            'pronoun_by_person'            => $analysisResult['pronoun_review']['by_person'] ?? ['first'=>0,'second'=>0,'third'=>0],
            'word_salience_count'          => (int)($analysisResult['word_salience']['salience_count'] ?? 0),
            'salient_terms'                => $analysisResult['word_salience']['salient_terms'] ?? [],
            'raw_analysis_result'          => $analysisResult,
        ]);

        return $this->formatResponse($clarity);
    }

    /**
     * Robust readable-text extractor. Always tries hard to return SOME text.
     */
    protected function fetchArticleText($url)
    {
        try {
            $response = Http::withHeaders([
                    'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125 Safari/537.36',
                    'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'en-US,en;q=0.9',
                    'Referer'         => $url,
                ])
                ->withOptions([
                    'allow_redirects' => true,
                    'on_stats' => function (\GuzzleHttp\TransferStats $stats) use ($url) {
                        Log::info('HTTP fetch stats', [
                            'requested_url' => $url,
                            'effective_url' => (string) $stats->getEffectiveUri(),
                            'transfer_time' => $stats->getTransferTime(),
                        ]);
                    },
                ])
                ->timeout(45)
                ->retry(2, 700)
                ->get($url);

            if (!$response->successful()) {
                Log::warning('Fetch failed for article', [
                    'url'    => $url,
                    'status' => $response->status(),
                    'length' => strlen((string) $response->body()),
                ]);
                return null;
            }

            $contentType = $response->header('Content-Type', '');
            $isHtml = stripos($contentType, 'text/html') !== false
                || stripos($contentType, 'application/xhtml+xml') !== false
                || preg_match('~\bhtml\b~i', $contentType);
            if (!$isHtml) {
                Log::warning('Non-HTML Content-Type for URL', [
                    'url'          => $url,
                    'content_type' => $contentType,
                ]);
                return null;
            }

            $html = (string) $response->body();

            // Try Readability first (if installed)
            $readabilityText = null;
            if (class_exists(\andreskrey\Readability\Readability::class)) {
                try {
                    $config = new \andreskrey\Readability\Configuration();
                    $config->setFixRelativeURLs(true)->setOriginalURL($url);
                    $readability = new \andreskrey\Readability\Readability($config);
                    $readability->parse($html);

                    $contentHtml = $readability->getContent() ?? '';
                    $rt = trim(preg_replace('/\s+/', ' ', strip_tags($contentHtml)));
                    if (mb_strlen($rt) >= 500) {
                        return mb_substr($rt, 0, 80000, 'UTF-8');
                    } else {
                        $readabilityText = $rt;
                    }
                } catch (\Throwable $e) {
                    Log::info('Readability parse failed, falling back to DOM', ['error' => $e->getMessage()]);
                }
            }

            // Remove heavy nodes before DOM parse
            $html = preg_replace('#<(script|style|noscript|svg|canvas|iframe|template)[\s\S]*?</\1>#i', ' ', $html);

            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $xpath = new \DOMXPath($dom);

            // Remove boilerplate
            $rmQueries = [
                '//header','//footer','//nav','//aside','//form','//button','//input',
                '//*[@role="navigation"]','//*[@aria-hidden="true"]',
                '//*[contains(@class,"cookie") or contains(@id,"cookie")]',
                '//*[contains(@class,"consent") or contains(@id,"consent")]',
                '//*[contains(@class,"banner") and contains(translate(., "COOKIE", "cookie"), "cookie")]',
            ];
            foreach ($rmQueries as $q) {
                foreach ($xpath->query($q) as $node) {
                    $node->parentNode?->removeChild($node);
                }
            }

            // Prefer main/article/content
            $container = $xpath->query(
                '//main | //article | //*[@id="content"] | //*[@role="main"] | //*[(contains(@class,"article") or contains(@class,"content") or contains(@class,"entry-content") or contains(@class,"post-content") or contains(@class,"rich-text"))]'
            )->item(0) ?: $xpath->query('//body')->item(0);

            $text = '';
            if ($container) {
                $text = $container->textContent ?? '';
            }

            // Normalize
            $text = preg_replace('/\s+/', ' ', $text);
            $text = preg_replace('/[{};()\[\]]{2,}[^\.]{0,80}/', ' ', $text);
            $text = trim(preg_replace('/\s+/', ' ', $text));

            // Meta/title fallback if empty
            if ($text === '' || mb_strlen($text) < 300) {
                $titleNode = $xpath->query('//title')->item(0);
                $metaDescNode = $xpath->query('//meta[translate(@name,"DESCRIPTION","description")="description"]/@content')->item(0);
                $ogDescNode   = $xpath->query('//meta[@property="og:description"]/@content')->item(0);
                $ogTitleNode  = $xpath->query('//meta[@property="og:title"]/@content')->item(0);

                $title = $titleNode ? trim($titleNode->textContent) : '';
                $desc  = $metaDescNode ? trim($metaDescNode->nodeValue) : '';
                $ogd   = $ogDescNode ? trim($ogDescNode->nodeValue) : '';
                $ogt   = $ogTitleNode ? trim($ogTitleNode->nodeValue) : '';

                $metaText = trim($title . ' ' . $desc . ' ' . $ogt . ' ' . $ogd);
                if ($metaText !== '' && mb_strlen($metaText) >= 60) {
                    $text = $metaText;
                }
            }

            // Last-resort fallbacks
            if (($text === '' || mb_strlen($text) < 200) && !empty($readabilityText)) {
                $text = $readabilityText;
            }
            if ($text === '' || mb_strlen($text) < 200) {
                $snapshot = trim(preg_replace('/\s+/', ' ', strip_tags($html)));
                if (mb_strlen($snapshot) >= 200) {
                    $text = $snapshot;
                }
            }

            $text = mb_substr($text, 0, 80000, 'UTF-8');

            if ($text !== '') {
                Log::info('Fetched cleaned article text', [
                    'url'          => $url,
                    'clean_length' => mb_strlen($text, 'UTF-8'),
                ]);
            }

            return $text ?: null;

        } catch (\Throwable $e) {
            Log::error('Error fetching article text', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        } finally {
            libxml_clear_errors();
        }
    }

    /**
     * OpenAI analysis (JSON enforced).
     */
    protected function analyzeWithOpenAI(string $text, string $keyword, string $url): array
    {
        $prompt = $this->buildAnalysisPrompt($text, $keyword, $url);

        if (method_exists($this->openaiService, 'callOpenAi')) {
            $resp = $this->openaiService->callOpenAi([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert content analyst. Output strict JSON only.'],
                    ['role' => 'user',   'content' => $prompt],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.1,
                'max_tokens'  => 2000,
            ]);
        } elseif (method_exists($this->openaiService, 'generateText')) {
            $resp = $this->openaiService->generateText($prompt);
        } else {
            $resp = $this->makeDirectOpenAICall($prompt);
        }

        $content = is_array($resp)
            ? ($resp['choices'][0]['message']['content'] ?? '')
            : (string) $resp;

        $json = $this->safeJsonDecode($content);
        if (!is_array($json)) {
            throw new \Exception('OpenAI did not return valid JSON.');
        }

        // Normalize types
        $json['unnecessary_words']['count']      = (int)($json['unnecessary_words']['count'] ?? 0);
        $json['unnecessary_words']['matches']    = array_values($json['unnecessary_words']['matches'] ?? []);
        $json['pronoun_review']['total_count']   = (int)($json['pronoun_review']['total_count'] ?? 0);
        $json['pronoun_review']['by_person']     = $json['pronoun_review']['by_person'] ?? ['first'=>0,'second'=>0,'third'=>0];
        $json['word_salience']['salience_count'] = (int)($json['word_salience']['salience_count'] ?? 0);
        $json['word_salience']['salient_terms']  = array_values($json['word_salience']['salient_terms'] ?? []);

        return $json;
    }

    /**
     * Return null when we have no content - no fallback data
     */
    protected function fallbackClarity(string $keyword, string $url): ?array
    {
        Log::warning('ContentClarity: No content available for analysis', [
            'url' => $url,
            'keyword' => $keyword
        ]);
        return null; // No fallback data - only real analysis
    }

    protected function makeDirectOpenAICall($prompt)
    {
        $apiKey = config('services.openai.api_key');
        if (!$apiKey) {
            throw new \Exception('OpenAI API key not configured');
        }

        $r = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are an expert content analyst. Output strict JSON only.'],
                ['role' => 'user',   'content' => $prompt],
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.1,
            'max_tokens'  => 2000,
        ]);

        if (!$r->successful()) {
            throw new \Exception('OpenAI API call failed: ' . $r->body());
        }
        return $r->json();
    }

    protected function buildAnalysisPrompt(string $text, string $keyword, string $url): string
    {
        
        return <<<PROMPT
        
    You are an expert content analyst. Evaluate ONLY the article below for clarity and return STRICT JSON.
        
    TARGET_TOPIC: "{$keyword}"
    URL: {$url}
        
    OUTPUT FORMAT (exact; numbers must be numbers; no trailing commas; no markdown fences; no commentary):
    {
        "content_clarity_score": <0-100 integer>,
        "unnecessary_words": { "count": <integer>, "matches": ["distinct","strings"] },
        "pronoun_review": {
        "total_count": <integer>,
        "by_person": { "first": <int>, "second": <int>, "third": <int> }
        },
        "word_salience": {
        "salience_count": <integer>,
        "salient_terms": ["distinct","lemmas","prefer nouns/noun-phrases"]
        }
    }
        
    SCORING:
    - Reward: simplicity, directness, logical structure, low ambiguity, consistent terminology.
    - Penalize: run-ons, vague wording, hedging, redundancy, filler, excessive qualifiers, meandering intros, and mixed perspectives.
        
    UNNECESSARY WORDS (case-insensitive; phrase-aware; do not double-count overlaps):
    ["really","very","actually","basically","just","literally","simply","rather","pretty","fairly",
    "totally","completely","absolutely","virtually","almost","nearly",
    "maybe","perhaps","possibly","probably","apparently","clearly","obviously","frankly","arguably","reportedly","supposedly",
    "seem","seems","seemed","seeming","appear","appears","appeared",
    "quite","somewhat","extremely","highly","essentially","generally","typically",
    "kind of","sort of","a bit","a little","a lot",
    "in order to","it is important to note","please note that","it should be noted that",
    "in my opinion","i think","i believe","in fact","needless to say","as a matter of fact","the fact that",
    "due to the fact that","for the purpose of","at this point in time","at the present time",
    "in terms of","with regard to","with respect to","in the event that","by means of","as a result of","for the reason that","the reason why",
    "prior to","subsequent to","following after",
    "each and every","various different",
    "end result","final outcome","free gift","past history","advance planning","future plans",
    "general consensus","consensus of opinion","basic fundamentals","close proximity",
    "merge together","combine together","join together",
    "return back","revert back","refer back","repeat again","continue on",
    "actual fact","true fact","final conclusion"]
        
    PRONOUNS (case-insensitive):
    First: ["i","me","my","mine","we","us","our","ours"]
    Second: ["you","your","yours"]
    Third: ["he","him","his","she","her","hers","it","its","they","them","their","theirs"]
        
    WORD SALIENCE:
    - Extract DISTINCT salient terms (lemmas; nouns/noun-phrases) relevant to TARGET_TOPIC.
    - Exclude stopwords, generic verbs, and boilerplate filler.
    - Return up to 30 items.
        
    HARD RULES:
    - Analyze ONLY the provided article text (no external knowledge).
    - Keep arrays deduplicated. Counts must match array lengths.
    - Return JSON ONLY. No Markdown. No extra text.
        
    ---BEGIN ARTICLE TEXT---
    {$text}
    ---END ARTICLE TEXT---
PROMPT;
    }
    

    protected function safeJsonDecode(?string $content): ?array
    {
        if (!is_string($content) || $content === '') return null;
        $trim = trim($content);
        if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
            $decoded = json_decode($trim, true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }
        if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $trim, $m)) {
            $decoded = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }
        return null;
    }

    protected function formatResponse($analysis)
    {
        return [
            'unnecessary_words' => (int) $analysis->unnecessary_words_count,
            'word_salience'     => (int) $analysis->word_salience_count,
            'pronoun_review'    => (int) $analysis->pronoun_count,
            'score'             => $this->calculateOverallScore($analysis),
            'details' => [
                'unnecessary_words_matches' => $analysis->unnecessary_words_matches ?? [],
                'pronoun_by_person'         => $analysis->pronoun_by_person ?? ['first'=>0,'second'=>0,'third'=>0],
                'salient_terms'             => $analysis->salient_terms ?? [],
            ]
        ];
    }

    protected function calculateOverallScore($analysis)
    {
        $score = 100;
        $score -= min(((int)$analysis->unnecessary_words_count) * 2, 30);
        $score -= min(((int)$analysis->pronoun_count) * 0.5, 20);
        $score += min(((int)$analysis->word_salience_count), 20);
        return max(0, min(100, (int) round($score)));
    }
}
