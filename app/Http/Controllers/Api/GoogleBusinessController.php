<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessPost;
use App\Models\GoogleBusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\BusinessQuesAns;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

use App\Services\GoogleBusinessService;
use App\Services\GBPScoringService;

class GoogleBusinessController extends Controller
{
    protected $gmb;
    protected $scoringService;

    public function __construct(GoogleBusinessService $gmb, GBPScoringService $scoringService)
    {
        $this->gmb = $gmb;
        $this->scoringService = $scoringService;
    }

    // Accounts
    public function listAccounts(Request $request)
    {
        return response()->json(
            $this->gmb->listAccounts($request->user())
        );
    }

    // Locations
    public function listLocations(Request $request, $accountId)
    {
        return response()->json(
            $this->gmb->listLocations($request->user(), $accountId)
        );
    }

    // Reviews
    public function listReviews(Request $request, $accountId, $locationId)
    {
        return response()->json(
            $this->gmb->listReviews($request->user(), $accountId, $locationId)
        );
    }

    public function replyReview(Request $request, $accountId, $locationId, $reviewId)
    {
        $request->validate(['comment' => 'required|string']);
        return response()->json(
            $this->gmb->replyReview($request->user(), $accountId, $locationId, $reviewId, $request->comment)
        );
    }

    public function updateReviewReply(Request $request, $accountId, $locationId, $reviewId)
    {
        $request->validate(['comment' => 'required|string']);
        return response()->json(
            $this->gmb->updateReviewReply($request->user(), $accountId, $locationId, $reviewId, $request->comment)
        );
    }

    public function deleteReviewReply(Request $request, $accountId, $locationId, $reviewId)
    {
        return response()->json(
            $this->gmb->deleteReviewReply($request->user(), $accountId, $locationId, $reviewId)
        );
    }


    // Questions
    public function listQuestions(Request $request, $locationId)
    {
        return response()->json(
            $this->gmb->listQuestions($request->user(), $locationId)
        );
    }


