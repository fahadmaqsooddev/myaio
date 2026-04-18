<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ContentRewriteService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ContentRewriteController extends Controller
{
    protected ContentRewriteService $contentRewriteService;

    public function __construct(ContentRewriteService $contentRewriteService)
    {
        $this->contentRewriteService = $contentRewriteService;
        // Middleware is handled at route level with validate.token
    }

    /**
     * Get AI settings for the authenticated user
     */
    public function getSettings(): JsonResponse
    {
        try {
            $userId = Auth::id();
            $settings = $this->contentRewriteService->getUserSettings($userId);
            
            return response()->json([
                'success' => true,
                'data' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update AI settings for the authenticated user
     */
    public function updateSettings(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'tone_of_voice' => 'required|string|max:50',
                'language' => 'required|string|max:50',
                'point_of_view' => 'required|string|max:50',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $userId = Auth::id();
            $settings = $request->only(['tone_of_voice', 'language', 'point_of_view']);
            
            $updated = $this->contentRewriteService->updateUserSettings($userId, $settings);
            
            if ($updated) {
                return response()->json([
                    'success' => true,
                    'message' => 'Settings updated successfully',
                    'data' => $settings
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update settings'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rewrite content using AI with user settings
     */
    public function rewriteContent(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'content' => 'required|string|min:10',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $userId = Auth::id();
            $content = $request->input('content');
            
            // Custom word count validation
            $wordCount = str_word_count($content);
            if ($wordCount > 2000) {
                return response()->json([
                    'success' => false,
                    'message' => 'Content exceeds 2000 words limit',
                    'errors' => [
                        'content' => ['Content must not exceed 2000 words. Current word count: ' . $wordCount]
                    ]
                ], 422);
            }
            
            if ($wordCount < 10) {
                return response()->json([
                    'success' => false,
                    'message' => 'Content is too short',
                    'errors' => [
                        'content' => ['Content must be at least 10 words. Current word count: ' . $wordCount]
                    ]
                ], 422);
            }
            
            // Get user's AI settings
            $aiSettings = $this->contentRewriteService->getUserSettings($userId);

            // Collect business context (optional)
            $businessContext = $request->input('business_context', []);

            // Rewrite content
            $result = $this->contentRewriteService->rewriteContent(
                $content,
                $aiSettings,
                $userId,
                $businessContext
            );
            
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Content rewritten successfully',
                    'data' => $result
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'],
                    'data' => $result
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rewriting content',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available options for AI settings
     */
    public function getAvailableOptions(): JsonResponse
    {
        try {
            $options = [
                'tones' => $this->contentRewriteService->getAvailableTones(),
                'languages' => $this->contentRewriteService->getAvailableLanguages(),
                'point_of_views' => $this->contentRewriteService->getAvailablePointOfViews(),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $options
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch available options',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's content rewrite history (optional feature)
     */
    public function getHistory(): JsonResponse
    {
        try {
            $userId = Auth::id();
            
            // This is a placeholder - you can implement history tracking if needed
            return response()->json([
                'success' => true,
                'message' => 'History feature not implemented yet',
                'data' => []
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch history',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
