<?php

namespace App\Services;

use App\Models\ContentRewriteAiSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentRewriteService
{
    private ClaudeService $claudeService;
    private OpenAiService $openAiService;

    public function __construct()
    {
        $this->claudeService = new ClaudeService();
        $this->openAiService = new OpenAiService();
    }

    /**
     * Get AI settings for a user
     */
    public function getUserSettings(int $userId): array
    {
        $settings = ContentRewriteAiSetting::getOrCreateForUser($userId);

        return [
            'tone_of_voice' => $settings->tone_of_voice,
            'language' => $settings->language,
            'point_of_view' => $settings->point_of_view,
        ];
    }

    /**
     * Update AI settings for a user
     */
    public function updateUserSettings(int $userId, array $settings): bool
    {
        try {
            $userSettings = ContentRewriteAiSetting::getOrCreateForUser($userId);

            $userSettings->update([
                'tone_of_voice' => $settings['tone_of_voice'] ?? 'Professional',
                'language' => $settings['language'] ?? 'English (US)',
                'point_of_view' => $settings['point_of_view'] ?? 'First person',
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update AI settings for user ' . $userId, [
                'error' => $e->getMessage(),
                'settings' => $settings,
            ]);
            return false;
        }
    }

    /**
     * Rewrite content using AI with user settings
     * $pageContext supports:
     *   page_type, purpose, main_message, brand_voice, session_context, cta,
     *   primary_keyword, secondary_keywords[], lsi_keywords[]
     * $businessContext supports:
     *   business_name, address, phone, offered_services (string), targeted_services[] (objects with service_name, keywords, service_ids)
     */
    public function rewriteContent(
        string $originalContent,
        array $aiSettings,
        int $userId,
        array $businessContext = [],
        array $pageContext = []
    ): array {
        $wordCount = str_word_count($originalContent);

        try {
            // Normalize contexts & apply creative fallbacks
            $business = $this->normalizeBusinessContext($businessContext);
            $page = $this->normalizePageContext($pageContext, $aiSettings);
            
            // Build set‑oriented SEO prompt
            $prompt = $this->buildSetOrientedPrompt(
                $originalContent,
                $aiSettings,
                $business,
                $page,
                $wordCount
            );

            // Call AI provider(s)
            $rewrittenContent = $this->callAiService($prompt);

            if (!$rewrittenContent) {
                return [
                    'success' => false,
                    'error' => 'Failed to rewrite content. Please try again.',
                    'word_count' => $wordCount,
                ];
            }

            // Return only the clean rewritten body
            $rewrittenContent = $this->cleanRewrittenContent($rewrittenContent);

            // Log usage for quota tracking
            $this->logUsage($userId, $wordCount);

            return [
                'success' => true,
                'original_content' => $originalContent,
                'rewritten_content' => $rewrittenContent,
                'original_word_count' => $wordCount,
                'rewritten_word_count' => str_word_count($rewrittenContent),
                'ai_settings_used' => $aiSettings,
                'page_context_used' => $page,
                'business_context_used' => $business,
            ];
        } catch (\Exception $e) {
            Log::error('Content rewrite failed for user ' . $userId, [
                'error' => $e->getMessage(),
                'content_length' => strlen($originalContent),
            ]);

            return [
                'success' => false,
                'error' => 'An unexpected error occurred. Please try again.',
                'word_count' => $wordCount ?? 0,
            ];
        }
    }

    /**
     * Normalize/augment business context with creative fallbacks per spec.
     */
    private function normalizeBusinessContext(array $ctx): array
    {
        $name = $ctx['business_name'] ?? null;
        $address = $ctx['address'] ?? null;
        $phone = $ctx['phone'] ?? null;
        
        // Handle offered_services as string (comma-separated)
        // $offeredServices = $ctx['offered_services'] ?? '';
        // if (is_array($offeredServices)) {
        //     $offeredServices = implode(', ', array_filter($offeredServices));
        // }
        // $offeredServices = trim($offeredServices);
        
        // // Handle targeted_services as array of objects with service_name, keywords, service_ids
        // $targetedServices = $ctx['targeted_services'] ?? [];
        // $targetServicesNames = [];
        // $targetServicesKeywords = [];
        // $targetServicesIds = [];
        
        // if (is_array($targetedServices)) {
        //     foreach ($targetedServices as $index => $service) {
        //         if (is_array($service)) {
        //             // Extract service_name (primary identifier)
        //             if (isset($service['service_name']) && !empty(trim($service['service_name']))) {
        //                 $targetServicesNames[] = trim($service['service_name']);
        //             }
                    
        //             // Extract keywords for context
        //             if (isset($service['keywords']) && !empty(trim($service['keywords']))) {
        //                 $targetServicesKeywords[] = trim($service['keywords']);
        //             }
                    
        //             // Extract service_ids for reference
        //             if (isset($service['service_ids']) && !empty(trim($service['service_ids']))) {
        //                 $targetServicesIds[] = trim($service['service_ids']);
        //             }
        //         } elseif (is_string($service) && !empty(trim($service))) {
        //             // Fallback for string format
        //             $targetServicesNames[] = trim($service);
        //         }
        //     }
        // }

        // Creative placeholders when missing
        $city = $this->extractCityFromAddress($address) ?? '[city]';
        // $primaryService = $targetServicesNames[0] ?? ($offeredServices ? explode(',', $offeredServices)[0] : '[service]');
        // $primaryService = trim($primaryService);

        return [
            'business_name' => $name ?? 'our expert team',
            'address' => $address ?? "Serving clients across $city",
            'phone' => $phone ?? null,
            // 'services_offered' => $offeredServices ?: "trusted $primaryService provider in $city",
            // 'target_services' => $targetServicesNames ?: [$primaryService],
            'city' => $city,
            // 'primary_service' => $primaryService,
        ];
    }

    private function extractCityFromAddress(?string $address): ?string
    {
        if (!$address) return null;
        // Very light heuristic: last comma‑separated token
        $parts = array_map('trim', explode(',', $address));
        return $parts ? end($parts) : null;
    }

    /**
     * Normalize/augment page context
     */
    private function normalizePageContext(array $ctx, array $aiSettings): array
    {
        return [
            'page_type' => $ctx['page_type'] ?? 'Service Page',
            'purpose' => $ctx['purpose'] ?? 'Informational',
            'main_message' => $ctx['main_message'] ?? null,
            'brand_voice' => $ctx['brand_voice'] ?? ($aiSettings['tone_of_voice'] ?? 'Professional'),
            'session_context' => $ctx['session_context'] ?? null,
            'cta' => $ctx['cta'] ?? null,
            'primary_keyword' => $ctx['primary_keyword'] ?? null,
            'secondary_keywords' => array_values(array_filter((array)($ctx['secondary_keywords'] ?? []))),
            'lsi_keywords' => array_values(array_filter((array)($ctx['lsi_keywords'] ?? []))),
        ];
    }

    /**
     * Build the set‑oriented, SEO + brand‑aligned prompt from the user's spec
     */
   /**
 * Build the minimal, single-purpose SEO rewriting prompt
 * (Uses ONLY the instructions provided by the user)
 */
private function buildSetOrientedPrompt(
    string $content,
    array $settings,
    array $business,
    array $page,
    int $originalWordCount
): string {
    
    $prompt = <<<PROMPT
You are an expert SEO strategist and content optimizer. Rewrite and optimize the provided webpage content so it fully complies with:
    Google’s Helpful Content Update
    E-E-A-T (Experience, Expertise, Authoritativeness, Trustworthiness)
    Modern SEO best practices
Rules:
    First, count the word count of the provided content.
    Rewrite the content so the optimized version has an ideal length (not too short, not unnecessarily long compared to the original — balanced and competitive).
    Return only the optimized version of the content.
    Do not add explanations, notes, or word counts in the output.
    Keep readability at a Grade 7–9 level.
    Naturally integrate primary, secondary, and semantic keywords (no stuffing).
    Optimize for featured snippets where relevant.
    Ensure the content is factually accurate, useful, trustworthy, and human-like.
Output:
		Provide only the optimized content (nothing else
.


Original Content:
-----
{$content}
-----

Now produce the optimized, rewritten content below this line and nothing else:
PROMPT;

    return $prompt;
}


    /**
     * Call AI service to rewrite content — Claude primary, GPT fallback.
     */
    private function callAiService(string $prompt): ?string
    {
        try {
            // if ($this->claudeService->isAvailable()) {
            //     Log::info('Attempting content rewrite with Claude');
            //     $res = $this->claudeService->rewriteContent($prompt);
            //     if ($res) {
            //         Log::info('Content rewrite successful with Claude');
            //         return $res;
            //     }
            //     Log::warning('Claude rewrite failed, falling back to GPT');
            // } else {
            //     Log::warning('Claude service not available, falling back to GPT');
            // }

            // Fallback to GPT via local service if configured, otherwise direct API
            Log::info('Attempting content rewrite with GPT');
            
            $res = $this->callGptService($prompt);
            if ($res) {
                Log::info('Content rewrite successful with GPT fallback');
                return $res;
            }

            Log::error('Both Claude and GPT services failed');
            return null;
        } catch (\Exception $e) {
            Log::error('AI service call failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Call GPT service for content rewriting
     */
    private function callGptService(string $prompt): ?string
    {
        try {
            $model = config('services.openai.model', 'gpt-4o');
            $temperature = (float) config('services.openai.temperature', 0.7);
            $maxTokens = (int) config('services.openai.max_tokens', 4000);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an expert SEO strategist and content optimizer. Follow the rules exactly and return only the rewritten content body.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'] ?? null;
            }

            Log::error('GPT API Error', [
                'status_code' => $response->status(),
                'response' => $response->body(),
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('GPT service call failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Clean rewritten content: strip any headers/analysis if provider added them.
     */
    private function cleanRewrittenContent(string $content): string
    {
        $original = $content;

        // If model still wrapped the output, try to extract body
        if (preg_match('/^\s*(Rewritten\s*Content:?|###\s*Rewritten\s*Content).*?\n(.*)$/is', $content, $m)) {
            $content = trim($m[2]);
        }

        // Remove common analysis blocks
        $analysisPatterns = [
            '/\*\*Analysis.*$/is',
            '/\*\*Contextual Understanding:.*$/is',
            '/\*\*Word Count:.*$/is',
            '/\*\*SEO Enhancements:.*$/is',
            '/\*\*Tone:.*$/is',
            '/\*\*Value Addition:.*$/is',
            '/\*\*Flow:.*$/is',
            '/\*\*Note:.*$/is',
            '/\*\*Alternative.*$/is',
            '/---\s*$/is',
        ];
        foreach ($analysisPatterns as $p) {
            $content = preg_replace($p, '', $content);
        }

        // Trim excessive whitespace
        $content = preg_replace('/\n{3,}/', "\n\n", $content);
        $content = trim($content);

        // If cleaning nuked everything, return original best‑effort
        if (str_word_count($content) < 5) {
            Log::warning('Cleaned content too short, returning original body');
            return trim($original);
        }

        return $content;
    }

    /**
     * Log usage for quota tracking
     */
    private function logUsage(int $userId, int $wordCount): void
    {
        Log::info('Content rewrite usage logged', [
            'user_id' => $userId,
            'word_count' => $wordCount,
            'timestamp' => now(),
        ]);
    }

    /**
     * Helper: list to CSV string (handles both arrays and strings)
     */
    private function csv($items): string
    {
        if (is_string($items)) {
            return $items; // Already a string, return as-is
        }
        
        if (is_array($items)) {
            return implode(', ', array_filter($items)); // Convert array to comma-separated string
        }
        
        return ''; // Return empty string for other types
    }
}
