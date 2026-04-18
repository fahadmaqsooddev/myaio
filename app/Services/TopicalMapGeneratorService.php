<?php

namespace App\Services;

use App\Models\TopicalMap;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TopicalMapGeneratorService
{
    private $openaiApiKey;

    public function __construct()
    {
        $this->openaiApiKey = config('services.openai.api_key');
    }

    public function generateTopicalMapStructure(TopicalMap $topicalMap): array
    {
        try {
            // Load folder with AI settings
            $topicalMap->load('folder');
            $folderSettings = $topicalMap->folder ? $topicalMap->folder->toArray() : [];
            
            // Analyze pillar page URL if provided
            $pillarPageContent = null;
            $pillarPageContext = '';
            
            if (!empty($topicalMap->pillar_page_url)) {
                $pillarPageContent = $this->analyzePillarPage($topicalMap->pillar_page_url);
                
                if ($pillarPageContent) {
                    $pillarPageContext = "\n\nPillar Page Context:\nURL: {$topicalMap->pillar_page_url}\nContent Summary: {$pillarPageContent['summary']}\nMain Topics: " . implode(', ', $pillarPageContent['main_topics']) . "\nTarget Audience: {$pillarPageContent['target_audience']}\n";
                }
            }

            // Generate clusters with folder AI settings
            $clusters = $this->generateClusters($topicalMap, $pillarPageContext, $folderSettings);
            
            // Generate questions cluster with folder AI settings
            $questions = $this->generateQuestions($topicalMap, $pillarPageContext, $folderSettings);
            
            // If either clusters or questions failed to generate, throw an exception
            if ($clusters === null) {
                throw new \Exception('Failed to generate clusters from AI response');
            }
            
            if ($questions === null) {
                throw new \Exception('Failed to generate questions from AI response');
            }
            
            return [
                'clusters' => $clusters,
                'questions' => $questions,
                'pillar_page_analysis' => $pillarPageContent,
                'metadata' => [
                    'generated_at' => now()->toISOString(),
                    'seed_keyword' => $topicalMap->target_keyword,
                    'pillar_page_url' => $topicalMap->pillar_page_url,
                    'language' => $topicalMap->language,
                    'cluster_count' => count($clusters),
                    'has_pillar_context' => !empty($pillarPageContent)
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Error generating topical map structure', [
                'topical_map_id' => $topicalMap->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    private function analyzePillarPage(string $url): ?array
    {
        try {
            // Fetch the page content
            $response = Http::timeout(30)->get($url);
            
            if (!$response->successful()) {
                Log::warning('Failed to fetch pillar page', ['url' => $url, 'status' => $response->status()]);
                return null;
            }

            $html = $response->body();
            
            // Extract text content (basic HTML parsing)
            $text = strip_tags($html);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim(substr($text, 0, 3000)); // Limit to first 3000 characters

            if (empty($text)) {
                return null;
            }

            // Use OpenAI to analyze the pillar page content
            $analysisPrompt = "Analyze this web page content and provide a structured analysis:\n\n" .
                "Content: {$text}\n\n" .
                "Please provide:\n" .
                "1. A brief summary (2-3 sentences)\n" .
                "2. Main topics covered (list 5-8 key topics)\n" .
                "3. Target audience\n" .
                "4. Content type (guide, tutorial, overview, etc.)\n" .
                "5. Key themes and subtopics\n\n" .
                "Format your response as JSON with keys: summary, main_topics, target_audience, content_type, key_themes";

            $analysisResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->openaiApiKey,
                'Content-Type' => 'application/json'
            ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a content analyst. Analyze web page content and provide structured insights in JSON format.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $analysisPrompt
                    ]
                ],
                'max_tokens' => 800,
                'temperature' => 0.3
            ]);

            if ($analysisResponse->successful()) {
                $analysisData = $analysisResponse->json();
                $content = $analysisData['choices'][0]['message']['content'] ?? '';
                
                // Try to parse JSON response
                $analysis = json_decode($content, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $analysis;
                }
            }

            // Return null if API fails or response is invalid
            Log::warning('Failed to analyze pillar page content', [
                'url' => $url,
                'response_status' => $analysisResponse->status(),
                'content' => $content ?? 'No content received'
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Error analyzing pillar page', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    private function generateClusters(TopicalMap $topicalMap, string $pillarPageContext, array $folderSettings = []): ?array
    {
        $prompt = $this->buildClusterPrompt($topicalMap, $pillarPageContext, $folderSettings);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiApiKey,
            'Content-Type' => 'application/json'
        ])->timeout(90)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4.1',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert SEO content strategist. You must follow the exact count requirements provided. Count carefully before responding.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 3000,
            'temperature' => 0.7
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            
            // Parse the JSON response
            $clusters = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($clusters['clusters'])) {
                return $clusters['clusters'];
            }
        }

        // Return null if API fails or response is invalid
        Log::warning('Failed to generate clusters from AI response', [
            'topical_map_id' => $topicalMap->id,
            'response_status' => $response->status(),
            'content' => $content ?? 'No content received'
        ]);
        return null;
    }
    private function buildClusterPrompt(TopicalMap $topicalMap, string $pillarPageContext, array $folderSettings = []): string
    {
        $basePrompt = "Create a comprehensive topical map for the seed keyword: \"{$topicalMap->target_keyword}\"";
        
        if (!empty($pillarPageContext)) {
            $basePrompt .= $pillarPageContext;
            $basePrompt .= "\nIMPORTANT: The generated content clusters and topics must be directly relevant to and consistent with the pillar page content above. Use the pillar page's topics, themes, and target audience to inform your topic selection.";
        }

        // Add folder AI writing settings context
        if (!empty($folderSettings)) {
            $basePrompt .= "\n\nAI Writing Settings Context:\n";
            
            if (!empty($folderSettings['website_purpose'])) {
                $basePrompt .= "Website Purpose: {$folderSettings['website_purpose']}\n";
            }
            if (!empty($folderSettings['niche'])) {
                $basePrompt .= "Niche: {$folderSettings['niche']}\n";
            }
            if (!empty($folderSettings['default_audience'])) {
                $basePrompt .= "Target Audience: {$folderSettings['default_audience']}\n";
            }
            if (!empty($folderSettings['search_intent'])) {
                $searchIntent = is_array($folderSettings['search_intent']) ? implode(', ', $folderSettings['search_intent']) : $folderSettings['search_intent'];
                $basePrompt .= "Search Intent Focus: {$searchIntent}\n";
            }
            if (!empty($folderSettings['business_intent'])) {
                $basePrompt .= "Business Intent: {$folderSettings['business_intent']}\n";
            }
          
            if (!empty($folderSettings['language'])) {
                $basePrompt .= "Content Language: {$folderSettings['language']}\n";
            }
            if (!empty($folderSettings['voice'])) {
                $basePrompt .= "Content Voice: {$folderSettings['voice']}\n";
            }
            if (!empty($folderSettings['content_length'])) {
                $basePrompt .= "Content Length Preference: {$folderSettings['content_length']}\n";
            }
            if (!empty($folderSettings['writing_style'])) {
                $basePrompt .= "Writing Style: {$folderSettings['writing_style']}\n";
            }
            
            // Add company/business information context
            if (!empty($folderSettings['company_info'])) {
                $companyInfo = $folderSettings['company_info'];
                $basePrompt .= "\nBusiness Information Context:\n";
                
                if (!empty($companyInfo['company_name'])) {
                    $basePrompt .= "Business Name: {$companyInfo['company_name']}\n";
                }
                if (!empty($companyInfo['website'])) {
                    $basePrompt .= "Business Website: {$companyInfo['website']}\n";
                }
                if (!empty($companyInfo['address'])) {
                    $basePrompt .= "Business Address: {$companyInfo['address']}\n";
                }
                if (!empty($companyInfo['company_email'])) {
                    $basePrompt .= "Business Email: {$companyInfo['company_email']}\n";
                }
                if (!empty($companyInfo['company_phone'])) {
                    $basePrompt .= "Business Phone: {$companyInfo['company_phone']}\n";
                }
                if (!empty($companyInfo['contact_name'])) {
                    $basePrompt .= "Contact Name: {$companyInfo['contact_name']}\n";
                }
                if (!empty($companyInfo['contact_email'])) {
                    $basePrompt .= "Contact Email: {$companyInfo['contact_email']}\n";
                }
                if (!empty($companyInfo['contact_phone'])) {
                    $basePrompt .= "Contact Phone: {$companyInfo['contact_phone']}\n";
                }
                
                $basePrompt .= "\nIMPORTANT: Use this business information to create content that is relevant to this specific business. The content clusters and topics should be tailored to this business's industry, location, and target market.";
            }
            
            $basePrompt .= "\nIMPORTANT: Generate content clusters and topics that align with these AI writing settings. The content should be appropriate for the specified target audience, match the writing style and voice, and support the business intent and website purpose.";
        }

        $basePrompt .= "\n\nSTRICT REQUIREMENTS - COUNT CAREFULLY:\n";
        $basePrompt .= "- Generate EXACTLY {$topicalMap->cluster_count} topic clusters (no more, no less)\n";
        $basePrompt .= "- Each cluster must contain EXACTLY {$topicalMap->long_tail_count} long-tail keywords (no more, no less)\n";
        $basePrompt .= "- Each long-tail keyword must have EXACTLY {$topicalMap->title_count} content titles (no more, no less)\n";
        $basePrompt .= "- CRITICAL: Count each section before responding to ensure exact numbers\n";

        if (!empty($pillarPageContext)) {
            $basePrompt .= "\nEnsure that:\n";
            $basePrompt .= "- Topics complement and support the pillar page content\n";
            $basePrompt .= "- Content titles could realistically link back to the pillar page\n";
            $basePrompt .= "- The topical clusters expand on themes mentioned in the pillar page\n";
            $basePrompt .= "- The content would be valuable for the same target audience\n";
        }

        $basePrompt .= "\n\nIMPORTANT FORMATTING RULES:
                        - All long-tail keywords must have proper capitalization (first letter of each word capitalized)
                        - Example: 'How to automate lead generation', 'Best lead generation software'
                        - Do NOT use all lowercase keywords
                        
                        Structure your response as JSON in this exact format:
                        {
                        \"clusters\": [
                            {
                            \"name\": \"Cluster Name\",
                            \"description\": \"Brief description of the cluster's focus\",
                            \"long_tails\": [
                                {
                                \"keyword\": \"Specific Long-Tail Keyword\",
                                \"search_intent\": \"informational/commercial/navigational\",
                                \"titles\": [
                                    \"Content Title 1\",
                                    \"Content Title 2\"
                                ]
                                }
                            ]
                            }
                        ]
                        }

                        FINAL VALIDATION CHECKLIST - Verify before responding:
                        ✓ Total clusters: {$topicalMap->cluster_count}
                        ✓ Long-tails per cluster: {$topicalMap->long_tail_count}  
                        ✓ Titles per long-tail: {$topicalMap->title_count}
                        ✓ Total long-tails across all clusters: " . ($topicalMap->cluster_count * $topicalMap->long_tail_count) . "
                        ✓ Total titles across all long-tails: " . ($topicalMap->cluster_count * $topicalMap->long_tail_count * $topicalMap->title_count) . "

                        Focus on creating semantically related clusters that would support a comprehensive content strategy" . (!empty($pillarPageContext) ? " aligned with the pillar page" : "") . ".";

        return $basePrompt;
    }

    private function generateQuestions(TopicalMap $topicalMap, string $pillarPageContext, array $folderSettings = []): ?array
    {
        $prompt = "Generate question-based content ideas for the keyword: \"{$topicalMap->target_keyword}\"";
        
        if (!empty($pillarPageContext)) {
            $prompt .= $pillarPageContext;
            $prompt .= "\nGenerate questions that are relevant to the pillar page content and would naturally lead readers to the pillar page for more comprehensive information.";
        }

        // Add folder AI writing settings context to questions
        if (!empty($folderSettings)) {
            $prompt .= "\n\nAI Writing Settings Context:\n";
            
            if (!empty($folderSettings['default_audience'])) {
                $prompt .= "Target Audience: {$folderSettings['default_audience']}\n";
            }
            if (!empty($folderSettings['niche'])) {
                $prompt .= "Niche: {$folderSettings['niche']}\n";
            }
            if (!empty($folderSettings['website_purpose'])) {
                $prompt .= "Website Purpose: {$folderSettings['website_purpose']}\n";
            }
            if (!empty($folderSettings['business_intent'])) {
                $prompt .= "Business Intent: {$folderSettings['business_intent']}\n";
            }
            if (!empty($folderSettings['voice'])) {
                $prompt .= "Content Voice: {$folderSettings['voice']}\n";
            }
            
            // Add company/business information context to questions
            if (!empty($folderSettings['company_info'])) {
                $companyInfo = $folderSettings['company_info'];
                $prompt .= "\nBusiness Information Context:\n";
                
                if (!empty($companyInfo['company_name'])) {
                    $prompt .= "Business Name: {$companyInfo['company_name']}\n";
                }
                if (!empty($companyInfo['website'])) {
                    $prompt .= "Business Website: {$companyInfo['website']}\n";
                }
                if (!empty($companyInfo['address'])) {
                    $prompt .= "Business Address: {$companyInfo['address']}\n";
                }
                if (!empty($companyInfo['company_email'])) {
                    $prompt .= "Business Email: {$companyInfo['company_email']}\n";
                }
                if (!empty($companyInfo['company_phone'])) {
                    $prompt .= "Business Phone: {$companyInfo['company_phone']}\n";
                }
                if (!empty($companyInfo['contact_name'])) {
                    $prompt .= "Contact Name: {$companyInfo['contact_name']}\n";
                }
                if (!empty($companyInfo['contact_email'])) {
                    $prompt .= "Contact Email: {$companyInfo['contact_email']}\n";
                }
                if (!empty($companyInfo['contact_phone'])) {
                    $prompt .= "Contact Phone: {$companyInfo['contact_phone']}\n";
                }
                
                $prompt .= "\nGenerate questions that would be relevant to this specific business and its target market. Consider the business's industry, location, and services when creating questions.";
            }
            
            $prompt .= "\nGenerate questions that would be relevant and valuable to this specific target audience and align with the business intent and website purpose.";
        }
        
        // Calculate how many questions to generate (use long_tail_count for consistency)
        $questionCount = $topicalMap->long_tail_count;
        
        $prompt .= "\n\nSTRICT REQUIREMENTS - COUNT CAREFULLY:\n";
        $prompt .= "- Generate EXACTLY {$questionCount} question-based long-tail keywords (no more, no less)\n";
        $prompt .= "- Each question keyword must have EXACTLY {$topicalMap->title_count} content titles (no more, no less)\n";
        $prompt .= "- These should be FAQ-style queries that people commonly search for\n";
        $prompt .= "- CRITICAL: Count each section before responding to ensure exact numbers\n";

        $prompt .= "\n\nIMPORTANT FORMATTING RULES:
                    - All question keywords must have proper capitalization (first letter of each word capitalized)
                    - Example: 'What Is Lead Generation', 'How To Generate Leads'
                    - Do NOT use all lowercase keywords
                    
                    Format as JSON:
                    {
                    \"long_tails\": [
                        {
                        \"keyword\": \"Question-Based Keyword\",
                        \"search_intent\": \"informational\",
                        \"titles\": [
                            \"Answer Title 1\",
                            \"Answer Title 2\"
                        ]
                        }
                    ]
                    }

                    FINAL VALIDATION CHECKLIST - Verify before responding:
                    ✓ Total question keywords: {$questionCount}
                    ✓ Titles per question: {$topicalMap->title_count}
                    ✓ Total titles across all questions: " . ($questionCount * $topicalMap->title_count);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiApiKey,
            'Content-Type' => 'application/json'
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4.1',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an SEO expert specializing in question-based content that supports pillar page strategies. You must follow the exact count requirements provided. Count carefully before responding.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 1500,
            'temperature' => 0.6
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            
            $questions = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($questions['long_tails'])) {
                // Ensure every keyword ends with "?"
                foreach ($questions['long_tails'] as &$q) {
                    if (isset($q['keyword']) && !preg_match('/\?\s*$/', $q['keyword'])) {
                        $q['keyword'] = rtrim($q['keyword']) . '?';
                    }
                    if (isset($q['titles']) && is_array($q['titles'])) {
                        foreach ($q['titles'] as &$t) {
                            if (!preg_match('/\?\s*$/', $t)) {
                                $t = rtrim($t) . '?';
                            }
                        }
                        unset($t);
                    }
                }
                unset($q);

                return ['long_tails' => $questions['long_tails']];
            }
        }

        // Return null if API fails or response is invalid
        Log::warning('Failed to generate questions from AI response', [
            'topical_map_id' => $topicalMap->id,
            'response_status' => $response->status(),
            'content' => $content ?? 'No content received'
        ]);
        return null;
    }
}
