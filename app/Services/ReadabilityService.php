<?php

namespace App\Services;

use App\Models\ReadabilityAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReadabilityService
{
    protected $openaiService;

    public function __construct(OpenAiService $openaiService)
    {
        $this->openaiService = $openaiService;
    }

    public function getReadabilityAnalysis($userId, $contentQualityAnalysisId, $url, $keyword)
    {
        // First, check if we already have cached results
        $existing = ReadabilityAnalysis::forUser($userId)
            ->where('content_quality_analysis_id', $contentQualityAnalysisId)
            ->first();

        if ($existing) {
            Log::info('Returning cached readability analysis', [
                'user_id' => $userId,
                'analysis_id' => $contentQualityAnalysisId
            ]);
            
            // Update main analysis table with the score if not already set
            $this->updateMainAnalysisScore($contentQualityAnalysisId, $existing->overall_score);
            
            return $this->formatResponse($existing);
        }

        // If no cached results, perform new analysis
        Log::info('Performing new readability analysis', [
            'user_id' => $userId,
            'url' => $url,
            'keyword' => $keyword
        ]);

        // Fetch article content with sections
        $contentData = $this->fetchArticleContent($url);
        
        if (!$contentData) {
            throw new \Exception('Failed to fetch article content from URL');
        }

        // Analyze readability
        $analysisResult = $this->analyzeReadability($contentData, $keyword);

        // Save to database
        $readabilityAnalysis = ReadabilityAnalysis::create([
            'user_id' => $userId,
            'content_quality_analysis_id' => $contentQualityAnalysisId,
            'url' => $url,
            'keyword' => $keyword,
            'overall_score' => $analysisResult['overall_score'],
            'difficulty_level' => $analysisResult['difficulty_level'],
            'grade_level' => $analysisResult['grade_level'],
            'audience_level' => $analysisResult['audience_level'],
            'readability_sections' => $analysisResult['sections'],
            'raw_analysis_result' => $analysisResult
        ]);

        // Update main analysis table with the calculated score
        $this->updateMainAnalysisScore($contentQualityAnalysisId, $analysisResult['overall_score']);

        return $this->formatResponse($readabilityAnalysis);
    }

    protected function fetchArticleContent($url)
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
            
            // Extract content with sections
            return $this->extractContentSections($html);

        } catch (\Exception $e) {
            Log::error('Error fetching article content for readability analysis', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    protected function extractContentSections($html)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new \DOMXPath($dom);

        // Remove unwanted elements
        $removeElements = $xpath->query('//script | //style | //nav | //header | //footer | //aside');
        foreach ($removeElements as $element) {
            if ($element->parentNode) {
                $element->parentNode->removeChild($element);
            }
        }

        // Get main content
        $main = $xpath->query('//main | //article | //*[@id="content"] | //body')->item(0);
        
        if (!$main) {
            libxml_clear_errors();
            return null;
        }

        // Extract sections with headings
        $sections = [];
        $headings = $xpath->query('.//h1 | .//h2 | .//h3 | .//h4 | .//h5 | .//h6', $main);
        
        foreach ($headings as $index => $heading) {
            $headingText = trim($heading->textContent);
            if (empty($headingText)) continue;

            // Get content after this heading until next heading
            $content = $this->getContentAfterHeading($heading, $xpath);
            
            if (!empty($content)) {
                $sections[] = [
                    'heading' => $headingText,
                    'content' => $content,
                    'level' => (int)substr($heading->nodeName, 1)
                ];
            }
        }

        // If no sections found, use paragraphs
        if (empty($sections)) {
            $paragraphs = $xpath->query('.//p', $main);
            $allContent = '';
            foreach ($paragraphs as $p) {
                $text = trim($p->textContent);
                if (!empty($text)) {
                    $allContent .= $text . ' ';
                }
            }
            
            if (!empty($allContent)) {
                $sections[] = [
                    'heading' => 'Full Content',
                    'content' => trim($allContent),
                    'level' => 1
                ];
            }
        }

        libxml_clear_errors();

        return [
            'sections' => $sections,
            'total_content' => implode(' ', array_column($sections, 'content'))
        ];
    }

    protected function getContentAfterHeading($heading, $xpath)
    {
        $level = (int)substr($heading->nodeName, 1);
        $content = '';

        for ($node = $heading->nextSibling; $node; $node = $node->nextSibling) {
            if ($node->nodeType === XML_ELEMENT_NODE) {
                $nodeName = strtolower($node->nodeName);
                
                // Stop at next heading of same or higher level
                if (preg_match('/^h[1-6]$/', $nodeName)) {
                    $nextLevel = (int)substr($nodeName, 1);
                    if ($nextLevel <= $level) {
                        break;
                    }
                }
                
                // Collect text from content elements
                if (in_array($nodeName, ['p', 'div', 'span', 'li', 'blockquote'])) {
                    $text = trim($node->textContent);
                    if (!empty($text)) {
                        $content .= ' ' . $text;
                    }
                }
            } elseif ($node->nodeType === XML_TEXT_NODE) {
                $text = trim($node->textContent);
                if (!empty($text)) {
                    $content .= ' ' . $text;
                }
            }
            
            if (strlen($content) > 2000) break;
        }

        return trim($content);
    }

    protected function analyzeReadability($contentData, $keyword)
    {
        $sections = [];
        $overallStats = [
            'total_words' => 0,
            'total_sentences' => 0,
            'total_syllables' => 0,
            'flesch_scores' => [],
            'fog_scores' => [],
            'smog_scores' => []
        ];

        // Analyze each section
        foreach ($contentData['sections'] as $section) {
            $sectionAnalysis = $this->analyzeSectionReadability($section['content']);
            $sectionAnalysis['heading'] = $section['heading'];
            
            $sections[] = $sectionAnalysis;
            
            // Accumulate overall stats
            $overallStats['total_words'] += $sectionAnalysis['word_count'];
            $overallStats['total_sentences'] += $sectionAnalysis['sentence_count'];
            $overallStats['total_syllables'] += $sectionAnalysis['syllable_count'];
            $overallStats['flesch_scores'][] = $sectionAnalysis['flesch_score'];
            $overallStats['fog_scores'][] = $sectionAnalysis['fog_index'];
            $overallStats['smog_scores'][] = $sectionAnalysis['smog_index'];
        }

        // Calculate overall readability metrics
        $averageFleschScore = !empty($overallStats['flesch_scores']) 
            ? array_sum($overallStats['flesch_scores']) / count($overallStats['flesch_scores'])
            : 0;

        $averageFogIndex = !empty($overallStats['fog_scores'])
            ? array_sum($overallStats['fog_scores']) / count($overallStats['fog_scores'])
            : 12;

        $averageSmogIndex = !empty($overallStats['smog_scores'])
            ? array_sum($overallStats['smog_scores']) / count($overallStats['smog_scores'])
            : 12;

        // Determine overall readability assessment
        $assessment = $this->getReadabilityAssessment($averageFleschScore, $averageFogIndex, $averageSmogIndex);

        return [
            'overall_score' => $assessment['score'],
            'difficulty_level' => $assessment['difficulty'],
            'grade_level' => $assessment['grade_level'],
            'audience_level' => $assessment['audience_level'],
            'sections' => $sections,
            'overall_stats' => $overallStats,
            'flesch_reading_ease' => round($averageFleschScore, 1),
            'gunning_fog_index' => round($averageFogIndex, 1),
            'smog_index' => round($averageSmogIndex, 1)
        ];
    }

    protected function analyzeSectionReadability($text)
    {
        // Clean text
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // Count words
        $wordCount = str_word_count($text);
        
        // Count sentences
        $sentenceCount = preg_match_all('/[.!?]+/', $text);
        $sentenceCount = max(1, $sentenceCount); // Avoid division by zero
        
        // Count syllables (approximation)
        $syllableCount = $this->countSyllables($text);
        
        // Calculate Flesch Reading Ease
        $fleschScore = 206.835 - (1.015 * ($wordCount / $sentenceCount)) - (84.6 * ($syllableCount / $wordCount));
        $fleschScore = max(0, min(100, $fleschScore));
        
        // Calculate Gunning Fog Index
        $complexWords = $this->countComplexWords($text);
        $fogIndex = 0.4 * (($wordCount / $sentenceCount) + (100 * ($complexWords / $wordCount)));
        
        // Calculate SMOG Index (approximation)
        $smogIndex = 1.043 * sqrt($complexWords * (30 / $sentenceCount)) + 3.1291;
        
        // Determine section difficulty
        $sectionAssessment = $this->getReadabilityAssessment($fleschScore, $fogIndex, $smogIndex);

        return [
            'word_count' => $wordCount,
            'sentence_count' => $sentenceCount,
            'syllable_count' => $syllableCount,
            'complex_words' => $complexWords,
            'flesch_score' => round($fleschScore, 1),
            'fog_index' => round($fogIndex, 1),
            'smog_index' => round($smogIndex, 1),
            'difficulty' => $sectionAssessment['difficulty'],
            'grade_level' => $sectionAssessment['grade_level'],
            'audience_level' => $sectionAssessment['audience_level'],
            'score' => $sectionAssessment['score']
        ];
    }

    protected function countSyllables($text)
    {
        $words = str_word_count($text, 1);
        $totalSyllables = 0;
        
        foreach ($words as $word) {
            $word = strtolower($word);
            $syllables = preg_match_all('/[aeiouy]+/', $word);
            
            // Adjust for silent e
            if (substr($word, -1) === 'e') {
                $syllables = max(1, $syllables - 1);
            }
            
            $totalSyllables += max(1, $syllables);
        }
        
        return $totalSyllables;
    }

    protected function countComplexWords($text)
    {
        $words = str_word_count($text, 1);
        $complexWords = 0;
        
        foreach ($words as $word) {
            if (strlen($word) > 6) { // Simple heuristic: words longer than 6 characters
                $syllables = preg_match_all('/[aeiouy]+/', strtolower($word));
                if ($syllables >= 3) {
                    $complexWords++;
                }
            }
        }
        
        return $complexWords;
    }

    protected function getReadabilityAssessment($fleschScore, $fogIndex, $smogIndex)
    {
        // Primary assessment based on Flesch Reading Ease
        if ($fleschScore >= 90) {
            $difficulty = 'Very Easy';
            $gradeLevel = '5th grade';
            $audienceLevel = 'Elementary School level';
            $score = 90;
        } elseif ($fleschScore >= 80) {
            $difficulty = 'Easy';
            $gradeLevel = '6th grade';
            $audienceLevel = 'Elementary School level';
            $score = 80;
        } elseif ($fleschScore >= 70) {
            $difficulty = 'Fairly Easy';
            $gradeLevel = '7th grade';
            $audienceLevel = 'Middle School level';
            $score = 70;
        } elseif ($fleschScore >= 60) {
            $difficulty = 'Standard';
            $gradeLevel = '8th and 9th grade';
            $audienceLevel = 'High School level';
            $score = 60;
        } elseif ($fleschScore >= 50) {
            $difficulty = 'Fairly Difficult';
            $gradeLevel = '10th to 12th grade';
            $audienceLevel = 'High School level';
            $score = 50;
        } elseif ($fleschScore >= 30) {
            $difficulty = 'Difficult';
            $gradeLevel = '9th and 10th grade';
            $audienceLevel = 'High School level';
            $score = 40;
        } else {
            $difficulty = 'Very Difficult';
            $gradeLevel = 'College level';
            $audienceLevel = 'Graduate level';
            $score = 20;
        }

        // Adjust based on Fog Index
        if ($fogIndex > 17) {
            $difficulty = 'Very Difficult';
            $gradeLevel = 'Graduate level';
            $audienceLevel = 'Graduate level';
            $score = min($score, 25);
        } elseif ($fogIndex > 13) {
            $difficulty = 'Difficult';
            $gradeLevel = 'College level';
            $audienceLevel = 'College level';
            $score = min($score, 45);
        }

        return [
            'score' => $score,
            'difficulty' => $difficulty,
            'grade_level' => $gradeLevel,
            'audience_level' => $audienceLevel
        ];
    }

    protected function formatResponse($readabilityAnalysis)
    {
        return [
            'overall_score' => $readabilityAnalysis->overall_score,
            'difficulty_level' => $readabilityAnalysis->difficulty_level,
            'grade_level' => $readabilityAnalysis->grade_level,
            'audience_level' => $readabilityAnalysis->audience_level,
            'sections' => $readabilityAnalysis->readability_sections ?? []
        ];
    }

    /**
     * Update the main ContentQualityAnalysis table with the readability score
     */
    protected function updateMainAnalysisScore($contentQualityAnalysisId, $score)
    {
        try {
            $mainAnalysis = \App\Models\ContentQualityAnalysis::find($contentQualityAnalysisId);
            if ($mainAnalysis && $score !== null) {
                // Update if current score is null or different from calculated score
                if ($mainAnalysis->readability === null || $mainAnalysis->readability != $score) {
                    $mainAnalysis->update(['readability' => $score]);
                    Log::info('Updated main analysis with readability score', [
                        'analysis_id' => $contentQualityAnalysisId,
                        'old_score' => $mainAnalysis->readability,
                        'new_score' => $score
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to update main analysis with readability score', [
                'analysis_id' => $contentQualityAnalysisId,
                'error' => $e->getMessage()
            ]);
        }
    }
}
