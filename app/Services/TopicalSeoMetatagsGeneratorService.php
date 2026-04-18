<?php

namespace App\Services;

use App\Services\ClaudeService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TopicalSeoMetatagsGeneratorService
{
    protected $openaiApiKey;
    protected $claudeService;
    protected $maxRetries = 3;

    public function __construct()
    {
        $this->openaiApiKey = config('services.openai.api_key');
        $this->claudeService = new ClaudeService();
    }

    /**
     * Generate SEO metatags for a single request with original data only
     */
    public function generateSeoMetatags($pageUrl, $title, $targetKeywords, $count = 12, $businessData = [])
    {
        try {
            $keywords = is_array($targetKeywords) ? implode(', ', $targetKeywords) : $targetKeywords;
            
            $prompt = $this->buildPrompt($pageUrl, $title, $keywords, $count, $businessData);
            
            $response = $this->callOpenAI($prompt);
            
            if (!$response) {
                throw new \Exception('Failed to generate metatags - no response from AI service');
            }

            return $this->parseMetatagsResponse($response, $pageUrl);

        } catch (\Exception $e) {
            Log::error('SEO Metatags Generation Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate bulk SEO metatags from CSV data with original data only
     */
    public function generateBulkMetatags($csvData, $businessData = [])
    {
        $results = [];
        
        foreach ($csvData as $index => $row) {
            if ($index === 0) continue; // Skip header row
            
            $rowTitle = $row[1] ?? '';
            $rowKeywords = $row[2] ?? '';
            $rowPageUrl = $row[3] ?? '';
            
            if (empty($rowTitle) || empty($rowKeywords)) {
                $results[] = [
                    'row_index' => $index,
                    'original_title' => $rowTitle,
                    'page_url' => $rowPageUrl,
                    'error' => 'Missing required data: title or keywords'
                ];
                continue;
            }

            try {
            $metatags = $this->generateSeoMetatags(
                $rowPageUrl,
                $rowTitle,
                $rowKeywords,
                5, // Generate 5 variations per row
                $businessData
            );

            $results[] = [
                'row_index' => $index,
                'original_title' => $rowTitle,
                'page_url' => $rowPageUrl,
                'metatags' => $metatags
            ];
            } catch (\Exception $e) {
                $results[] = [
                    'row_index' => $index,
                    'original_title' => $rowTitle,
                    'page_url' => $rowPageUrl,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

   /**
 * Build the comprehensive AI prompt for SEO metatags generation
 */
protected function buildPrompt($pageUrl, $title, $keywords, $count, $businessData = [])
{
    // Normalize inputs
    $pageUrl     = trim((string) $pageUrl);
    $title       = trim((string) $title);

    // Keywords may be array or string
    if (is_array($keywords)) {
        $keywords = array_filter(array_map('trim', $keywords), fn($k) => $k !== '');
        $keywords = implode(', ', $keywords);
    } else {
        $keywords = trim((string) $keywords);
    }

    // Clamp count (avoid runaway generations)
    $count = (int) $count;
    if ($count < 1) $count = 1;
    if ($count > 20) $count = 20;

    // Extract business data - use only original data provided
    $businessName     = $businessData['business_name']   ?? '';
    $phone            = $businessData['phone']            ?? '';
    $address          = $businessData['address']          ?? '';
    // $offeredServices  = $businessData['offered_services'] ?? '';
    // $targetedServices = $businessData['targeted_services'] ?? [];
    // $totalServices    = (int) ($businessData['total_services'] ?? 0);

    // Build business context - only include data that was provided
    $lines   = [];
    $lines[] = "BUSINESS CONTEXT:";
    if ($businessName) $lines[] = "Business Name: {$businessName}";
    if ($phone)           $lines[] = "Phone: {$phone}";
    if ($address)         $lines[] = "Address: {$address}";
    // if ($offeredServices) $lines[] = "Services Offered: {$offeredServices}";
    // if (!empty($targetedServices)) {
    //     $cleanTargets = [];
    //     foreach ($targetedServices as $index => $service) {
    //         if (is_array($service)) {
    //             $serviceName = isset($service['service_name']) ? trim($service['service_name']) : '';
    //             $keywords = isset($service['keywords']) ? trim($service['keywords']) : '';
    //             $serviceIds = isset($service['service_ids']) ? trim($service['service_ids']) : '';
                
    //             if ($serviceName) {
    //                 $cleanTargets[] = $serviceName;
    //             }
    //         } else {
    //             $cleanTargets[] = trim((string) $service);
    //         }
    //     }
        
    //     if (!empty($cleanTargets)) {
    //         $lines[] = "Targeted Services: " . implode(', ', $cleanTargets);
    //     }
    // }
   
    $businessContext = implode("\n", $lines);

    // Build the comprehensive prompt
    $prompt = "You are an expert SEO specialist and content writer. Generate {$count} high-quality, unique meta tag variations for the following page.

{$businessContext}

PAGE DETAILS:
- Page URL: {$pageUrl}
- Page Title: {$title}
- Target Keywords: {$keywords}

REQUIREMENTS:
1. Meta Titles: 50-60 characters, include primary keyword, compelling and click-worthy
2. Meta Descriptions: 140-160 characters, include call-to-action, highlight unique value proposition
3. Each variation must be unique and different from others
4. Include power words and trust signals where appropriate
5. Optimize for click-through rates (CTR) and search engine visibility
6. Ensure each title and description is relevant to the page content and business context

RESPONSE FORMAT:
Return ONLY a valid JSON array with this exact structure:
[
  {
    \"title\": \"Meta Title Here\",
    \"description\": \"Meta description here with compelling copy that includes call-to-action and unique value proposition.\"
  }
]

Generate {$count} unique variations that are optimized for search engines and user engagement.";

    return $prompt;
}

    /**
     * Call AI service for meta tags generation
     * Uses Claude as primary service with GPT as fallback
     */
    protected function callOpenAI($prompt)
    {
        try {
            // Try Claude first (preferred service)
            Log::info('Meta tags generation: Attempting with Claude');
                $response = $this->callClaudeService($prompt);
                
                if ($response) {
                Log::info('Meta tags generation: Success with Claude');
                    return $response;
            } else {
                Log::warning('Meta tags generation: Claude service failed, trying ChatGPT');
            }

            // Fallback to ChatGPT
            Log::info('Meta tags generation: Attempting with ChatGPT (fallback)');
            $response = $this->callChatGPTService($prompt);
            
            if ($response) {
                Log::info('Meta tags generation: Success with ChatGPT (fallback)');
                return $response;
            } else {
                Log::error('Meta tags generation: Both Claude and ChatGPT services failed');
                return null;
            }

        } catch (\Exception $e) {
            Log::error('Meta tags generation: Exception occurred', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Call Claude service for meta tags generation
     */
    protected function callClaudeService($prompt)
    {
        try {
            $response = $this->claudeService->generateContent($prompt, 1);
            
            if ($response && is_array($response) && !empty($response)) {
                return $response[0] ?? null;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Claude API Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Call ChatGPT service for meta tags generation (fallback)
     */
    protected function callChatGPTService($prompt)
    {
        $retryCount = 0;
        
        while ($retryCount < $this->maxRetries) {
            try {
                $response = Http::timeout(60)
                    ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->openaiApiKey,
                    'Content-Type' => 'application/json',
                    ])
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => 'gpt-4',
                    'messages' => [
                        [
                            'role' => 'system',
                                'content' => 'You are an expert SEO specialist. Generate high-quality meta tags that are optimized for search engines and user engagement.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'max_tokens' => 2000,
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['choices'][0]['message']['content'])) {
                        return $data['choices'][0]['message']['content'];
                    }
                } else {
                    Log::error('ChatGPT API Error: ' . $response->status() . ' - ' . $response->body());
                }

            } catch (\Exception $e) {
                Log::error('ChatGPT API Exception: ' . $e->getMessage());
                }
            
            $retryCount++;
            
            if ($retryCount < $this->maxRetries) {
                sleep(2); // Wait before retry
            }
        }

        Log::error('ChatGPT API: All retry attempts failed');
        return null;
    }

    /**
     * Parse AI response and format metatags
     */
    protected function parseMetatagsResponse($response, $pageUrl)
    {
        try {
            // Clean the response to extract JSON
            $jsonStart = strpos($response, '[');
            $jsonEnd = strrpos($response, ']') + 1;
            
            if ($jsonStart !== false && $jsonEnd !== false) {
                $jsonString = substr($response, $jsonStart, $jsonEnd - $jsonStart);
                $metatags = json_decode($jsonString, true);
                
                if (is_array($metatags)) {
                    return array_map(function($tag, $index) use ($pageUrl) {
                        $title = $tag['title'] ?? '';
                        $description = $tag['description'] ?? '';
                        $titleLength = strlen($title);
                        $descriptionLength = strlen($description);
                        
                        // Validate and flag length issues
                        $titleValid = $titleLength >= 50 && $titleLength <= 60;
                        $descriptionValid = $descriptionLength >= 140 && $descriptionLength <= 160;
                        
                        return [
                            'id' => $index + 1,
                            'url' => $this->extractDomain($pageUrl),
                            'title' => $title,
                            'description' => $description,
                            'code' => $this->generateMetaTagCode($title, $description),
                            'title_length' => $titleLength,
                            'description_length' => $descriptionLength,
                            'total_length' => $titleLength + $descriptionLength,
                            'title_valid' => $titleValid,
                            'description_valid' => $descriptionValid,
                            'validation_issues' => [
                                'title_too_short' => $titleLength < 50,
                                'title_too_long' => $titleLength > 60,
                                'description_too_short' => $descriptionLength < 140,
                                'description_too_long' => $descriptionLength > 160
                            ]
                        ];
                    }, $metatags, array_keys($metatags));
                }
            }
            
            Log::error('Failed to parse metatags response');
            return [];

        } catch (\Exception $e) {
            Log::error('Error parsing metatags response: ' . $e->getMessage());
        return [];
        }
    }

    /**
     * Generate HTML meta tag code
     */
    protected function generateMetaTagCode($title, $description)
    {
        $titleTag = '<title>' . htmlspecialchars($title) . '</title>';
        $descTag = '<meta name="description" content="' . htmlspecialchars($description) . '">';
        
        return $titleTag . ' ' . $descTag;
    }

    /**
     * Extract domain from URL
     */
    protected function extractDomain($url)
    {
        if (empty($url)) return 'myaio';
        
        $parsedUrl = parse_url($url);
        $host = $parsedUrl['host'] ?? $url;
        
        return str_replace('www.', '', $host);
    }

    /**
     * Export metatags to Excel format
     */
    public function exportToExcel($metatags, $companyName)
    {
        $data = [
            ['ID', 'URL', 'Meta Title', 'Meta Description', 'HTML Code', 'Title Length', 'Description Length', 'Title Valid', 'Description Valid', 'Validation Issues']
        ];

        foreach ($metatags as $tag) {
            $validationIssues = [];
            if (isset($tag['validation_issues'])) {
                $issues = $tag['validation_issues'];
                if ($issues['title_too_short']) $validationIssues[] = 'Title too short';
                if ($issues['title_too_long']) $validationIssues[] = 'Title too long';
                if ($issues['description_too_short']) $validationIssues[] = 'Description too short';
                if ($issues['description_too_long']) $validationIssues[] = 'Description too long';
            }
            
            $data[] = [
                $tag['id'] ?? '',
                $tag['url'] ?? '',
                $tag['title'] ?? '',
                $tag['description'] ?? '',
                $tag['code'] ?? '',
                $tag['title_length'] ?? 0,
                $tag['description_length'] ?? 0,
                $tag['title_valid'] ? 'Yes' : 'No',
                $tag['description_valid'] ? 'Yes' : 'No',
                implode(', ', $validationIssues)
            ];
        }

        return $data;
    }

    /**
     * Get service status and configuration
     */
    public function getServiceStatus(): array
    {
        return [
            'claude_available' => $this->claudeService->isAvailable(),
            'openai_api_key_set' => !empty($this->openaiApiKey),
            'preferred_service' => $this->claudeService->isAvailable() ? 'Claude (Cloud)' : 'ChatGPT (Fallback)'
        ];
    }
}