    public function createQuestion(Request $request, $locationId)
    {
        try {
            $validated = $request->validate([
                'business'       => 'required|string|max:100',
                'quantity'       => 'nullable|integer|min:0',
                'postDate'       => 'nullable|date',
                'questionOption' => 'nullable|string|max:204',
                'questionText'   => 'required|string',
                'answerOption'   => 'nullable|string|max:204',
                'answerText'     => 'nullable|string',
            ]);

            $apiResponse = $this->gmb->createQuestion(
                $request->user(),
                $locationId,
                $validated['questionText']
            );

            $question = BusinessQuesAns::create([
                'business'       => $validated['business'],
                'quantity'       => $validated['quantity'] ?? 0,
                'postDate'       => $validated['postDate'] ?? now(),
                'questionOption' => $validated['questionOption'] ?? null,
                'questionText'   => $validated['questionText'],
                'answerOption'   => $validated['answerOption'] ?? null,
                'answerText'     => $validated['answerText'] ?? null,
            ]);

            return response()->json([
                'response' => $apiResponse,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }


    public function updateQuestion(Request $request, $locationId, $questionId)
    {
        $request->validate(['text' => 'required|string']);
        return response()->json(
            $this->gmb->updateQuestion($request->user(), $locationId, $questionId, $request->text)
        );
    }

    public function deleteQuestion(Request $request, $locationId, $questionId)
    {
        return response()->json(
            $this->gmb->deleteQuestion($request->user(), $locationId, $questionId)
        );
    }

    // Answers
    public function listAnswers(Request $request, $locationId, $questionId)
    {
        return response()->json(
            $this->gmb->listAnswers($request->user(), $locationId, $questionId)
        );
    }

    public function createAnswer(Request $request, $locationId, $questionId)
    {
        $request->validate(['text' => 'required|string']);
        return response()->json(
            $this->gmb->createAnswer($request->user(), $locationId, $questionId, $request->text)
        );
    }

    public function updateAnswer(Request $request, $accountId, $locationId, $questionId, $answerId)
{
    $request->validate(['text' => 'required|string']);

    return response()->json(
        $this->gmb->updateAnswer(
            $request->user(),
            $accountId,
            $locationId,
            $questionId,
            $answerId,
            $request->text
        )
    );
}

public function deleteAnswer(Request $request, $accountId, $locationId, $questionId, $answerId)
{
    return response()->json(
        $this->gmb->deleteAnswer(
            $request->user(),
            $accountId,
            $locationId,
            $questionId,
            $answerId
        )
    );
}


    // Posts
    public function createPost(Request $request, $accountId, $locationId)
    {
        try {
            $validated = $request->validate([
                'business'            => 'required|string|max:100',
                'project_id'          => 'required',
                'quantity'            => 'nullable|integer|min:0',
                'type'                => 'required|string|max:50',
                'postSchedule'        => 'nullable|string|max:50',
                'postDate'            => 'required|date',
                'useSameSettings'     => 'boolean',
                'mediaOption'         => 'nullable|string|max:50',
                'mediaPrompt'         => 'nullable|string',
                'contentOption'       => 'nullable|string|max:50',
                'contentPrompt'       => 'nullable|string',
                'ignoreBackgroundInfo'=> 'boolean',
                'image_url'           => 'required|url',
            ]);

            $apiResponse = $this->gmb->createPost(
                $request->user(),
                $accountId,
                $locationId,
                $validated['contentPrompt'],    
                $validated['image_url'],         
                $validated['type'],             
                []                               
            );

            $post = BusinessPost::create([
                'project_id'          => $validated['project_id'],
                'business'            => $validated['business'],
                'quantity'            => $validated['quantity'] ?? 0,
                'type'                => $validated['type'],
                'postSchedule'        => $validated['postSchedule'],
                'postDate'            => $validated['postDate'],
                'useSameSettings'     => $validated['useSameSettings'] ?? false,
                'mediaOption'         => $validated['mediaOption'] ?? null,
                'mediaPrompt'         =>  null,
                'contentOption'       => $validated['contentOption'] ?? 'ai',
                'contentPrompt'       => $validated['contentPrompt'] ?? null,
                'ignoreBackgroundInfo'=> $validated['ignoreBackgroundInfo'] ?? false,
                'image_url'            => $validated['image_url'],

            ]);

            return response()->json([
                'response' => $apiResponse,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    public function listPosts(Request $request, $accountId, $locationId)
{
    return response()->json(
        $this->gmb->listPosts($request->user(), $accountId, $locationId)
    );
}

public function getPost(Request $request, $accountId, $locationId, $postId)
{
    return response()->json(
        $this->gmb->getPost($request->user(), $accountId, $locationId, $postId)
    );
}

public function updatePost(Request $request, $accountId, $locationId, $postId)
{
    $request->validate(['summary' => 'required|string']);

    return response()->json(
        $this->gmb->updatePost($request->user(), $accountId, $locationId, $postId, $request->summary)
    );
}

public function deletePost(Request $request, $accountId, $locationId, $postId)
{
    return response()->json(
        $this->gmb->deletePost($request->user(), $accountId, $locationId, $postId)
    );
}


    // Media
public function listMedia(Request $request, $accountId, $locationId)
{
    $data = $this->gmb->listMedia($request->user(), $accountId, $locationId);
    return response()->json($data);
}

public function uploadMedia(Request $request, $accountId, $locationId)
{
    $request->validate([
        'mediaFormat' => 'required|string', // e.g., PHOTO or VIDEO
        'sourceUrl'   => 'required|url'
    ]);

    $data = $this->gmb->uploadMedia(
        $request->user(),
        $accountId,
        $locationId,
        $request->input('mediaFormat'),
        $request->input('sourceUrl')
    );

    return response()->json($data);
}

public function updateMedia(Request $request, $accountId, $locationId, $mediaId)
{
    $request->validate([
        'description' => 'nullable|string',
        'category'    => 'nullable|string' // e.g., PROFILE, COVER, LOGO
    ]);

    return response()->json(
        $this->gmb->updateMedia(
            $request->user(),
            $accountId,
            $locationId,
            $mediaId,
            $request->only(['description', 'category'])
        )
    );
}


public function deleteMedia(Request $request, $accountId, $locationId, $mediaId)
{
    $data = $this->gmb->deleteMedia($request->user(), $accountId, $locationId, $mediaId);
    return response()->json($data);
}


public function getStats(Request $request, $accountId, $locationId)
{
    $stats = $this->gmb->getStats($request->user(), $accountId, $locationId);

    $fullAccountId = 'accounts/' . $accountId;
    $fullLocationId = 'locations/' . $locationId;

    // Cache temporarily disabled - calling service directly
    // $cacheKey = "gbp_score_{$accountId}_{$locationId}";

try {
    // $gbpScore = Cache::remember($cacheKey, now()->addHours(12), function () use ($request, $fullAccountId, $fullLocationId) {
        $scoreResult = $this->scoringService->calculateScore(
            $request->user(),
            $fullAccountId,
            $fullLocationId
        );
        $gbpScore = $scoreResult['success'] ? $scoreResult['data']['total_score'] : null;
    // });
} catch (\Exception $e) {
    Log::warning('GBP Score calculation failed in getStats', [
        'account_id' => $accountId,
        'location_id' => $locationId,
        'error' => $e->getMessage()
    ]);
    $gbpScore = null;
}
    
    $stats['data']['gbp_score'] = $gbpScore;

    return response()->json($stats);
}


public function getLocationData(Request $request) 
{
    $request->validate([
        'location_id' => 'required|string'
    ]);
    
    try {
        // Get authenticated user
        $user = $request->user();
        
        // Get profile using user_id
        $profile = Profile::where('user_id', $user->id)->first();
        
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profile not found for this user'
            ], 404);
        }
        
        // Get location data from GMB service
        $locationData = $this->gmb->getLocation($user, $request->location_id);
        
        // Check if response is an array with data
        if (is_array($locationData) && !empty($locationData)) {
            $location = $locationData[0]; // Get first (and only) location

            $gmbCategory = null;
            if (isset($location['categories']['primaryCategory']['displayName'])) {
                $gmbCategory = $location['categories']['primaryCategory']['displayName'];
            }
            
            GoogleBusinessProfile::updateOrCreate(
                ['profile_id' => $profile->id],
                [
                    'location_id' => $location['name'] ?? null,
                    'account_id' => $location['_gbpAccountId'] ?? null,
                    'place_id' => $location['metadata']['placeId'] ?? null,
                    'name' => $location['title'] ?? null,
                    'formatted_address' => null,
                    'formatted_phone_number' => $location['phoneNumbers']['primaryPhone'] ?? null,
                    'website' => $location['websiteUri'] ?? null,
                    'latitude' => null, // Not provided
                    'longitude' => null, // Not provided
                    'google_maps_url' => $location['metadata']['mapsUri'] ?? null,
                    'is_service_area' => ($location['serviceArea']['businessType'] ?? null) === 'CUSTOMER_LOCATION_ONLY',
                    'gmb_category' => $gmbCategory
                ]
            );
        }
        
        // Return original response
        return response()->json($locationData);
        
    } catch (\Exception $e) {
        Log::error('GMB Location Data Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to process location data',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}

/**
 * Disconnect Google My Business account
 */
public function disconnect(Request $request)
{
    try {
        // Get authenticated user ID from token and fetch fresh user data
        $user = User::find($request->user()->id);
        
        $result = $this->gmb->disconnect($user);
        
        return response()->json($result, $result['success'] ? 200 : 400);
        
    } catch (\Exception $e) {
        // Add detailed logging here
        Log::error('GMB Controller Disconnect Error: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while disconnecting Google My Business',
        ], 500);
    }
}

// Get GMB location MultiDailyMetrics
public function getLocationMultiMetrics(Request $request)
{
    try {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'location_id' => 'required|string',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);
        
        $user = User::find($request->user_id);
        
        if (!$user->gbp_connected) {
            return response()->json([
                'success' => false,
                'error' => 'Google Business Profile is not connected for this user'
            ], 403);
        }
        
        $result = $this->gmb->fetchMetrics(
            $user,
            $request->location_id,
            $request->start_date,
            $request->end_date
        );
        
        return response()->json($result);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'error' => 'Validation failed',
            'details' => $e->errors()
        ], 422);
        
    } catch (\Exception $e) {
        Log::error('Get Metrics Controller Error', [
            'user_id' => $request->user_id ?? null,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to fetch metrics: ' . $e->getMessage()
        ], 500);
    }
}

// Update Gmb Automation

public function updateGmbAutomate(Request $request)
{
    try {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'gmb_automate' => 'required|string|in:true,false'
        ]);
        
        $user = User::findOrFail($validated['user_id']);
        $user->gmb_automate = $validated['gmb_automate'];
        $user->save();
        
        return [
            'success' => true,
            'message' => 'GMB automate setting updated successfully',
            'data' => [
                'user_id' => $user->id,
                'gmb_automate' => $user->gmb_automate
            ]
        ];
        
    } catch (ModelNotFoundException $e) {
        return [
            'success' => false,
            'message' => 'User not found',
            'error' => $e->getMessage()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to update GMB automate setting',
            'error' => $e->getMessage()
        ];
    }
}

}
