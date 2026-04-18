<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\OpenAiService;
use App\Services\ClaudeService;
use App\Models\AIContentHistory;

class AIContentController extends Controller
{
    protected $openAiService;
    protected $claudeService;

    public function __construct(OpenAiService $openAiService, ClaudeService $claudeService)
    {
        $this->openAiService = $openAiService;
        $this->claudeService = $claudeService;
    }

    /**
     * Generate content using Cloud model (Claude)
     */
    public function generateWithCloud(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'prompt' => 'required|string',
                'count' => 'required|integer|min:1|max:20',
                'template' => 'required|string'
            ]);

            $prompt = $request->input('prompt');
            $count = $request->input('count');
            $template = $request->input('template');

            \Log::info('AI Content Generation: Starting Cloud (Claude) generation', [
                'template' => $template,
                'count' => $count,
                'prompt_length' => strlen($prompt),
                'model' => 'claude-opus-4-1-20250805'
            ]);

            // Generate content using Claude service
            $content = $this->claudeService->generateContent($prompt, $count);

            if (!$content || empty($content)) {
                \Log::error('AI Content Generation: Cloud (Claude) generation failed', [
                    'template' => $template,
                    'count' => $count,
                    'model' => 'claude-opus-4-1-20250805',
                    'reason' => 'No content returned from Claude service'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate content with Cloud model',
                    'content' => []
                ], 500);
            }

            \Log::info('AI Content Generation: Cloud (Claude) generation successful', [
                'template' => $template,
                'count' => $count,
                'generated_count' => count($content),
                'model' => 'claude-opus-4-1-20250805',
                'content_lengths' => array_map('strlen', $content)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Content generated successfully with Cloud model',
                'content' => $content,
                'model' => 'claude'
            ]);

        } catch (\Exception $e) {
            \Log::error('AI Content Generation: Cloud (Claude) generation exception', [
                'template' => $request->input('template'),
                'count' => $request->input('count'),
                'model' => 'claude-opus-4-1-20250805',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cloud generation failed: ' . $e->getMessage(),
                'content' => []
            ], 500);
        }
    }

    /**
     * Generate content using GPT model
     */
    public function generateWithGPT(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'prompt' => 'required|string',
                'count' => 'required|integer|min:1|max:20',
                'template' => 'required|string'
            ]);

            $prompt = $request->input('prompt');
            $count = $request->input('count');
            $template = $request->input('template');

            \Log::info('AI Content Generation: Starting GPT generation', [
                'template' => $template,
                'count' => $count,
                'prompt_length' => strlen($prompt),
                'model' => 'gpt-4'
            ]);

            // Generate content using OpenAI service
            $content = $this->openAiService->generateContent($prompt, $count);

            if (!$content || empty($content)) {
                \Log::error('AI Content Generation: GPT generation failed', [
                    'template' => $template,
                    'count' => $count,
                    'model' => 'gpt-4',
                    'reason' => 'No content returned from OpenAI service'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate content with GPT model',
                    'content' => []
                ], 500);
            }

            \Log::info('AI Content Generation: GPT generation successful', [
                'template' => $template,
                'count' => $count,
                'generated_count' => count($content),
                'model' => 'gpt-4',
                'content_lengths' => array_map('strlen', $content)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Content generated successfully with GPT model',
                'content' => $content,
                'model' => 'gpt'
            ]);

        } catch (\Exception $e) {
            \Log::error('AI Content Generation: GPT generation exception', [
                'template' => $request->input('template'),
                'count' => $request->input('count'),
                'model' => 'gpt-4',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'GPT generation failed: ' . $e->getMessage(),
                'content' => []
            ], 500);
        }
    }

    /**
     * Save content to history
     */
    public function saveHistory(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'template_name' => 'required|string',
                'content' => 'required|string',
                'word_count' => 'required|integer',
                'model_used' => 'required|string|in:claude,gpt',
                'form_data' => 'nullable|array'
            ]);

            $history = AIContentHistory::create([
                'user_id' => auth()->id() ?? 1, // Fallback to user 1 if not authenticated
                'template_name' => $request->input('template_name'),
                'content' => $request->input('content'),
                'word_count' => $request->input('word_count'),
                'model_used' => $request->input('model_used'),
                'form_data' => $request->input('form_data', [])
            ]);

            \Log::info('AI Content History: Content saved', [
                'user_id' => $history->user_id,
                'template_name' => $history->template_name,
                'word_count' => $history->word_count,
                'model_used' => $history->model_used
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Content saved to history',
                'history_id' => $history->id
            ]);

        } catch (\Exception $e) {
            \Log::error('AI Content History: Save failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save content to history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get content history
     */
    public function getHistory(Request $request, $template = null): JsonResponse
    {
        try {
            $query = AIContentHistory::where('user_id', auth()->id() ?? 1)
                ->recent(50);

            if ($template) {
                $query->forTemplate($template);
            }

            $history = $query->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'content' => $item->content,
                    'wordCount' => $item->word_count,
                    'template' => $item->template_name,
                    'timestamp' => $item->created_at->toISOString(),
                    'model' => $item->model_used,
                    'formData' => $item->form_data
                ];
            });

            \Log::info('AI Content History: Retrieved', [
                'user_id' => auth()->id() ?? 1,
                'template' => $template,
                'count' => $history->count()
            ]);

            return response()->json([
                'success' => true,
                'history' => $history
            ]);

        } catch (\Exception $e) {
            \Log::error('AI Content History: Retrieve failed', [
                'error' => $e->getMessage(),
                'template' => $template
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve history: ' . $e->getMessage(),
                'history' => []
            ], 500);
        }
    }
}
