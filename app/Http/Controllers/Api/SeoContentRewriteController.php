<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use DOMDocument;
use DOMXPath;

class SeoContentRewriteController extends Controller
{
    public function optimize(Request $request)
    {
        $request->validate([
            'url' => 'required|string',
        ]);

        // 0) Normalize to homepage ONLY
        $inputUrl = $request->string('url')->toString();
        $homepageUrl = $this->normalizeToHomepage($inputUrl);

        // Use env in production; kept as-is here per your snippet
        $apiKey = env('OPENAI_API_KEY');
        if (blank($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        try {
            // 1) Fetch HTML (homepage only) with robust headers and redirects
            $html = $this->fetchHtml($homepageUrl);
            if (!$html) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch content from URL.',
                ], 400);
            }

            // 2) Extract main content from homepage
            $mainHtml = $this->extractMainContent($html);
            if (Str::of($mainHtml)->trim()->isEmpty()) {
                $mainHtml = $this->extractBodyHtml($html);
            }

            // Guard: ensure enough text to analyze
            $plain = trim($this->toPlainText($mainHtml));
            $originalWordCount = Str::wordCount($plain);
            if ($originalWordCount < 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'The homepage content is too short or not suitable for SEO analysis.',
                ], 422);
            }

            // 3) Use your EXACT prompt + add original word count context
            $userPrompt = <<<EOD
You are an advanced SEO strategist and content optimizer. Your job is to fully analyze and improve the following webpage content. Follow each step carefully:

Analyze the Page Content:
- Read the entire content thoroughly.
- Break down the main idea, target audience, and intent behind the content.

Understand Context & Purpose:
- Identify what the page is trying to achieve (inform, sell, convert, guide, etc.).
- Understand the target keyword(s), niche, and user search intent.
- Align it with Google's E-E-A-T guidelines (Experience, Expertise, Authoritativeness, Trustworthiness).

Content Length & Structure:
- Count and display the total word count.
- Check if the length is suitable compared to competitors ranking for the same topic.
- Identify gaps where more information, FAQs, or examples could be added.

Keyword Spotting:
- Extract the primary keyword and all secondary/related keywords naturally present in the content.
- Suggest additional keywords and semantic variations (LSI keywords) that can strengthen SEO.
- Ensure keyword density is balanced (not stuffed, naturally placed).

SEO Optimization (Rewriting & Improving):
- Rewrite the content in a clear, engaging, and human-like style while keeping keywords naturally integrated.
- Use SEO best practices:
  - Strong H1 (main keyword included).
  - Subheadings (H2, H3) with keyword variations.
  - Short paragraphs for readability.
  - Bullet points or numbered lists where useful.
  - Internal linking suggestions (e.g., "link to related services/articles").
  - External linking suggestions (to credible sources).
  - Add an SEO-friendly meta title and meta description.
  - Optimize for featured snippets (concise Q&A style answers if relevant).
  - Suggest schema markup type (Article, FAQ, Product, Service, etc.) if applicable.

Compliance with Google Policies:
- Ensure the content avoids keyword stuffing, duplicate text, or AI-generated fluff.
- Make it factually accurate, useful, and aligned with Google's helpful content update.
- Ensure readability (Grade 7–9 reading level is ideal).
- Maintain a natural, human-like tone that builds trust with readers.

Finally, output should include:
✅ Content length (before & after optimization).
✅ List of necessary keywords (existing + recommended).
✅ Improved and optimized version of the full content.
✅ SEO meta title & description.
✅ Suggestions for internal/external links & schema markup.

Context:
- This analysis is for the HOMEPAGE only.
- Original (before) word count of provided content: {$originalWordCount}

