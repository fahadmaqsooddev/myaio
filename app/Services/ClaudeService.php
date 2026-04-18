<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ClaudeService
{
    private $apiKey;
    private $baseUrl = 'https://api.anthropic.com/v1';

    public function __construct()
    {
        $this->apiKey = config('services.claude.api_key', env('CLOUD_SONNET_KEY'));
    }

    /**
     * Rewrite content using Claude API
     */
    public function rewriteContent(string $prompt): ?string
    {
        try {
            Log::info('Claude API: Starting content rewrite', [
                'prompt_length' => strlen($prompt)
            ]);

            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'anthropic-version' => '2023-06-01'
            ])
            ->timeout(120)
            ->post($this->baseUrl . '/messages', [
                'model' => 'claude-opus-4-1-20250805',
                'max_tokens' => 4000,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Claude API Response', [
                    'status' => 'success',
                    'response' => $data
                ]);

                if (isset($data['content'][0]['text'])) {
                    return $data['content'][0]['text'];
                }
            } else {
                Log::error('Claude API Error', [
                    'status_code' => $response->status(),
                    'response' => $response->body()
                ]);
                return null;
            }

        } catch (Exception $e) {
            Log::error('Claude API Exception', [
                'error' => $e->getMessage()
            ]);
            return null;
        }

        return null;
    }

    /**
     * Generate content using Claude API
     */
    public function generateContent(string $prompt, int $count = 1): ?array
    {
        try {
            Log::info('Claude API: Starting content generation', [
                'prompt_length' => strlen($prompt),
                'count' => $count
            ]);

            $content = [];
            
            // Generate multiple variations by calling the API multiple times
            for ($i = 0; $i < $count; $i++) {
                $response = Http::withHeaders([
                    'x-api-key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                    'anthropic-version' => '2023-06-01'
                ])
                ->timeout(120)
                ->post($this->baseUrl . '/messages', [
                    'model' => 'claude-opus-4-1-20250805',
                    'max_tokens' => 2000,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => 'You are a precise marketing copy generator. Write clear, concise, human-readable content optimized for SEO ranking. Keep content brief but impactful (50-75 words for descriptions, 1-2 sentences for social posts). Honor word ranges, tone, and audience. Avoid spammy language, clichés, or claims you cannot substantiate. No placeholder text. No special characters beyond standard punctuation. Generate ONE high-quality, engaging, conversion-focused content piece that feels authentic and persuasive. Do not include variation numbers, headers, or multiple options.\n\n' . $prompt
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['content'][0]['text'])) {
                        $content[] = trim($data['content'][0]['text']);
                    }
                } else {
                    Log::error('Claude API: Failed to generate content', [
                        'status' => $response->status(),
                        'response' => $response->body()
                    ]);
                }
            }

            Log::info('Claude API: Content generation completed', [
                'generated_count' => count($content),
                'requested_count' => $count
            ]);

            return empty($content) ? null : $content;

        } catch (Exception $e) {
            Log::error('Claude API: Exception during content generation', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Check if Claude service is available
     */
    public function isAvailable(): bool
    {
        return !empty($this->apiKey);
    }
}
