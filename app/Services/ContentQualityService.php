<?php
// filepath: d:\laragon-8.2.3\www\myaio\app\Services\ContentQualityService.php

namespace App\Services;

use App\Models\ContentQualityAnalysis;
use Illuminate\Support\Facades\Log;
use Exception;

class ContentQualityService
{
    protected $dataForSeoService;
    protected $seoReviewToolsService;
    protected $openAiService;

    public function __construct(
        DataForSeoService $dataForSeoService,
        SeoReviewToolsService $seoReviewToolsService,
        OpenAiService $openAiService
    ) {
        $this->dataForSeoService = $dataForSeoService;
        $this->seoReviewToolsService = $seoReviewToolsService;
        $this->openAiService = $openAiService;
    }

    /**
     * Analyze content quality for given URL and keyword
     */
    public function analyzeContent($userId, $keyword, $url, $countryCode = 'US', $language = 'en')
    {
        // Create analysis record
        $analysis = ContentQualityAnalysis::create([
            'user_id' => $userId,
            'keyword' => $keyword,
            'url' => $url,
            'country_code' => $countryCode,
            'language' => $language,
            'analysis_status' => 'pending'
        ]);

        try {
            Log::info('Starting content quality analysis', [
                'analysis_id' => $analysis->id,
                'keyword' => $keyword,
                'url' => $url,
                'country_code' => $countryCode
            ]);

            // Step 1: Get page content and basic metrics from DataForSEO
            $dataForSeoResponse = $this->dataForSeoService->analyzePage($url, $keyword, $countryCode);
            $analysis->update(['dataforseo_response' => $dataForSeoResponse]);

            // Check if the content status is not ok and log a notice
            if (($dataForSeoResponse['content_status'] ?? '') !== 'ok') {
                Log::notice('ContentQuality: Proceeding with non-ideal content source', [
                    'status' => $dataForSeoResponse['content_status'] ?? 'unknown',
                    'extraction_source' => $dataForSeoResponse['extraction_source'] ?? 'unknown',
                    'has_raw_text' => isset($dataForSeoResponse['raw_extracted_text'])
                ]);
            }

            // Step 2: Get SEO metrics from SEO Review Tools
            $seoResponse = $this->seoReviewToolsService->analyzePage($url, $keyword);
            $analysis->update(['seo_review_tools_response' => $seoResponse]);

            // Step 3: Use OpenAI to analyze content quality
            $openAiResponse = $this->openAiService->analyzeContentQuality($url, $keyword, $dataForSeoResponse, $seoResponse);
            $analysis->update(['openai_response' => $openAiResponse]);

            // Step 4: Calculate final scores
            $scores = $this->calculateScores($dataForSeoResponse, $seoResponse, $openAiResponse);

            // Update analysis with scores
            $analysis->update([
                'overall_score' => $scores['overall_score'],
                'content_clarity' => $scores['content_clarity'],
                'factuality' => $scores['factuality'],
                'human_effort' => $scores['human_effort'],
                'info_gain' => $scores['info_gain'],
                'content_freshness' => $scores['content_freshness'],
                'user_intent' => $scores['user_intent'],
                'entity_score' => $scores['entity_score'],
                'context_flow' => $scores['context_flow'],
                'numerical_score' => $scores['numerical_score'],
                'query_relevance' => $scores['query_relevance'],
                'readability' => $scores['readability'],
                'analysis_status' => 'completed',
                'analyzed_at' => now()
            ]);

            Log::info('Content quality analysis completed successfully', [
                'analysis_id' => $analysis->id,
                'scores' => $scores
            ]);

            return $analysis->fresh();

        } catch (Exception $e) {
            Log::error('Content quality analysis failed', [
                'analysis_id' => $analysis->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $analysis->update([
                'analysis_status' => 'failed',
                'error_message' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Calculate quality scores based on API responses
     */
    private function calculateScores($dataForSeoData, $seoData, $openAiData)
    {
        // Initialize scores - use null for missing data
        $scores = [
            'overall_score' => null,
            'content_clarity' => null,
            'factuality' => null,
            'human_effort' => null,
            'info_gain' => null,
            'content_freshness' => null,
            'user_intent' => null,
            'entity_score' => null,
            'context_flow' => null,
            'numerical_score' => null,
            'query_relevance' => null,
            'readability' => null
        ];

        try {
            // Content Clarity (from OpenAI analysis)
            $scores['content_clarity'] = $this->calculateContentClarity($openAiData);
            
            // Factuality (from OpenAI analysis)
            $scores['factuality'] = $this->calculateFactuality($openAiData);
            
            // Human Effort (from OpenAI analysis)
            $scores['human_effort'] = $this->calculateHumanEffort($openAiData);
            
            // Info Gain (from content depth analysis)
            $scores['info_gain'] = $this->calculateInfoGain($dataForSeoData, $openAiData);
            
            // Content Freshness (from DataForSEO)
            $scores['content_freshness'] = $this->calculateContentFreshness($dataForSeoData);
            
            // User Intent (from keyword analysis)
            $scores['user_intent'] = $this->calculateUserIntent($dataForSeoData, $openAiData);
            
            // Entity Score (from DataForSEO entities)
            $scores['entity_score'] = $this->calculateEntityScore($dataForSeoData);
            
            // Context Flow (from OpenAI analysis)
            $scores['context_flow'] = $this->calculateContextFlow($openAiData);
            
            // Numerical Score (from data density)
            $scores['numerical_score'] = $this->calculateNumericalScore($openAiData);
            
            // Query Relevance (from keyword matching)
            $scores['query_relevance'] = $this->calculateQueryRelevance($dataForSeoData, $openAiData);
            
            // Readability (from text analysis)
            $scores['readability'] = $this->calculateReadability($dataForSeoData, $seoData);

            // Calculate overall score (weighted average)
            $scores['overall_score'] = $this->calculateOverallScore($scores);

        } catch (Exception $e) {
            Log::error('Error calculating scores', ['error' => $e->getMessage()]);
            // Return scores with null values for missing data
        }

        return $scores;
    }

    private function calculateContentClarity($openAiData)
    {
        // Extract clarity score from OpenAI response
        if (isset($openAiData['analysis']['clarity_score'])) {
            return min(100, max(0, $openAiData['analysis']['clarity_score']));
        }
        
        // Try alternative paths in OpenAI response
        if (isset($openAiData['content_clarity_score'])) {
            return min(100, max(0, $openAiData['content_clarity_score']));
        }
        
        if (isset($openAiData['clarity_analysis']['score'])) {
            return min(100, max(0, $openAiData['clarity_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateFactuality($openAiData)
    {
        // Extract factuality score from OpenAI response
        if (isset($openAiData['analysis']['factuality_score'])) {
            return min(100, max(0, $openAiData['analysis']['factuality_score']));
        }
        
        // Try alternative paths in OpenAI response
        if (isset($openAiData['factuality_score'])) {
            return min(100, max(0, $openAiData['factuality_score']));
        }
        
        if (isset($openAiData['factuality_analysis']['score'])) {
            return min(100, max(0, $openAiData['factuality_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateHumanEffort($openAiData)
    {
        // Extract human effort score from OpenAI response
        if (isset($openAiData['analysis']['human_effort_score'])) {
            return min(100, max(0, $openAiData['analysis']['human_effort_score']));
        }
        
        // Try alternative paths in OpenAI response
        if (isset($openAiData['human_effort_score'])) {
            return min(100, max(0, $openAiData['human_effort_score']));
        }
        
        if (isset($openAiData['human_effort_analysis']['score'])) {
            return min(100, max(0, $openAiData['human_effort_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateInfoGain($dataForSeoData, $openAiData)
    {
        // Try OpenAI analysis first (most accurate)
        if (isset($openAiData['analysis']['info_gain_score'])) {
            return min(100, max(0, $openAiData['analysis']['info_gain_score']));
        }
        
        if (isset($openAiData['info_gain_score'])) {
            return min(100, max(0, $openAiData['info_gain_score']));
        }
        
        // Fallback to DataForSEO content analysis
        $hasValidData = false;
        $score = 0;
        
        $wordCount = 0;
        if (($dataForSeoData['extraction_source'] ?? '') === 'direct_scrape' && !empty($dataForSeoData['raw_extracted_text'])) {
            $wordCount = str_word_count($dataForSeoData['raw_extracted_text']);
            $hasValidData = true;
        } elseif (isset($dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['word_count'])) {
            $wordCount = $dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['word_count'];
            $hasValidData = true;
        } elseif (isset($dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['word_count'])) {
            $wordCount = $dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['word_count'];
            $hasValidData = true;
        } elseif (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['word_count'])) {
            $wordCount = $dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['word_count'];
            $hasValidData = true;
        } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['content']['word_count'])) {
            $wordCount = $dataForSeoData['page_insights']['result'][0]['items'][0]['content']['word_count'];
            $hasValidData = true;
        }
        
        if ($hasValidData) {
            // Calculate score based on content depth
            $score = 30; // Base score for having content
            if ($wordCount > 3000) $score += 30;
            elseif ($wordCount > 2000) $score += 25;
            elseif ($wordCount > 1000) $score += 20;
            elseif ($wordCount > 500) $score += 15;
            
            // Check for content quality indicators
            $flesch = null;
            if (isset($dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
                $flesch = $dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'];
            } elseif (isset($dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
                $flesch = $dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['flesch_reading_ease'];
            } elseif (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
                $flesch = $dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'];
            } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
                $flesch = $dataForSeoData['page_insights']['result'][0]['items'][0]['content']['flesch_reading_ease'];
            }
            
            if ($flesch && $flesch > 60) {
                $score += 10; // Good readability
            }
        }
        
        return $hasValidData ? min(100, max(0, $score)) : null;
    }

    private function calculateContentFreshness($dataForSeoData)
    {
        // Calculate based on last modified date from DataForSEO
        // Try the correct DataForSEO API response structure
        $lastModified = null;
        
        // Log the structure for debugging
        Log::info('ContentFreshness: Checking DataForSEO structure', [
            'has_page_insights' => isset($dataForSeoData['page_insights']),
            'page_insights_keys' => isset($dataForSeoData['page_insights']) ? array_keys($dataForSeoData['page_insights']) : [],
            'has_tasks' => isset($dataForSeoData['page_insights']['tasks']),
            'has_result' => isset($dataForSeoData['page_insights']['result']),
        ]);
        
        // Check page_insights for last_modified data
        if (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['last_modified']['header'])) {
            $lastModified = strtotime($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['last_modified']['header']);
            Log::info('ContentFreshness: Found last_modified in tasks path');
        } elseif (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['last_modified']['meta'])) {
            $lastModified = strtotime($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['last_modified']['meta']);
            Log::info('ContentFreshness: Found last_modified meta in tasks path');
        } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['last_modified']['header'])) {
            $lastModified = strtotime($dataForSeoData['page_insights']['result'][0]['items'][0]['last_modified']['header']);
            Log::info('ContentFreshness: Found last_modified in result path');
        } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['last_modified']['meta'])) {
            $lastModified = strtotime($dataForSeoData['page_insights']['result'][0]['items'][0]['last_modified']['meta']);
            Log::info('ContentFreshness: Found last_modified meta in result path');
        }
        
        if ($lastModified) {
            $daysSince = (time() - $lastModified) / (60 * 60 * 24);
            Log::info('ContentFreshness: Calculated days since modification', ['days' => $daysSince]);
            
            if ($daysSince < 7) return 95;   // Very fresh
            elseif ($daysSince < 30) return 85;  // Fresh
            elseif ($daysSince < 90) return 70;  // Moderately fresh
            elseif ($daysSince < 180) return 50; // Somewhat stale
            elseif ($daysSince < 365) return 30; // Stale
            else return 10; // Very stale
        }
        
        Log::warning('ContentFreshness: No last_modified data found in DataForSEO response');
        return null; // No fallback data - only real API responses
    }

    private function calculateUserIntent($dataForSeoData, $openAiData)
    {
        // Try OpenAI analysis first (most accurate)
        if (isset($openAiData['analysis']['user_intent_score'])) {
            return min(100, max(0, $openAiData['analysis']['user_intent_score']));
        }
        
        if (isset($openAiData['user_intent_score'])) {
            return min(100, max(0, $openAiData['user_intent_score']));
        }
        
        if (isset($openAiData['user_intent_analysis']['score'])) {
            return min(100, max(0, $openAiData['user_intent_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateEntityScore($dataForSeoData)
    {
        // Calculate based on entity recognition and relevance from DataForSEO
        $entities = [];
        
        // Log the structure for debugging
        Log::info('EntityScore: Checking DataForSEO structure', [
            'has_content_analysis' => isset($dataForSeoData['content_analysis']),
            'has_page_insights' => isset($dataForSeoData['page_insights']),
            'content_analysis_keys' => isset($dataForSeoData['content_analysis']) ? array_keys($dataForSeoData['content_analysis']) : [],
        ]);
        
        // Try different paths for entities in DataForSEO response
        if (isset($dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['entities'])) {
            $entities = $dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['entities'];
            Log::info('EntityScore: Found entities in content_analysis tasks path');
        } elseif (isset($dataForSeoData['content_analysis']['result'][0]['items'][0]['entities'])) {
            $entities = $dataForSeoData['content_analysis']['result'][0]['items'][0]['entities'];
            Log::info('EntityScore: Found entities in content_analysis result path');
        } elseif (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['entities'])) {
            $entities = $dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['entities'];
            Log::info('EntityScore: Found entities in page_insights tasks path');
        } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['entities'])) {
            $entities = $dataForSeoData['page_insights']['result'][0]['items'][0]['entities'];
            Log::info('EntityScore: Found entities in page_insights result path');
        }
        
        if (!empty($entities) && is_array($entities)) {
            $entityCount = count($entities);
            Log::info('EntityScore: Found entities', ['count' => $entityCount]);
            
            $score = 20; // Base score for having entities
            
            // Score based on entity count
            if ($entityCount > 20) $score += 50;
            elseif ($entityCount > 15) $score += 45;
            elseif ($entityCount > 10) $score += 40;
            elseif ($entityCount > 5) $score += 30;
            else $score += 20;
            
            // Check for high-quality entities (with confidence scores)
            $highQualityEntities = 0;
            foreach ($entities as $entity) {
                if (isset($entity['confidence']) && $entity['confidence'] > 0.7) {
                    $highQualityEntities++;
                }
            }
            
            if ($highQualityEntities > 0) {
                $score += min(20, $highQualityEntities * 2);
            }
            
            Log::info('EntityScore: Calculated score', ['score' => $score, 'high_quality_entities' => $highQualityEntities]);
            return min(100, $score);
        }
        
        Log::warning('EntityScore: No entities found in DataForSEO response');
        return null; // No fallback data - only real API responses
    }

    private function calculateContextFlow($openAiData)
    {
        // Try OpenAI analysis first (most accurate)
        if (isset($openAiData['analysis']['context_flow_score'])) {
            return min(100, max(0, $openAiData['analysis']['context_flow_score']));
        }
        
        if (isset($openAiData['context_flow_score'])) {
            return min(100, max(0, $openAiData['context_flow_score']));
        }
        
        if (isset($openAiData['context_flow_analysis']['score'])) {
            return min(100, max(0, $openAiData['context_flow_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateNumericalScore($openAiData)
    {
        // Try OpenAI analysis first (most accurate)
        if (isset($openAiData['analysis']['numerical_score'])) {
            return min(100, max(0, $openAiData['analysis']['numerical_score']));
        }
        
        if (isset($openAiData['numerical_score'])) {
            return min(100, max(0, $openAiData['numerical_score']));
        }
        
        if (isset($openAiData['numerical_analysis']['score'])) {
            return min(100, max(0, $openAiData['numerical_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateQueryRelevance($dataForSeoData, $openAiData)
    {
        // Try OpenAI analysis first (most accurate)
        if (isset($openAiData['analysis']['query_relevance_score'])) {
            return min(100, max(0, $openAiData['analysis']['query_relevance_score']));
        }
        
        if (isset($openAiData['query_relevance_score'])) {
            return min(100, max(0, $openAiData['query_relevance_score']));
        }
        
        if (isset($openAiData['query_relevance_analysis']['score'])) {
            return min(100, max(0, $openAiData['query_relevance_analysis']['score']));
        }
        
        return null; // No fallback data - only real API responses
    }

    private function calculateReadability($dataForSeoData, $seoData)
    {
        // Calculate readability based on various metrics from multiple sources
        $scores = [];
        
        // Log the structure for debugging
        Log::info('Readability: Checking DataForSEO structure', [
            'has_content_analysis' => isset($dataForSeoData['content_analysis']),
            'has_page_insights' => isset($dataForSeoData['page_insights']),
            'content_analysis_keys' => isset($dataForSeoData['content_analysis']) ? array_keys($dataForSeoData['content_analysis']) : [],
        ]);
        
        // From DataForSEO flesch reading score - try different paths
        $flesch = null;
        if (isset($dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
            $flesch = $dataForSeoData['content_analysis']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'];
            Log::info('Readability: Found Flesch score in content_analysis tasks path', ['score' => $flesch]);
        } elseif (isset($dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
            $flesch = $dataForSeoData['content_analysis']['result'][0]['items'][0]['content']['flesch_reading_ease'];
            Log::info('Readability: Found Flesch score in content_analysis result path', ['score' => $flesch]);
        } elseif (isset($dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
            $flesch = $dataForSeoData['page_insights']['tasks'][0]['result'][0]['items'][0]['content']['flesch_reading_ease'];
            Log::info('Readability: Found Flesch score in page_insights tasks path', ['score' => $flesch]);
        } elseif (isset($dataForSeoData['page_insights']['result'][0]['items'][0]['content']['flesch_reading_ease'])) {
            $flesch = $dataForSeoData['page_insights']['result'][0]['items'][0]['content']['flesch_reading_ease'];
            Log::info('Readability: Found Flesch score in page_insights result path', ['score' => $flesch]);
        }
        
        if ($flesch && is_numeric($flesch)) {
            $scores[] = min(100, max(0, $flesch));
        }
        
        // From SEO Review Tools readability - try different paths
        Log::info('Readability: Checking SEO Review Tools structure', [
            'has_readability' => isset($seoData['readability']),
            'seo_data_keys' => array_keys($seoData ?? []),
        ]);
        
        if (isset($seoData['readability']['readability_score']) && is_numeric($seoData['readability']['readability_score'])) {
            $scores[] = min(100, max(0, $seoData['readability']['readability_score']));
            Log::info('Readability: Found SEO Review Tools score', ['score' => $seoData['readability']['readability_score']]);
        } elseif (isset($seoData['readability']['data']['readability_score']) && is_numeric($seoData['readability']['data']['readability_score'])) {
            $scores[] = min(100, max(0, $seoData['readability']['data']['readability_score']));
            Log::info('Readability: Found SEO Review Tools score in data path', ['score' => $seoData['readability']['data']['readability_score']]);
        } elseif (isset($seoData['readability_score']) && is_numeric($seoData['readability_score'])) {
            $scores[] = min(100, max(0, $seoData['readability_score']));
            Log::info('Readability: Found SEO Review Tools score in root', ['score' => $seoData['readability_score']]);
        }
        
        // Calculate average if we have multiple scores
        if (!empty($scores)) {
            $averageScore = array_sum($scores) / count($scores);
            Log::info('Readability: Calculated average score', ['scores' => $scores, 'average' => $averageScore]);
            return round($averageScore);
        }
        
        Log::warning('Readability: No readability scores found in API responses');
        return null; // No fallback data - only real API responses
    }

    private function calculateOverallScore($scores)
    {
        // Weighted average of all scores - only calculate if we have actual data
        $weights = [
            'content_clarity' => 0.15,
            'factuality' => 0.15,
            'human_effort' => 0.10,
            'info_gain' => 0.10,
            'content_freshness' => 0.05,
            'user_intent' => 0.15,
            'entity_score' => 0.05,
            'context_flow' => 0.10,
            'numerical_score' => 0.05,
            'query_relevance' => 0.15,
            'readability' => 0.10
        ];

        $weightedSum = 0;
        $totalWeight = 0;

        foreach ($weights as $metric => $weight) {
            if (isset($scores[$metric]) && $scores[$metric] !== null && $scores[$metric] > 0) {
                $weightedSum += $scores[$metric] * $weight;
                $totalWeight += $weight;
            }
        }

        return $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : null;
    }
}