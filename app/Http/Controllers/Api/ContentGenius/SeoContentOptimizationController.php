<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SeoContentOptimizationController extends Controller
{
    // ---------------- Existing Helpers ----------------

    // private function calculateContentHierarchyScore(array $apiData)
    // {
    //     if (!isset($apiData['Page headings'])) {
    //         return 0;
    //     }
    //     $headings = $apiData['Page headings'];
    //     $h1 = isset($headings['H1']) ? intval($headings['H1']) : 0;
    //     $otherHeadings = 0;
    //     foreach (['H2', 'H3', 'H4', 'H5', 'H6'] as $level) {
    //         $otherHeadings += isset($headings[$level]) ? intval($headings[$level]) : 0;
    //     }
    //     if ($h1 === 1 && $otherHeadings >= 2 && $otherHeadings <= 20) {
    //         return 95;
    //     }
    //     $score = 95;
    //     if ($h1 !== 1) {
    //         $score -= 20;
    //     }
    //     if ($otherHeadings < 2 || $otherHeadings > 20) {
    //         $score -= 20;
    //     }
    //     return max(0, min(100, $score));
    // }

    private function computeInformationGain($bodyContent, array $keywords)
    {
        $bodyLower = strtolower($bodyContent);
        $foundKeywords = [];
        foreach ($keywords as $keyword) {
            $keywordLower = strtolower($keyword);
            if (strpos($bodyLower, $keywordLower) !== false) {
                $foundKeywords[] = $keyword;
            }
        }
        $totalKeywords = count($keywords);
        $foundCount = count($foundKeywords);
        $ratio = $totalKeywords > 0 ? $foundCount / $totalKeywords : 0;
        $score = round($ratio * 100);
        return [
            'information_gain_score' => $score,
            'related_keywords_found' => $foundCount,
            'total_recommended_keywords' => $totalKeywords,
            'found_keywords' => $foundKeywords,
            'missing_keywords' => array_values(array_diff($keywords, $foundKeywords)),
        ];
    }

    // private function calculateAuthorityScore(array $apiData)
    // {
    //     return isset($apiData['expertise']["Is this content written or reviewed by an expert or enthusiast who demonstrably knows the topic well?"]['rating'])
    //         ? intval($apiData['expertise']["Is this content written or reviewed by an expert or enthusiast who demonstrably knows the topic well?"]['rating']) * 10
    //         : null;
    // }

    private function calculateFactualityScore(array $apiData)
    {
        return isset($apiData['expertise']["Does the content have any easily-verified factual errors?"]['rating'])
            ? intval($apiData['expertise']["Does the content have any easily-verified factual errors?"]['rating']) * 10
            : null;
    }

    // private function calculateAccuracyScore($text)
    // {
    //     $rawText = strip_tags($text);
    //     $wordCount = str_word_count($rawText);
    //     $sentenceCount = preg_match_all('/[.!?]+/', $rawText, $matches);
    //     $syllableCount = $this->countSyllablesInText($rawText);
    //     $paraByBr = preg_split('/(\n\s*\n|<p[^>]*>)/i', $text);
    //     $paragraphs = array_filter(array_map('trim', $paraByBr), function($p) { return strlen(strip_tags($p)) > 0; });
    //     $paragraphCount = count($paragraphs);
    //     if ($wordCount > 0 && $sentenceCount > 0) {
    //         $fleschScore = 206.835 - 1.015 * ($wordCount / $sentenceCount) - 84.6 * ($syllableCount / $wordCount);
    //         $fleschScore = round($fleschScore, 2);
    //     } else {
    //         $fleschScore = 0;
    //     }
    //     if ($fleschScore >= 70) {
    //         $accuracyPoints = 100;
    //     } elseif ($fleschScore >= 60) {
    //         $accuracyPoints = 80;
    //     } elseif ($fleschScore < 30) {
    //         $accuracyPoints = 50;
    //     } else {
    //         $accuracyPoints = 50;
    //     }
    //     return [
    //         'accuracy_score' => $accuracyPoints,
    //         'flesch_score' => $fleschScore,
    //         'word_count' => $wordCount,
    //         'sentence_count' => $sentenceCount,
    //         'syllable_count' => $syllableCount,
    //         'paragraph_count' => $paragraphCount,
    //     ];
    // }

    private function countSyllablesInWord($word)
    {
        $word = strtolower(trim($word));
        $word = preg_replace('/[^a-z]/', '', $word);
        if (empty($word)) return 0;
        if (strlen($word) <= 3) return 1;
        $word = preg_replace('/e$/', '', $word);
        preg_match_all('/[aeiouy]{1,2}/', $word, $matches);
        $syllableCount = count($matches[0]);
        return $syllableCount > 0 ? $syllableCount : 1;
    }

    private function countSyllablesInText($text)
    {
        $text = strip_tags($text);
        $words = preg_split('/\s+/', $text);
        $totalSyllables = 0;
        foreach ($words as $word) {
            $totalSyllables += $this->countSyllablesInWord($word);
        }
        return $totalSyllables;
    }

    /** Normalize and detect HTML vs plain text */
    private function normalizeText(string $html): array
    {
        // detect if there are real tags
        $hasHtml = $html !== strip_tags($html);

        // strip scripts/styles then decode entities
        $clean = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $html);
        $decoded = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // plain text with normalized newlines and trimmed spaces (but keep blank lines)
        $plain = strip_tags($decoded);
        $plain = preg_replace("/\r\n?/", "\n", $plain);     // CRLF → LF
        $plain = preg_replace('/[ \t]+/', ' ', $plain);     // collapse spaces/tabs

        return [$plain, $hasHtml, $decoded];
    }

    /** Count words (Unicode letters+numbers, keeps 3,400 and 8.50 as single tokens) */
    private function countWordsUnicode(string $plain): int
    {
        $tokens = preg_split('/\s+/u', trim($plain));
        $tokenCount = count($tokens);
        return $tokenCount;

        // protect decimals and thousands separators
        // $text = preg_replace('/(?<=\d)[.,](?=\d)/u', '∯', $plain); // 3,400 / 8.50
        // // match letters/numbers with optional inner ' or -
        // preg_match_all('/[\p{L}\p{N}]+(?:[’\'-][\p{L}\p{N}]+)*/u', $text, $m);
        // return count($m[0]);
    }

    private function countSentencesHeuristic(string $plain): int
    {
        // Split on ., ?, or ! followed by whitespace + uppercase letter
        $sentences = preg_split('/(?<=[.?!])\s+(?=[\p{Lu}])/u', trim($plain));
        
        // Remove empty entries just in case
        $sentences = array_filter($sentences, fn($s) => trim($s) !== '');
        
        return count($sentences);
        // $text = $plain;

        // // protect common abbreviations so periods don’t split
        // $abbr = ['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.', 'Sr.', 'Jr.', 'St.', 'Inc.', 'Ltd.', 'vs.', 'e.g.', 'i.e.', 'etc.', 'U.S.', 'U.K.', 'L.A.'];
        // foreach ($abbr as $a) {
        //     $text = str_replace($a, str_replace('.', '∯', $a), $text);
        // }
        // // protect decimals
        // $text = preg_replace('/(?<=\d)\.(?=\d)/', '∯', $text);

        // // split on sentence end OR on double newlines (headings / list blocks)
        // $parts = preg_split('/(?<=[.!?])\s+(?=[\p{Lu}0-9])|(?:\n{2,})/u', $text);

        // // count non-empty segments
        // $count = 0;
        // foreach ($parts as $p) {
        //     $p = trim(str_replace('∯', '.', $p));
        //     if ($p !== '') $count++;
        // }
        // return $count;
    }

    /** Paragraphs: prefer <p> count; else split on blank-line blocks */
    private function countParagraphsSmart(string $html, string $plain, bool $hasHtml): int
    {
        // If real HTML has <p>, prefer that
        if ($hasHtml) {
            preg_match_all('/<p\b[^>]*>/i', $html, $m);
            if (count($m[0]) > 0) {
                return count($m[0]);
            }
        }

        // 1) Split on blank-line blocks (one or more empty lines)
        $blocks = preg_split('/\n\s*\n/u', $plain);
        $blocks = array_values(array_filter(array_map('trim', $blocks), fn($b) => $b !== ''));

        $paraCount = 0;

        foreach ($blocks as $b) {
            // 2) Detect list-like block (numbers/bullets at line start)
            $lines = preg_split('/\n+/u', $b);
            $lines = array_values(array_filter(array_map('trim', $lines), fn($l) => $l !== ''));

            $looksList = false;
            foreach ($lines as $l) {
                if (preg_match('/^(?:\d+\s*[.)]|[-*•]\s+)/u', $l)) {
                    $looksList = true;
                    break;
                }
            }

            // 3) If list-like, count every non-empty line as paragraph;
            //    otherwise the whole block is one paragraph
            if ($looksList) {
                $paraCount += count($lines);
            } else {
                $paraCount += 1;
            }
        }

        // Always at least 1 if there is text
        return max( ($plain !== '' ? 1 : 0), $paraCount );
    }

    /**
     * Calculate Content Format score based on formatting elements.
     * @param string $html
     * @return int
     */
    // private function calculateContentFormatScore($html)
    // {
    //     $score = 0;
    //     // Headings (h1-h6)
    //     if (preg_match_all('/<h[1-6][^>]*>/', $html, $m) && count($m[0]) > 0) $score += 20;
    //     // Lists (ul/ol)
    //     if (preg_match_all('/<(ul|ol)[^>]*>/', $html, $m) && count($m[0]) > 0) $score += 15;
    //     // Tables
    //     if (preg_match('/<table[^>]*>/', $html)) $score += 15;
    //     // Blockquotes
    //     if (preg_match('/<blockquote[^>]*>/', $html)) $score += 10;
    //     // Images
    //     if (preg_match('/<img[^>]*>/', $html)) {
    //         $score += 20;
    //     } else {
    //         if ($score > 60) $score = 60;
    //     }
    //     return min(100, $score);
    // }

    /**
     * Get detailed content stats (words, sentences, paragraphs, h1/h2, links, lists, tables).
     * @param string $html
     * @return array
     */
    private function getContentStats($html)
    {
        list($plain, $hasHtml, $decodedHtml) = $this->normalizeText($html);

        // counts that work for both HTML and plaintext
        $wordCount     = $this->countWordsUnicode($plain);
        $sentenceCount = $this->countSentencesHeuristic($plain);
        $paragraphs    = $this->countParagraphsSmart($decodedHtml, $plain, $hasHtml);

        // Only try structural HTML counts if there are tags
        $h1 = $h2 = $internalLinks = $externalLinks = $listCount = $tableCount = 0;

        if ($hasHtml) {
            preg_match_all('/<h1\b[^>]*>/i', $decodedHtml, $h1m);
            preg_match_all('/<h2\b[^>]*>/i', $decodedHtml, $h2m);
            $h1 = count($h1m[0]);
            $h2 = count($h2m[0]);

            preg_match_all('/<a\s[^>]*href=[\'"]([^\'"]+)[\'"][^>]*>/i', $decodedHtml, $linkMatches);
            foreach ($linkMatches[1] as $url) {
                if (stripos($url, 'http') === 0) $externalLinks++; else $internalLinks++;
            }

            preg_match_all('/<(ul|ol)\b[^>]*>/i', $decodedHtml, $lm);
            preg_match_all('/<table\b[^>]*>/i', $decodedHtml, $tm);
            $listCount  = count($lm[0]);
            $tableCount = count($tm[0]);
        }

        return [
            'word_count'      => $wordCount,
            'sentence_count'  => $sentenceCount,
            'paragraph_count' => $paragraphs,
            'h1_count'        => $h1,
            'h2_count'        => $h2,
            'internal_links'  => $internalLinks,
            'external_links'  => $externalLinks,
            'list_count'      => $listCount,
            'table_count'     => $tableCount,
        ];
    }


    // --------------------- Main API Method ---------------------

    public function contentOptimization(Request $request)
    {
        $request->validate([
            'body_content'     => 'required|string',
            'title_tag'        => 'nullable|string',
            'meta_description' => 'nullable|string',
            'keyword'          => 'required|string',
            'keywords'         => 'required|array',
        ]);

        $bodyContent     = $request->input('body_content');
        $titleTag        = $request->input('title_tag');
        $metaDescription = $request->input('meta_description', '');
        $keyword         = $request->input('keyword');
        $keywords        = $request->input('keywords', []);

        $apiKey = env('SEO_REVIEW_TOOLS_API_KEY');

        $relatedKeywords = implode('|', array_map('trim', $keywords));

        // ========== 1. CALL SEO CONTENT OPTIMIZATION API ==========
        $seoUrl = "https://api.seoreviewtools.com/v5-1/seo-content-optimization/?content=1"
            . "&keyword=" . urlencode($keyword)
            . "&related_keywords=" . urlencode($relatedKeywords)
            . "&key=" . urlencode($apiKey);

        $seoPayload = [
            'content_input' => [
                'title_tag'        => $titleTag,
                'meta_description' => $metaDescription,
                'body_content'     => $bodyContent,
            ]
        ];

        $ch = curl_init($seoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($seoPayload));
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return response()->json(['error' => 'Request Error: ' . $error], 500);
        }
        curl_close($ch);

        $result = json_decode($response, true);

        if (!$result || ($result['status'] ?? null) !== 'ok') {
            return response()->json([
                'error' => $result['error'] ?? 'Unknown API error',
                'api_response' => $result
            ], $httpcode ?: 500);
        }

        // ========== 2. CALL HELPFUL CONTENT ANALYSIS API ==========
        $helpfulApiUrl = "https://api.seoreviewtools.com/helpful-content-analysis/?content=2&key={$apiKey}";
        $helpfulPayload = [
            'data' => $bodyContent
        ];

        $ch2 = curl_init($helpfulApiUrl);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_POST, true);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($helpfulPayload));
        $helpfulResponse = curl_exec($ch2);
        $helpfulHttpCode = curl_getinfo($ch2, CURLINFO_HTTP_CODE);

        if (curl_errno($ch2)) {
            $error = curl_error($ch2);
            curl_close($ch2);
            return response()->json(['error' => 'Helpful Content Analysis Error: ' . $error], 500);
        }
        curl_close($ch2);

        $helpfulResult = json_decode($helpfulResponse, true);

        // ========== 3. COMPUTE SCORES ==========
        // $contentHierarchyScore = $this->calculateContentHierarchyScore($result['data'] ?? []);
        // $infoGain              = $this->computeInformationGain($bodyContent, $keywords);

        $helpfulData = $helpfulResult['data']['data'] ?? [];
        $factualityScore      = $this->calculateFactualityScore($helpfulData);

        // $authorityScore       = $this->calculateAuthorityScore($helpfulData);
        // $accuracyData         = $this->calculateAccuracyScore($bodyContent);
        // $contentFormatScore   = $this->calculateContentFormatScore($bodyContent);
        $bodyContent = preg_replace('/<title\b[^>]*>.*?<\/title>/is', '', $bodyContent);
        $contentStats         = $this->getContentStats($bodyContent);

        // ========== 4. FINAL OVERALL SCORE ==========
        // $overallScore = round((
        //     $contentHierarchyScore +
        //     $factualityScore +
        //     $infoGain['information_gain_score'] +
        //     $authorityScore +
        //     $accuracyData['accuracy_score'] +
        //     $contentFormatScore
        // ) / 6, 2);

        // ========== 5. RETURN ==========
        return response()->json([
            // 'api_response'       => $result,
            'factuality_score'   => $factualityScore,
            'word_count'         => $contentStats['word_count'],
            'sentence_count'     => $contentStats['sentence_count'],
            'paragraph_count'    => $contentStats['paragraph_count'],
            'heading1_count'           => $contentStats['h1_count'],
            'heading2_count'           => $contentStats['h2_count'],
            'internal_links'     => $contentStats['internal_links'],
            'external_links'     => $contentStats['external_links'],
            'list_count'         => $contentStats['list_count'],
            'table_count'        => $contentStats['table_count'],
            // 'content_hierarchy_score' => $contentHierarchyScore,
            // 'information_gain'        => $infoGain,
            // 'authority_score'         => $authorityScore,
            // 'accuracy_score'          => $accuracyData['accuracy_score'] ?? null,
            // 'content_format_score'    => $contentFormatScore,
            // 'overall_score'           => $overallScore,
        ], $httpcode ?: 200);
    }

}