Now analyze and optimize this HTML content from the homepage:
{$mainHtml}
EOD;

            // 4) Chunk long homepages safely
            $chunks = $this->chunkText($userPrompt, 10000);

            $parts = [];
            foreach ($chunks as $i => $chunk) {
                $result = $this->callOpenAI(
                    apiKey: $apiKey,
                    prompt: $chunk,
                    model: 'gpt-4o',
                    maxTokens: 2000,
                    temperature: 0.7
                );

                if ($result['ok'] === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to get response from OpenAI.',
                        'openai_response' => $result['raw'] ?? null,
                    ], 502);
                }

                $parts[] = $result['content'] ?? '';
            }

            // 5) Merge parts if needed
            $finalOutput = '';
            if (count($parts) === 1) {
                $finalOutput = $parts[0];
            } else {
                $mergePrompt = "Merge the following segments of the SAME homepage SEO analysis into one cohesive, non-redundant Markdown report:";
                $mergePrompt .= "\n\n" . implode("\n\n---\n\n", $parts);

                $merge = $this->callOpenAI(
                    apiKey: $apiKey,
                    prompt: $mergePrompt,
                    model: 'gpt-4o',
                    maxTokens: 1800,
                    temperature: 0.5
                );

                $finalOutput = $merge['ok'] ? ($merge['content'] ?? implode("\n\n---\n\n", $parts)) : implode("\n\n---\n\n", $parts);
            }

            return response()->json([
                'success'   => true,
                'source_url'=> $homepageUrl,
                'word_count_before' => $originalWordCount,
                'optimized_analysis' => $finalOutput,
            ]);

        } catch (\Throwable $e) {
            Log::error('SEO analysis failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unexpected error occurred.',
                'error' => app()->hasDebugModeEnabled() ? $e->getMessage() : 'Internal error',
            ], 500);
        }
    }

    /**
     * Force any input URL to the homepage root: scheme://host/
     */
    protected function normalizeToHomepage(string $url): string
    {
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return $url; // validation already ensures URL format
        }

        $scheme = $parts['scheme'] ?? 'https';
        $host   = $parts['host'];
        $port   = isset($parts['port']) ? ':' . $parts['port'] : '';

        // Always return trailing slash homepage
        return "{$scheme}://{$host}{$port}/";
    }

    /**
     * Fetch HTML using Laravel HTTP client with robust headers & timeouts.
     */
    protected function fetchHtml(string $url): ?string
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; AxonSEO/1.0; +https://example.com)',
                'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Referer'    => $url,
            ])
                ->timeout(20)
                ->connectTimeout(10)
                ->retry(2, 300)
                ->get($url);

            if ($response->ok()) {
                return $response->body();
            }
        } catch (\Throwable $e) {
            Log::warning('fetchHtml failed', ['url' => $url, 'error' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Extract the main readable content by removing common boilerplate.
     */
    protected function extractMainContent(string $html): string
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // Remove scripts/styles/noscript
        foreach (['//script', '//style', '//noscript'] as $query) {
            foreach ($xpath->query($query) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        // Remove common boilerplate containers
        $boilerplate = [
            '//header', '//footer', '//nav', "//*[@role='navigation']",
            "//*[contains(@class,'sidebar') or contains(@id,'sidebar')]",
            "//*[contains(@class,'advert') or contains(@id,'advert')]",
            "//*[contains(@class,'ads') or contains(@id,'ads')]",
            "//*[contains(@class,'cookie') or contains(@id,'cookie')]",
            "//*[contains(@class,'newsletter') or contains(@id,'newsletter')]",
        ];
        foreach ($boilerplate as $q) {
            foreach ($xpath->query($q) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        // Prefer <article> content if present
        $articleNodes = $xpath->query('//article');
        if ($articleNodes && $articleNodes->length > 0) {
            $buf = '';
            foreach ($articleNodes as $node) {
                $buf .= $dom->saveHTML($node) . "\n";
            }
            return $buf;
        }

        // Otherwise <main>
        $mainNodes = $xpath->query('//main');
        if ($mainNodes && $mainNodes->length > 0) {
            $buf = '';
            foreach ($mainNodes as $node) {
                $buf .= $dom->saveHTML($node) . "\n";
            }
            return $buf;
        }

        // Otherwise, return cleaned <body>
        $body = $xpath->query('//body')->item(0);
        return $body ? $dom->saveHTML($body) : '';
    }

    /**
     * Extract raw <body> HTML without extra cleaning (fallback).
     */
    protected function extractBodyHtml(string $html): string
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $body = $dom->getElementsByTagName('body')->item(0);
        return $body ? $dom->saveHTML($body) : '';
    }

    /**
     * Convert HTML to plaintext for quick length/word checks.
     */
    protected function toPlainText(string $html): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($html)));
        return html_entity_decode($plain, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Chunk text by characters to keep requests within safe token limits.
     */
    protected function chunkText(string $text, int $chunkSize = 10000): array
    {
        $text = (string) $text;
        if (Str::length($text) <= $chunkSize) {
            return [$text];
        }

        // Prefer splitting on paragraph-ish boundaries
        $parts = preg_split('/(\n\s*\n|<\/p>|<br\s*\/?>)/i', $text) ?: [$text];

        $chunks = [];
        $current = '';

        foreach ($parts as $part) {
            $candidate = $current . (empty($current) ? '' : "\n\n") . $part;

            if (Str::length($candidate) > $chunkSize) {
                if (!empty($current)) {
                    $chunks[] = $current;
                    $current = '';
                }
                if (Str::length($part) > $chunkSize) {
                    foreach (str_split($part, $chunkSize) as $slice) {
                        $chunks[] = $slice;
                    }
                } else {
                    $current = $part;
                }
            } else {
                $current = $candidate;
            }
        }

        if (!empty($current)) {
            $chunks[] = $current;
        }

        return $chunks;
    }

    /**
     * Call OpenAI Chat Completions API.
     */
    protected function callOpenAI(
        string $apiKey,
        string $prompt,
        string $model = 'gpt-4o',
        int $maxTokens = 2000,
        float $temperature = 0.7
    ): array {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert SEO assistant. Return a single well-structured Markdown response without code fences.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
            ]);

            if ($response->failed()) {
                Log::warning('OpenAI API error', ['status' => $response->status(), 'body' => $response->json()]);
                return ['ok' => false, 'raw' => $response->json()];
            }

            $content = data_get($response->json(), 'choices.0.message.content');
            return ['ok' => true, 'content' => $content];
        } catch (\Throwable $e) {
            Log::error('OpenAI call failed', ['error' => $e->getMessage()]);
            return ['ok' => false, 'raw' => $e->getMessage()];
        }
    }
}