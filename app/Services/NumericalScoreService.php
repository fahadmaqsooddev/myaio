<?php

namespace App\Services;

use App\Models\NumericalScoreAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DOMDocument;
use DOMXPath;

class NumericalScoreService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getNumericalScoreAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // 1) cache-first
        $existing = NumericalScoreAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached numerical score analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            return $this->formatResponse($existing);
        }

        Log::info('Performing new numerical score analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // 2) Fetch article content (resilient)
        $article = $this->fetchArticleText($url); // ['text' => string, 'source' => string]
        $text = trim($article['text'] ?? '');

        if ($text === '') {
            Log::warning('Numerical score: empty article text, using minimal fallback', ['url' => $url]);

            // Persist a neutral, minimal record so UI can render
            $fallback = $this->buildNeutralNumericalResult('', $keyword);

            $saved = NumericalScoreAnalysis::create([
                'user_id'                      => $userId,
                'content_quality_analysis_id'  => $contentQualityAnalysisId,
                'url'                          => $url,
                'keyword'                      => $keyword,
                'total_words'                  => $fallback['total_words'],
                'numbers_found'                => $fallback['numbers_found'],
                'numerical_density'            => $fallback['numerical_density'],
                'numerical_score'              => $fallback['numerical_score'],
                'numbers_data'                 => $fallback['numbers_data'],
                'raw_analysis_result'          => $fallback,
            ]);

            return $this->formatResponse($saved);
        }

        // 3) Analyze
        $analysisResult = $this->analyzeNumericalContent($text, $keyword);

        // 4) Persist
        $numericalScoreAnalysis = NumericalScoreAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'total_words' => $analysisResult['total_words'],
            'numbers_found' => $analysisResult['numbers_found'],
            'numerical_density' => $analysisResult['numerical_density'],
            'numerical_score' => $analysisResult['numerical_score'],
            'numbers_data' => $analysisResult['numbers_data'],
            'raw_analysis_result' => $analysisResult
        ]);

        return $this->formatResponse($numericalScoreAnalysis);
    }

    /**
     * Resilient article text fetch:
     * - tries (optional) rendered snapshot (DataForSEO stub)
     * - falls back to raw GET
     * - DOM cleans & extracts from <main>/<article>/#content/body
     * - always returns plain text with scripts/styles removed
     */
    protected function fetchArticleText(string $url): array
    {
        $html = null;
        $source = 'raw';

        // 1) (Optional) rendered HTML if wired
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
            Log::warning('Numerical score: rendered fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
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
                    ->retry(2, 700, throw: false)
                    ->get($url);

                if ($resp->successful()) {
                    $html = $resp->body();
                    $source = 'raw';
                }
            } catch (\Throwable $e) {
                Log::error('Numerical score: raw fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
            }
        }

        if (!$html) {
            return ['text' => '', 'source' => 'none'];
        }

        // 3) (Optional) Readability-like main extraction, else keep html
        $mainHtml = $this->extractMainContentHtml($html) ?: $html;

        // 4) Return robust plain text
        $plain = $this->extractPlainText($mainHtml);

        Log::info('Numerical score fetch summary', [
            'url'      => $url,
            'origin'   => $source,
            'html_len' => mb_strlen($html),
            'text_len' => mb_strlen($plain),
        ]);

        return ['text' => $plain, 'source' => $source];
    }

    /**
     * Placeholder for DataForSEO rendered fetch (task→poll→result).
     * Replace with your real implementation when ready.
     */
    protected function fetchRenderedWithDataForSEO(string $url, string $login, string $password): ?string
    {
        Log::info('DataForSEO renderer not implemented for numerical score; returning null', ['url' => $url]);
        return null;
    }

    /**
     * Try to get the main content via Readability if available.
     */
    protected function extractMainContentHtml(string $html): ?string
    {
        try {
            if (!class_exists(\andreskrey\Readability\Readability::class)) {
                // composer require andreskrey/readability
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
            Log::warning('Numerical score: Readability failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Aggressive plain-text extraction: strip scripts/styles/tags and collapse whitespace.
     */
    protected function extractPlainText(string $html): string
    {
        $stripped = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $html);
        $text = trim(strip_tags($stripped ?? ''));
        $text = preg_replace('/\s+/u', ' ', $text ?? '') ?: '';
        $text = $this->cleanUtf8String($text);
        return $text;
    }

    /**
     * Core analyzer. Works on plain text and never throws.
     */
    protected function analyzeNumericalContent($text, $keyword)
    {
        // Ensure UTF-8
        $text = mb_convert_encoding((string)$text, 'UTF-8', 'auto');

        // Word count (UTF-8 aware)
        $words = $this->countWordsUtf8($text);

        // Patterns for numbers
        $numberPatterns = [
            '/\b\d+(?:\.\d+)?\b/u',                             // integers & decimals
            '/\b\d+(?:\.\d+)?%/u',                              // percentages
            '/[$£€]\s?\d+(?:,\d{3})*(?:\.\d{2})?/u',            // currency
            '/\b\d{1,3}(?:,\d{3})+(?:\.\d+)?\b/u',              // large numbers with commas
            '/\b(?:19|20)\d{2}\b/u',                            // years 1900-2099
            '/\b\d+:\d+\b/u',                                   // ratios
            '/\b\d+\/\d+\b/u',                                  // fractions
            '/\b\d+(?:\.\d+)?[eE][+-]?\d+\b/u',                 // scientific notation
            '/\b\d+(?:st|nd|rd|th)\b/ui',                       // ordinals
        ];

        $numbersWithContext = [];
        $seen = []; // dedupe map by "start:length:value:type"

        foreach ($numberPatterns as $pattern) {
            if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as $m) {
                    $value = (string)$m[0];
                    $start = (int)$m[1];
                    $len   = mb_strlen($value, 'UTF-8');

                    $key = $start . ':' . $len . ':' . $value;
                    if (isset($seen[$key])) continue;
                    $seen[$key] = true;

                    // context window in code points (approx)
                    $context = $this->substrUtf8Safe($text, max(0, $start - 80), $len + 160);

                    $value   = $this->cleanUtf8String($value);
                    $context = $this->cleanUtf8String($context);

                    if ($value === '' || $context === '') continue;

                    $numbersWithContext[] = [
                        'number'    => $value,
                        'context'   => $context,
                        'type'      => $this->classifyNumber($value),
                        'relevance' => $this->calculateNumberRelevance($context, $keyword),
                    ];
                }
            }
        }

        $numbersFound = count($numbersWithContext); // count unique by position/value
        $numericalDensity = $words > 0 ? ($numbersFound / $words) * 100 : 0.0;

        $numericalScore = $this->calculateNumericalScore(
            $numbersFound,
            $numericalDensity,
            $numbersWithContext,
            $keyword
        );

        return [
            'total_words'       => $words,
            'numbers_found'     => $numbersFound,
            'numerical_density' => round($numericalDensity, 2),
            'numerical_score'   => $numericalScore,
            'numbers_data'      => array_slice($numbersWithContext, 0, 100),
        ];
    }

    /**
     * Build a neutral result when content is unavailable.
     */
    protected function buildNeutralNumericalResult(string $text, string $keyword): array
    {
        $words = $this->countWordsUtf8($text);
        return [
            'total_words'       => $words,
            'numbers_found'     => 0,
            'numerical_density' => 0.0,
            'numerical_score'   => 50, // neutral baseline
            'numbers_data'      => [],
        ];
    }

    /**
     * UTF-8 safe word counter (letters+digits).
     */
    protected function countWordsUtf8(string $text): int
    {
        if ($text === '') return 0;
        // Match sequences of letters/digits (Unicode)
        if (preg_match_all('/[\p{L}\p{N}]+/u', $text, $m)) {
            return count($m[0]);
        }
        return 0;
    }

    /**
     * UTF-8 safe substring by code points.
     */
    protected function substrUtf8Safe(string $text, int $start, int $length): string
    {
        return mb_substr($text, $start, $length, 'UTF-8');
    }

    /**
     * Clean and validate UTF-8 string for DB storage.
     */
    protected function cleanUtf8String($string)
    {
        if (!is_string($string)) return '';
        // Remove control chars except \n\t
        $string = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $string);
        // Ensure UTF-8
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        // Collapse whitespace
        $string = preg_replace('/\s+/u', ' ', $string);
        $string = trim($string);

        // Validate UTF-8; last-resort cleanup if needed
        if (!mb_check_encoding($string, 'UTF-8')) {
            $string = mb_convert_encoding($string, 'UTF-8', 'auto');
            if (!mb_check_encoding($string, 'UTF-8')) {
                $string = preg_replace('/[^\x{0020}-\x{007E}\x{00A0}-\x{00FF}\x{0100}-\x{017F}\x{0180}-\x{024F}]/u', '', $string);
            }
        }
        return $string;
    }

    protected function classifyNumber($number)
    {
        if (preg_match('/[$£€]/u', $number)) return 'currency';
        if (preg_match('/%/u', $number)) return 'percentage';
        if (preg_match('/\b(?:19|20)\d{2}\b/u', $number)) return 'year';
        if (preg_match('/:/u', $number)) return 'ratio';
        if (preg_match('/\//u', $number)) return 'fraction';
        if (preg_match('/[eE]/u', $number)) return 'scientific';
        if (preg_match('/(?:st|nd|rd|th)\b/ui', $number)) return 'ordinal';
        if (preg_match('/,/', $number)) return 'large_number';
        if (preg_match('/\./', $number)) return 'decimal';
        return 'integer';
    }

    protected function calculateNumberRelevance($context, $keyword)
    {
        $relevance = 1; // base
        $keyword = $this->cleanUtf8String((string)$keyword);

        if ($keyword !== '' && stripos($context, $keyword) !== false) {
            $relevance += 3;
        }

        $statTerms = ['study','research','data','analysis','survey','statistics','evidence','findings'];
        foreach ($statTerms as $t) {
            if (stripos($context, $t) !== false) { $relevance += 1; break; }
        }

        $measureTerms = ['percent','times','increase','decrease','rate','level','amount','number'];
        foreach ($measureTerms as $t) {
            if (stripos($context, $t) !== false) { $relevance += 1; break; }
        }

        return min($relevance, 5);
    }

    protected function calculateNumericalScore($numbersFound, $density, $numbersWithContext, $keyword)
    {
        $score = 50; // baseline neutral

        if ($numbersFound > 0) $score += 10;

        // density bands (rough optimal ≈ 1–3%)
        if ($density >= 1.0 && $density <= 3.0) {
            $score += 20;
        } elseif ($density >= 0.5 && $density < 1.0) {
            $score += 15;
        } elseif ($density > 3.0 && $density <= 5.0) {
            $score += 10;
        }

        // variety
        $types = array_unique(array_map(fn($r) => $r['type'] ?? 'unknown', $numbersWithContext));
        $score += min(count($types) * 2, 10);

        // relevance
        $avgRel = count($numbersWithContext) > 0
            ? array_sum(array_map(fn($r) => (int)($r['relevance'] ?? 1), $numbersWithContext)) / count($numbersWithContext)
            : 0.0;
        $score += min($avgRel * 4, 20);

        // bonus for decent presence
        if ($density >= 2.0) $score += 10;

        return max(0, min(100, (int)round($score)));
    }

    protected function formatResponse($numericalScoreAnalysis)
    {
        return [
            'total_words'       => (int)$numericalScoreAnalysis->total_words,
            'numbers_found'     => (int)$numericalScoreAnalysis->numbers_found,
            'numerical_density' => (float)$numericalScoreAnalysis->numerical_density,
            'numerical_score'   => (int)$numericalScoreAnalysis->numerical_score,
            'numbers_data'      => $numericalScoreAnalysis->numbers_data ?? [],
        ];
    }
}
