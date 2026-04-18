<?php
// filepath: d:\laragon-8.2.3\www\myaio\app\Http\Controllers\Api\ContentQualityController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContentQualityAnalysis;
use App\Services\ContentQualityService;
use App\Services\ContentClarityService;
use App\Services\FactualityService;
use App\Services\HumanEffortService;
use App\Services\InformationGainService;
use App\Services\ContentFreshnessService;
use App\Services\UserIntentService;
use App\Services\EntityService;
use App\Services\ContextualFlowService;
use App\Services\NumericalScoreService;
use App\Services\QueryRelevanceService;
use App\Services\ReadabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ContentQualityController extends Controller
{
    protected $contentQualityService;
    protected $contentClarityService;
    protected $factualityService;
    protected $humanEffortService;
    protected $informationGainService;
    protected $contentFreshnessService;
    protected $userIntentService;
    protected $entityService;
    protected $contextualFlowService;
    protected $numericalScoreService;
    protected $queryRelevanceService;
    protected $readabilityService;

    public function __construct(
        ContentQualityService $contentQualityService,
        ContentClarityService $contentClarityService,
        FactualityService $factualityService,
        HumanEffortService $humanEffortService,
        InformationGainService $informationGainService,
        ContentFreshnessService $contentFreshnessService,
        UserIntentService $userIntentService,
        EntityService $entityService,
        ContextualFlowService $contextualFlowService,
        NumericalScoreService $numericalScoreService,
        QueryRelevanceService $queryRelevanceService,
        ReadabilityService $readabilityService
    ) {
        $this->contentQualityService = $contentQualityService;
        $this->contentClarityService = $contentClarityService;
        $this->factualityService = $factualityService;
        $this->humanEffortService = $humanEffortService;
        $this->informationGainService = $informationGainService;
        $this->contentFreshnessService = $contentFreshnessService;
        $this->userIntentService = $userIntentService;
        $this->entityService = $entityService;
        $this->contextualFlowService = $contextualFlowService;
        $this->numericalScoreService = $numericalScoreService;
        $this->queryRelevanceService = $queryRelevanceService;
        $this->readabilityService = $readabilityService;
    }

    /**
     * Get all content quality analyses for the authenticated user
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            $analyses = ContentQualityAnalysis::forUser($user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(50);
            
            return response()->json([
                'success' => true,
                'data' => $analyses->items(),
                'pagination' => [
                    'current_page' => $analyses->currentPage(),
                    'total_pages' => $analyses->lastPage(),
                    'total_items' => $analyses->total(),
                    'per_page' => $analyses->perPage()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching content quality analyses', [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch analyses'
            ], 500);
        }
    }

    /**
     * Analyze content quality for given URL and keyword
     */
    public function analyze(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keyword' => 'required|string|max:500|regex:/^[a-zA-Z0-9\s\-]+$/',
            'url' => 'required|url|max:1000|regex:/^https?:\/\/.+/',
            'country_code' => 'nullable|string|size:2',
            'language' => 'nullable|string|max:5'
        ], [
            'keyword.regex' => 'The keyword field may only contain letters, numbers, spaces, and hyphens.',
            'url.regex' => 'The URL must start with http:// or https://'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();

            Log::info('Starting content quality analysis', [
                'user_id' => $user->id,
                'keyword' => $request->keyword,
                'url' => $request->url,
                'country_code' => $request->country_code ?? 'US'
            ]);

            $analysis = $this->contentQualityService->analyzeContent(
                $user->id,
                $request->keyword,
                $request->url,
                $request->country_code ?? 'US',
                $request->language ?? 'en'
            );

            return response()->json([
                'success' => true,
                'message' => 'Content analysis completed successfully',
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            Log::error('Content quality analysis failed', [
                'user_id' => $request->user()->id,
                'keyword' => $request->keyword,
                'url' => $request->url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get specific content quality analysis
     */
    public function show(Request $request, $id)
    {
        try {
            $user = Auth::user();

            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Analysis not found'
            ], 404);
        }
    }

    /**
     * Get complete content quality analysis with all detailed data
     */
    public function showComplete(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            $detailedData = [];

            // Fetch all detailed analysis data
            try {
                $detailedData['content_clarity'] = $this->contentClarityService->getContentClarityAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Content clarity analysis failed', ['error' => $e->getMessage()]);
                $detailedData['content_clarity'] = null;
            }

            try {
                $detailedData['factuality'] = $this->factualityService->getFactualityAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Factuality analysis failed', ['error' => $e->getMessage()]);
                $detailedData['factuality'] = null;
            }

            try {
                $detailedData['human_effort'] = $this->humanEffortService->getHumanEffortAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Human effort analysis failed', ['error' => $e->getMessage()]);
                $detailedData['human_effort'] = null;
            }

            try {
                $detailedData['information_gain'] = $this->informationGainService->getInformationGainAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Information gain analysis failed', ['error' => $e->getMessage()]);
                $detailedData['information_gain'] = null;
            }

            try {
                $detailedData['content_freshness'] = $this->contentFreshnessService->getContentFreshnessAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Content freshness analysis failed', ['error' => $e->getMessage()]);
                $detailedData['content_freshness'] = null;
            }

            try {
                $detailedData['user_intent'] = $this->userIntentService->getUserIntentAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('User intent analysis failed', ['error' => $e->getMessage()]);
                $detailedData['user_intent'] = null;
            }

            try {
                $detailedData['entities'] = $this->entityService->getEntityAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Entity analysis failed', ['error' => $e->getMessage()]);
                $detailedData['entities'] = null;
            }

            try {
                $detailedData['contextual_flow'] = $this->contextualFlowService->getContextualFlowAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Contextual flow analysis failed', ['error' => $e->getMessage()]);
                $detailedData['contextual_flow'] = null;
            }

            try {
                $detailedData['numerical_score'] = $this->numericalScoreService->getNumericalScoreAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Numerical score analysis failed', ['error' => $e->getMessage()]);
                $detailedData['numerical_score'] = null;
            }

            try {
                $detailedData['query_relevance'] = $this->queryRelevanceService->getQueryRelevanceAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Query relevance analysis failed', ['error' => $e->getMessage()]);
                $detailedData['query_relevance'] = null;
            }

            try {
                $detailedData['readability'] = $this->readabilityService->getReadabilityAnalysis(
                    $user->id, $analysis->id, $analysis->url, $analysis->keyword
                );
            } catch (\Exception $e) {
                Log::warning('Readability analysis failed', ['error' => $e->getMessage()]);
                $detailedData['readability'] = null;
            }

            // Refresh the analysis to get updated scores
            $analysis->refresh();

            return response()->json([
                'success' => true,
                'data' => [
                    'analysis' => $analysis,
                    'detailed_data' => $detailedData
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Complete analysis fetch failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Analysis not found'
            ], 404);
        }
    }

    /**
     * Generate a share link for the analysis
     */
    public function share(Request $request, $id)
    {
        try {
            $user = Auth::user();

            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            $shareUrl = $analysis->getShareUrl();

            return response()->json([
                'success' => true,
                'data' => [
                    'share_url' => $shareUrl,
                    'share_token' => $analysis->share_token
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Analysis not found'
            ], 404);
        }
    }

    /**
     * Get shared analysis by token (public access, no authentication required)
     */
    public function showShared($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);

            if (!$analysis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shared analysis not found or link has expired'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load shared analysis'
            ], 500);
        }
    }

    /**
     * Get shared content clarity data by token (public access)
     */
    public function getSharedContentClarity($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            // Get content clarity analysis without user authentication
            $contentClarity = $this->contentClarityService->getContentClarityAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contentClarity
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared factuality data by token (public access)
     */
    public function getSharedFactuality($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            // Get factuality analysis without user authentication
            $factuality = $this->factualityService->getFactualityAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $factuality
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared human effort data by token (public access)
     */
    public function getSharedHumanEffort($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            // Get human effort analysis without user authentication
            $humanEffort = $this->humanEffortService->getHumanEffortAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $humanEffort
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared information gain data by token (public access)
     */
    public function getSharedInformationGain($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            // Get information gain analysis without user authentication
            $informationGain = $this->informationGainService->getInformationGainAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $informationGain
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared content freshness data by token (public access)
     */
    public function getSharedContentFreshness($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            // Get content freshness analysis without user authentication
            $contentFreshness = $this->contentFreshnessService->getContentFreshnessAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contentFreshness
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared user intent data by token (public access)
     */
    public function getSharedUserIntent($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $userIntent = $this->userIntentService->getUserIntentAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $userIntent
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared entities data by token (public access)
     */
    public function getSharedEntities($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $entities = $this->entityService->getEntityAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $entities
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared contextual flow data by token (public access)
     */
    public function getSharedContextualFlow($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $contextualFlow = $this->contextualFlowService->getContextualFlowAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contextualFlow
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared numerical score data by token (public access)
     */
    public function getSharedNumericalScore($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $numericalScore = $this->numericalScoreService->getNumericalScoreAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $numericalScore
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared query relevance data by token (public access)
     */
    public function getSharedQueryRelevance($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $queryRelevance = $this->queryRelevanceService->getQueryRelevanceAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $queryRelevance
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Get shared readability data by token (public access)
     */
    public function getSharedReadability($token)
    {
        try {
            $analysis = ContentQualityAnalysis::findByShareToken($token);
            if (!$analysis) {
                return response()->json(['success' => false, 'message' => 'Analysis not found'], 404);
            }

            $readability = $this->readabilityService->getReadabilityAnalysis(
                $analysis->user_id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $readability
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to load data'], 500);
        }
    }

    /**
     * Delete content quality analysis
     */
    public function destroy(Request $request, $id)
    {
        try {
            $user = Auth::user();

            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            $analysis->delete();

            return response()->json([
                'success' => true,
                'message' => 'Analysis deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete analysis'
            ], 500);
        }
    }

    /**
     * Get content clarity analysis for specific record
     */
    public function getContentClarity(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create content clarity analysis
            $contentClarity = $this->contentClarityService->getContentClarityAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contentClarity
            ]);

        } catch (\Exception $e) {
            Log::error('Content clarity analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Content clarity analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get factuality analysis for specific record
     */
    public function getFactuality(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create factuality analysis
            $factuality = $this->factualityService->getFactualityAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $factuality
            ]);

        } catch (\Exception $e) {
            Log::error('Factuality analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Factuality analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get human effort analysis for specific record
     */
    public function getHumanEffort(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create human effort analysis
            $humanEffort = $this->humanEffortService->getHumanEffortAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $humanEffort
            ]);

        } catch (\Exception $e) {
            Log::error('Human effort analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Human effort analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get information gain analysis for specific record
     */
    public function getInformationGain(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create information gain analysis
            $informationGain = $this->informationGainService->getInformationGainAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $informationGain
            ]);

        } catch (\Exception $e) {
            Log::error('Information gain analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Information gain analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get content freshness analysis for specific record
     */
    public function getContentFreshness(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create content freshness analysis
            $contentFreshness = $this->contentFreshnessService->getContentFreshnessAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contentFreshness
            ]);

        } catch (\Exception $e) {
            Log::error('Content freshness analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Content freshness analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user intent analysis for specific record
     */
    public function getUserIntent(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create user intent analysis
            $userIntent = $this->userIntentService->getUserIntentAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $userIntent
            ]);

        } catch (\Exception $e) {
            Log::error('User intent analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'User intent analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get entity analysis for specific record
     */
    public function getEntities(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create entity analysis
            $entities = $this->entityService->getEntityAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $entities
            ]);

        } catch (\Exception $e) {
            Log::error('Entity analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Entity analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get contextual flow analysis for specific record
     */
    public function getContextualFlow(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create contextual flow analysis
            $contextualFlow = $this->contextualFlowService->getContextualFlowAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $contextualFlow
            ]);

        } catch (\Exception $e) {
            Log::error('Contextual flow analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Contextual flow analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get numerical score analysis for specific record
     */
    public function getNumericalScore(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create numerical score analysis
            $numericalScore = $this->numericalScoreService->getNumericalScoreAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $numericalScore
            ]);

        } catch (\Exception $e) {
            Log::error('Numerical score analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Numerical score analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get query relevance analysis for specific record
     */
    public function getQueryRelevance(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create query relevance analysis
            $queryRelevance = $this->queryRelevanceService->getQueryRelevanceAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $queryRelevance
            ]);

        } catch (\Exception $e) {
            Log::error('Query relevance analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Query relevance analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get readability analysis for specific record
     */
    public function getReadability(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Get the main analysis record
            $analysis = ContentQualityAnalysis::forUser($user->id)
                ->findOrFail($id);

            // Get or create readability analysis
            $readability = $this->readabilityService->getReadabilityAnalysis(
                $user->id,
                $analysis->id,
                $analysis->url,
                $analysis->keyword
            );

            return response()->json([
                'success' => true,
                'data' => $readability
            ]);

        } catch (\Exception $e) {
            Log::error('Readability analysis failed', [
                'user_id' => $request->user()->id,
                'analysis_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Readability analysis failed: ' . $e->getMessage()
            ], 500);
        }
    }
}