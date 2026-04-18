<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Throwable;

class CreateAiArticleController extends Controller
{
    public function generate(Request $request)
    {
        try {
            // 1) Validate input  (added content_type)
            $validated = $request->validate([
                'keywords'           => 'required|array|min:1',
                'keywords.*'         => 'string',
                'title'              => 'required|string',
                'year'               => 'required|integer',

                'content_type'       => 'required|string|in:Web 2.0,On-Page,Off-Page,Press Release',

                'business_name'      => 'nullable|string|max:255',
                'address'            => 'nullable|string|max:255',
                'phone'              => 'nullable|string|max:50',

                'services_offered.*' => 'nullable|string|max:255',
                'target_services'    => 'nullable|array',
            ]);

            $keywords = $request->input('keywords'); // array
            $year     = (int) $request->input('year'); // still accepted, not used in new prompts
            $title    = $request->input('title');

            $keywords = implode(', ', array_unique(array_filter(array_map('trim', (array) $request->input('keywords', [])), fn($k) => $k !== '')));
            // NEW: content type selection
            $rawContentType = $request->input('content_type'); // "Web 2.0", "On-Page", "Off-Page", "Press Release"
            $contentTypeKey = $this->normalizeContentType($rawContentType); // 'web_2_0' | 'on_page' | 'off_page' | 'press_release'

            // Business details
            $businessName    = $request->input('business_name');
            $address         = $request->input('address');
            $phone           = $request->input('phone');

            // Services arrays (keep your original flexible handling)
            $servicesOffered = $request->input('services_offered', []);
            // $targetServices  = $request->input('target_services', []);

            $servicesOffered = is_array($servicesOffered) ? $servicesOffered : [$servicesOffered];
            // $targetServices  = is_array($targetServices)  ? $targetServices  : [$targetServices];

            // Primary/secondary keywords
            // $primaryKeyword    = $keywords[0] ?? 'the topic';
            // $secondaryKeywords = array_slice($keywords, 1);
            // $keywordString     = implode(', ', array_map('trim', $secondaryKeywords));

            // Clean outputs with graceful placeholders
            $addressOut        = ($address !== null && trim($address) !== '') ? $address : '[not provided]';
            $phoneOut          = ($phone !== null && trim($phone) !== '') ? $phone : '[not provided]';

            $servicesOfferedStr = implode(', ', array_map(fn($v) => is_scalar($v) ? trim((string)$v) : '', $servicesOffered));
            // $targetServicesStr  = implode(', ', array_map(fn($v) => is_scalar($v) ? trim((string)$v) : '', $targetServices));

            $servicesOfferedOut = $servicesOfferedStr !== '' ? $servicesOfferedStr : '[not provided]';
            // $targetServicesOut  = $targetServicesStr  !== '' ? $targetServicesStr  : '[not provided]';

            // --- Knowledge Graph block (exact pattern you requested) ---
            $businessKg = <<<KG
            • Business Name: {$businessName}
            • Address: {$addressOut}
            • Phone Number: {$phoneOut}
            • Services Offered: {$servicesOfferedOut}
            • Website
            KG;

            // --- Load the correct prompt template file for content type ---
            $template = $this->loadPromptTemplate($contentTypeKey); // throws if missing

            // --- Substitute placeholders in the template ---
            $search  = ['{KEYWORD}', '{TITLE}', '{BUSINESS_KG}'];
            $replace = [$keywords, $title, $businessKg];
            $prompt  = str_replace($search, $replace, $template);

            // 3) Claude first (with retry/backoff). Fallback to OpenAI if Claude fails.
            $claude = $this->callClaude($prompt);
            if ($claude['ok'] && !empty($claude['content'])) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Blog generated successfully.',
                    'code'     => 200,
                    'provider' => 'claude',
                    'blog'     => $claude['content'],
                ], 200);
            }

            // Fallback to OpenAI
            $openai = $this->callOpenAI($prompt);
            if ($openai['ok'] && !empty($openai['content'])) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Blog generated successfully (fallback).',
                    'code'     => 200,
                    'provider' => 'openai',
                    'blog'     => $openai['content'],
                ], 200);
            }

            // Both failed
            return response()->json([
                'error'   => 'Both providers failed.',
                'details' => [
                    'claude_error' => $claude['error'] ?? null,
                    'openai_error' => $openai['error'] ?? null,
                ],
                'code'    => 502,
            ], 502);

        } catch (ValidationException $e) {
            return response()->json([
                'error'   => 'Validation failed.',
                'details' => $e->errors(),
                'code'    => 422,
            ], 422);

        } catch (Throwable $e) {
            return response()->json([
                'error'   => 'Internal server error.',
                'message' => $e->getMessage(),
                'code'    => 500,
            ], 500);
        }
    }

    /**
     * Load the content-type–specific prompt template from resources/prompts/content_types.
     */
    private function loadPromptTemplate(string $contentTypeKey): string
    {
        $map = [
            'press_release' => resource_path('prompts/content_types/press_release.txt'),
            'off_page'      => resource_path('prompts/content_types/off_page.txt'),
            'on_page'       => resource_path('prompts/content_types/on_page.txt'),
            'web_2_0'       => resource_path('prompts/content_types/web_2_0.txt'),
        ];

        if (!isset($map[$contentTypeKey])) {
            throw new \RuntimeException("Unsupported content type: {$contentTypeKey}");
        }

        $path = $map[$contentTypeKey];
        if (!is_file($path)) {
            throw new \RuntimeException("Prompt template not found: {$path}");
        }

        $template = file_get_contents($path);
        if (!is_string($template) || trim($template) === '') {
            throw new \RuntimeException("Prompt template is empty: {$path}");
        }

        return $template;
    }

    /**
     * Normalize incoming content_type to a safe key.
     */
    private function normalizeContentType(string $raw): string
    {
        $raw = trim($raw);
        return match ($raw) {
            'Press Release' => 'press_release',
            'Off-Page'      => 'off_page',
            'On-Page'       => 'on_page',
            'Web 2.0'       => 'web_2_0',
            default         => throw new \InvalidArgumentException("Invalid content_type: {$raw}"),
        };
    }

    /**
     * Call Anthropic Claude (primary)
     * Retries on 429/529/5xx with exponential backoff.
     */
    private function callClaude(string $prompt): array
    {
        try {
           $anthropicKey = env('ANTHROPIC_API_KEY');
            if (!$anthropicKey) {
                return ['ok' => false, 'error' => 'Missing ANTHROPIC_API_KEY'];
            }

            $model = env('ANTHROPIC_MODEL', 'claude-opus-4-1-20250805');

            $response = Http::withHeaders([
                    'x-api-key'         => $anthropicKey,
                    'anthropic-version' => '2023-06-01',
                    'content-type'      => 'application/json',
                ])
                ->retry(
                    5, // attempts
                    2000, // base delay (ms)
                    function ($exception, $request) {
                        // Retry on network exceptions
                        return true;
                    },
                    throw: false
                )
                ->withOptions([
                    // Laravel doesn't do true exponential by default; manual simple backoff loop is often overkill.
                    'connect_timeout' => 15,
                    'timeout'         => 180,
                ])
                ->post('https://api.anthropic.com/v1/messages', [
                    'model'       => $model,
                    'max_tokens'  => (int) env('ANTHROPIC_MAX_TOKENS', 6000), // enough for 1,200+ words HTML
                    'temperature' => (float) env('ANTHROPIC_TEMPERATURE', 0.9),
                    'top_p'       => (float) env('Top_p', 0.9),
                    // 'presence_penalty' => (float) env('Presence_Penalty', 0.9),
                    // 'frequency_penalty' => (float) env('Frequency_Penalty', 0.5), 
                    'system'      => 'You are a helpful AI writing assistant.',
                    'messages'    => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

            // If status indicates overload or server error, treat as failure (to allow fallback)
            if ($response->failed()) {
                return [
                    'ok'    => false,
                    'error' => [
                        'status' => $response->status(),
                        'body'   => $response->json() ?: $response->body(),
                    ],
                ];
            }

            $body    = $response->json();
            $content = data_get($body, 'content.0.text');

            if (!is_string($content) || trim($content) === '') {
                return ['ok' => false, 'error' => 'Claude: empty content'];
            }

            return ['ok' => true, 'content' => $content];

        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Call OpenAI GPT (fallback)
     */
    private function callOpenAI(string $prompt): array
    {
        try {

            $apiKey = env('OPENAI_API_KEY2');
            if (!$apiKey) {
                return ['ok' => false, 'error' => 'Missing OPENAI_API_KEY'];
            }

            $model = env('OPENAI_MODEL', 'gpt-4.1');

            $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type'  => 'application/json',
                ])
                ->retry(3, 1500, throw: false)
                ->connectTimeout(15)
                ->timeout(180)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'      => $model,
                    'messages'   => [
                        ['role' => 'system', 'content' => 'You are a helpful AI writing assistant.'],
                        ['role' => 'user',   'content' => $prompt],
                    ],
                    'max_tokens' => (int) env('OPENAI_MAX_TOKENS', 6000),
                    'temperature'=> (float) env('OPENAI_TEMPERATURE', 0.9),
                    'top_p'       => (float) env('Top_p', 0.9),
                    // 'presence_penalty' => (float) env('Presence_Penalty', 0.9),
                    // 'frequency_penalty' => (float) env('Frequency_Penalty', 0.5),                
                ]);

            if ($response->failed()) {
                return [
                    'ok'    => false,
                    'error' => [
                        'status' => $response->status(),
                        'body'   => $response->json() ?: $response->body(),
                    ],
                ];
            }

            $body    = $response->json();
            $content = data_get($body, 'choices.0.message.content');

            if (!is_string($content) || trim($content) === '') {
                return ['ok' => false, 'error' => 'OpenAI: empty content'];
            }

            return ['ok' => true, 'content' => $content];

        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
