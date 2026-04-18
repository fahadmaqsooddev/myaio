<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use App\Models\GoogleBusinessProfile;
use Illuminate\Support\Facades\Log;

class GoogleBusinessService
{
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $this->clientId = config('services.google.client_id');
        $this->clientSecret = config('services.google.client_secret');
    }

    public function getAccessToken(User $user)
    {
        // Get tokens directly from database
        $userData = DB::table('users')
            ->select('google_access_token', 'google_refresh_token', 'google_token_expires_at')
            ->where('id', $user->id)
            ->first();

              if (!$userData) {
        throw new \Exception("User not found");
    }
        
        if (!$userData->google_refresh_token) {
            throw new \Exception("Google account not connected");
        }
        
        // Parse the expires_at timestamp
        $expiresAt = \Carbon\Carbon::parse($userData->google_token_expires_at);

        
        // If token is still valid (with 5 minute buffer), use it
        if ($expiresAt->greaterThan(now()->addMinutes(5))) {
            return $userData->google_access_token;
        }
        
        // Token expired, refresh it
        $response = Http::timeout(30)
        ->asForm()
        ->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $userData->google_refresh_token,
            'grant_type' => 'refresh_token',
        ]);
        
        if ($response->failed()) {
    $errorBody = $response->json();
    $error = $errorBody['error'] ?? 'unknown';
    
    Log::error('Google token refresh failed', [
        'user_id' => $user->id,
        'error' => $error,
        'description' => $errorBody['error_description'] ?? '',
        'status' => $response->status()
    ]);
    
    if ($error === 'invalid_grant') {
        // Clear invalid credentials
        DB::table('users')->where('id', $user->id)->update([
            'google_access_token' => null,
            'google_refresh_token' => null,
            'google_token_expires_at' => null,
            'gbp_connected' => false
        ]);
        throw new \Exception("Your Google connection has expired. Please reconnect your account.");
    }
    
    throw new \Exception("Failed to refresh Google token: " . ($errorBody['error_description'] ?? 'Unknown error'));
}
        
        $data = $response->json();
        
         $updateData = [
        'google_access_token' => $data['access_token'],
        'google_token_expires_at' => now()->addSeconds($data['expires_in'] ?? 3600)
    ];
    
    // Sometimes Google sends a new refresh token
    if (isset($data['refresh_token'])) {
        $updateData['google_refresh_token'] = $data['refresh_token'];
    }
    
    DB::table('users')
        ->where('id', $user->id)
        ->update($updateData);
        
        return $data['access_token'];
    }

    /**
 * Disconnect Google My Business account
 */
public function disconnect(User $user)
{
    try {
        // Get fresh user data from database
        $userData = User::where('id', $user->id)->first();
        
        if (!$userData) {
            Log::error('User not found with ID: ' . $user->id);
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }
        
        // Check if user has Google connection
        if (!$userData->google_refresh_token) {
            return [
                'success' => false,
                'message' => 'No Google account connected'
            ];
        }
        
        // Attempt to revoke token with Google
        if ($userData->google_refresh_token) {
            try {


                Http::timeout(10)->post('https://oauth2.googleapis.com/revoke', [
                'token' => $userData->google_refresh_token  // ← Direct, simple, works!
                ]);
                Log::info('Google token revoked successfully for user: ' . $user->id);
            } catch (\Exception $e) {
                Log::warning('Failed to revoke Google token (continuing): ' . $e->getMessage());
                // Continue even if revocation fails
            }
        }
        
        // Clear Google credentials
        $updated = User::where('id', $user->id)->update([
            'google_access_token' => null,
            'google_refresh_token' => null,
            'google_token_expires_at' => null,
            'gbp_connected' => false
        ]);
        
        if (!$updated) {
            Log::error('Failed to update user credentials for user: ' . $user->id);
            throw new \Exception('Failed to update user credentials');
        }
        
        // Remove associated Google Business Profile
        try {
            $profile = Profile::where('user_id', $user->id)->first();
            if ($profile) {
                $deleted = GoogleBusinessProfile::where('profile_id', $profile->id)->delete();
                Log::info('Deleted ' . $deleted . ' Google Business Profile(s) for profile: ' . $profile->id);
            }
        } catch (\Exception $e) {
            Log::error('Failed to delete Google Business Profile: ' . $e->getMessage());
            // You might want to continue here or throw depending on your requirements
            throw $e;
        }
        
        return [
            'success' => true,
            'message' => 'Google My Business account disconnected successfully'
        ];
        
    } catch (\Exception $e) {
        Log::error('GMB Disconnect Error: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return [
            'success' => false,
            'message' => 'Failed to disconnect Google My Business account',
            'error' => config('app.debug') ? $e->getMessage() : null
        ];
    }
}

    // Get Location data

public function getLocation($user, $locationId)
{
    try {
        // Get access token
        $accessToken = $this->getAccessToken($user);

        $base = 'https://mybusinessbusinessinformation.googleapis.com/v1';
$readMask = 'name,languageCode,storeCode,title,phoneNumbers,categories,storefrontAddress,websiteUri,regularHours,specialHours,serviceArea,labels,adWordsLocationExtensions,latlng,openInfo,metadata,profile,relationshipData,moreHours,serviceItems';
        // Fetch ALL location data from Google My Business API
        $response = Http::timeout(120)
            ->withToken($accessToken)
            ->get("{$base}/{$locationId}", [
                'readMask' => $readMask
            ]);

        // Handle Google API errors
        if ($response->failed()) {
            $errorBody = $response->json();
            
            // Log the error for debugging
            Log::error('GMB API Error', [
                'location_id' => $locationId,
                'status' => $response->status(),
                'error' => $errorBody
            ]);

            // For errors, still return array structure but with error info
            return [
                [
                    'error' => true,
                    'message' => 'Failed to fetch location data',
                    'error_detail' => $errorBody['error']['message'] ?? 'Unknown error',
                    'status' => $response->status()
                ]
            ];
        }

        // Get the raw response from Google
        $locationData = $response->json();

        // Add the additional fields as shown in your sample
        $locationData['_gbpAccountId'] = $user->google_account_id ?? "accounts/100581687097755678559";
        $locationData['_gbpAccountName'] = $user->google_account_name ?? $user->name;
        $locationData['_gbpAccount'] = [
            'name' => $user->google_account_id ?? "accounts/100581687097755678559",
            'accountName' => $user->google_account_name ?? $user->name,
            'type' => 'PERSONAL',
            'verificationState' => 'UNVERIFIED',
            'vettedState' => 'NOT_VETTED'
        ];
        $locationData['id'] = microtime(true) * 10000;
        $locationData['addedAt'] = now()->toIso8601String();

        // Return as raw array like the first response structure
        return [$locationData];

    } catch (\Exception $e) {
        Log::error('GMB Location API Error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        // Return error in array format
        return [
            [
                'error' => true,
                'message' => 'An unexpected error occurred',
                'error_detail' => config('app.debug') ? $e->getMessage() : 'Please try again later'
            ]
        ];
    }
}


    /** ------------------ Accounts ------------------ */
    public function listAccounts(User $user)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->get("https://mybusinessaccountmanagement.googleapis.com/v1/accounts");

        return $this->formatResponse($response);
    }

    /** ------------------ Locations ------------------ */
    public function listLocations(User $user, $accountId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->get("https://mybusinessbusinessinformation.googleapis.com/v1/accounts/$accountId/locations?pageSize=50&read_mask=name,store_code,title,phone_numbers,categories,storefront_address,website_uri,regular_hours,open_info,metadata,labels,language_code");

        return $this->formatResponse($response);
    }

    /** ------------------ Reviews ------------------ */
    public function listReviews(User $user, $accountId, $locationId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/reviews");

        return $this->formatResponse($response);
    }

    public function replyReview(User $user, $accountId, $locationId, $reviewId, $comment)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->put("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/reviews/$reviewId/reply", [
                'comment' => $comment
            ]);

        return $this->formatResponse($response);
    }

    public function updateReviewReply(User $user, $accountId, $locationId, $reviewId, $comment)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->put("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/reviews/$reviewId/reply", [
                'comment' => $comment
            ]);

        return $this->formatResponse($response);
    }

    public function deleteReviewReply(User $user, $accountId, $locationId, $reviewId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->delete("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/reviews/$reviewId/reply");

        return $this->formatResponse($response);
    }


    /** ------------------ Questions ------------------ */
    public function listQuestions(User $user, $locationId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->get("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions");

        return $this->formatResponse($response);
    }

    public function createQuestion(User $user, $locationId, $text)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->post("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions", [
                'text' => $text
            ]);

        return $this->formatResponse($response);
    }

    public function updateQuestion(User $user, $locationId, $questionId, $text)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->patch("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId?updateMask=text", [
                'text' => $text
            ]);

        return $this->formatResponse($response);
    }

    public function deleteQuestion(User $user, $locationId, $questionId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->delete("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId");

        return $this->formatResponse($response, [
            'message' => $response->successful() ? 'Question deleted successfully' : 'Failed to delete question'
        ]);
    }

    /** ------------------ Answers ------------------ */
    public function listAnswers(User $user, $locationId, $questionId)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->get("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId/answers");

        return $this->formatResponse($response);
    }

    public function createAnswer(User $user, $locationId, $questionId, $text)
    {
        $token = $this->getAccessToken($user);

        $response = Http::withToken($token)
            ->post("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId/answers:upsert", [
                'answer' => ['text' => $text]
            ]);

        return $this->formatResponse($response);
    }

    public function updateAnswer(User $user, $accountId, $locationId, $questionId, $answerId, $text)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->patch("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId/answers/$answerId?updateMask=text", [
            'text' => $text
        ]);

    return $this->formatResponse($response);
}

public function deleteAnswer(User $user, $accountId, $locationId, $questionId, $answerId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->delete("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions/$questionId/answers/$answerId");

    return $this->formatResponse($response);
}


    /** ------------------ Posts ------------------ */
    public function createPost(
    User $user,
    string $accountId,
    string $locationId,
    string $summary,
    ?string $imageUrl = null,
    string $topicType = 'STANDARD',
    array $eventData = []
) {
    $token = $this->getAccessToken($user);

    $payload = [
        'languageCode' => 'en-US',
        'summary'      => $summary,
        'topicType'    => $topicType,
    ];

    // ✅ Add media if image URL is provided
    if ($imageUrl) {
        $payload['media'] = [
            [
                'mediaFormat' => 'PHOTO',
                'sourceUrl'   => $imageUrl
            ]
        ];
    }

    // ✅ Add event data if provided
    if (!empty($eventData)) {
        $payload['event'] = $eventData;
    }

    $response = Http::withToken($token)
        ->post("https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/localPosts", $payload);

    return $this->formatResponse($response);
}


    public function listPosts(User $user, $accountId, $locationId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/localPosts");

    return $this->formatResponse($response);
}

public function getPost(User $user, $accountId, $locationId, $postId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/localPosts/$postId");

    return $this->formatResponse($response);
}

public function updatePost(User $user, $accountId, $locationId, $postId, $summary)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->patch("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/localPosts/$postId", [
            'summary' => $summary
        ]);

    return $this->formatResponse($response);
}

public function deletePost(User $user, $accountId, $locationId, $postId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->delete("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/localPosts/$postId");

    return $this->formatResponse($response);
}


    /** ------------------ Media ------------------ */
    public function listMedia(User $user, $accountId, $locationId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/media");

    return $this->formatResponse($response);
}

public function uploadMedia(User $user, $accountId, $locationId, $mediaFormat, $sourceUrl)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->post("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/media", [
            'mediaFormat' => $mediaFormat,
            'sourceUrl'   => $sourceUrl
        ]);

    return $this->formatResponse($response);
}
public function updateMedia(User $user, $accountId, $locationId, $mediaId, array $data)
{
    $token = $this->getAccessToken($user);

    $body = [];
    $updateMask = [];

    if (!empty($data['description'])) {
        $body['description'] = $data['description'];
        $updateMask[] = 'description';
    }

    if (!empty($data['category'])) {
        $body['locationAssociation'] = ['category' => $data['category']];
        $updateMask[] = 'locationAssociation.category';
    }

    $query = !empty($updateMask) ? '?updateMask=' . implode(',', $updateMask) : '';

    $response = Http::withToken($token)
        ->patch("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/media/$mediaId$query", $body);

    return $this->formatResponse($response);
}

public function deleteMedia(User $user, $accountId, $locationId, $mediaId)
{
    $token = $this->getAccessToken($user);

    $response = Http::withToken($token)
        ->delete("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/media/$mediaId");

    return $this->formatResponse($response);
}

public function getStats(User $user, $accountId, $locationId)
{
    $token = $this->getAccessToken($user);

    // Reviews
    $reviewsResponse = Http::withToken($token)
        ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/reviews");

    $reviewsData = $reviewsResponse->json();
    $totalReviews = $reviewsData['totalReviewCount'] ?? 0;

    $averageRating = $reviewsData['averageRating'] ?? 0;
    $unansweredReviews = 0;

    if (!empty($reviewsData['reviews'])) {
        foreach ($reviewsData['reviews'] as $review) {
            if (!isset($review['reviewReply'])) {
                $unansweredReviews++;
            }
        }
    }

    // Posts
    $postsResponse = Http::withToken($token)
        ->get("https://mybusiness.googleapis.com/v4/accounts/$accountId/locations/$locationId/localPosts");
    $postsData = $postsResponse->json();
    $totalPosts = isset($postsData['localPosts']) ? count($postsData['localPosts']) : 0;

    // Q&As
    $questionsResponse = Http::withToken($token)
        ->get("https://mybusinessqanda.googleapis.com/v1/locations/$locationId/questions");
    $questionsData = $questionsResponse->json();

    $totalQuestions = isset($questionsData['questions']) ? count($questionsData['questions']) : 0;
    $unansweredQuestions = 0;
    if (!empty($questionsData['questions'])) {
        foreach ($questionsData['questions'] as $q) {
            if (empty($q['topAnswers'])) {
                $unansweredQuestions++;
            }
        }
    }

    return [
        'success' => true,
        'data' => [
            'average_rating'      => $averageRating,
            'total_reviews'       => $totalReviews,
            'unanswered_reviews'  => $unansweredReviews,
            'total_posts'         => $totalPosts,
            'total_questions'     => $totalQuestions,
            'unanswered_questions'=> $unansweredQuestions,
        ]
    ];
}

    /** ------------------ Helper ------------------ */
    protected function formatResponse($response, $customData = null)
    {
        if ($response->successful()) {
            return [
                'success' => true,
                'data'    => $customData ?? $response->json()
            ];
        }

        return [
            'success' => false,
            'error'   => $response->json(),
            'status'  => $response->status()
        ];
    }

    // Helper
     private function parseGoogleApiError($errorBody, $statusCode)
    {
        if (isset($errorBody['error']['message'])) {
            $message = $errorBody['error']['message'];
            
            // Make error messages more user-friendly
            if (strpos($message, 'Permission denied') !== false) {
                return 'You don\'t have permission to access this location. Please ensure you have the necessary permissions in Google My Business.';
            }
            
            if (strpos($message, 'NOT_FOUND') !== false || $statusCode === 404) {
                return 'The requested location was not found. Please check the location ID and try again.';
            }
            
            if (strpos($message, 'INVALID_ARGUMENT') !== false) {
                return 'Invalid location ID format. Please provide a valid Google My Business location ID.';
            }
            
            if (strpos($message, 'UNAUTHENTICATED') !== false || $statusCode === 401) {
                return 'Authentication failed. Please reconnect your Google My Business account.';
            }
            
            if (strpos($message, 'QUOTA_EXCEEDED') !== false || $statusCode === 429) {
                return 'API quota exceeded. Please try again later or contact support.';
            }
            
            return $message;
        }
        
        // Default error messages based on status code
        switch ($statusCode) {
            case 400:
                return 'Invalid request. Please check the location ID format.';
            case 401:
                return 'Authentication required. Please reconnect your Google account.';
            case 403:
                return 'Access forbidden. You don\'t have permission to access this resource.';
            case 404:
                return 'Location not found. Please verify the location ID.';
            case 429:
                return 'Too many requests. Please wait a moment and try again.';
            case 500:
                return 'Google My Business service error. Please try again later.';
            case 503:
                return 'Google My Business service is temporarily unavailable. Please try again later.';
            default:
                return 'An error occurred while fetching location data from Google My Business.';
        }
    }

    // Get GMB Location MultiMetrics
    /**
 * Fetch Google Business Performance Metrics
 */
public function fetchMetrics(User $user, string $locationId, string $startDate, string $endDate)
{
    try {
        $token = $this->getAccessToken($user);
        
        // Parse dates
        [$startYear, $startMonth, $startDay] = explode('-', $startDate);
        [$endYear, $endMonth, $endDay] = explode('-', $endDate);
        
        // Build URL
        $metrics = [
            'WEBSITE_CLICKS', 
            'CALL_CLICKS', 
            'BUSINESS_IMPRESSIONS_DESKTOP_MAPS', 
            'BUSINESS_IMPRESSIONS_DESKTOP_SEARCH', 
            'BUSINESS_IMPRESSIONS_MOBILE_MAPS', 
            'BUSINESS_IMPRESSIONS_MOBILE_SEARCH', 
            'BUSINESS_DIRECTION_REQUESTS'
        ];
        
        $url = "https://businessprofileperformance.googleapis.com/v1/locations/{$locationId}:fetchMultiDailyMetricsTimeSeries";
        $query = array_map(fn($m) => "dailyMetrics={$m}", $metrics);
        $query[] = "dailyRange.startDate.year={$startYear}&dailyRange.startDate.month={$startMonth}&dailyRange.startDate.day={$startDay}";
        $query[] = "dailyRange.endDate.year={$endYear}&dailyRange.endDate.month={$endMonth}&dailyRange.endDate.day={$endDay}";
        $url .= '?' . implode('&', $query);
        
        // Call API
        $response = Http::timeout(30)->withToken($token)->get($url);
        
        if ($response->failed()) {
            $errorBody = $response->json();
            
            Log::error('Google Business Metrics API Error', [
                'location_id' => $locationId,
                'status' => $response->status(),
                'error' => $errorBody
            ]);
            
            // Return actual Google error message
            $errorMessage = $errorBody['error']['message'] ?? 'Failed to fetch metrics from Google API';
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'status' => $response->status()
            ];
        }
        
        $data = $response->json();
        
        // Calculate counts
        $counts = [];
        foreach ($data['multiDailyMetricTimeSeries'][0]['dailyMetricTimeSeries'] ?? [] as $series) {
            $metricName = $series['dailyMetric'];
            $total = 0;
            
            foreach ($series['timeSeries']['datedValues'] ?? [] as $dateValue) {
                $total += (int)($dateValue['value'] ?? 0);
            }
            
            $counts[$metricName] = $total;
        }
        
        return [
            'success' => true,
            'data' => $data,
            'counts' => $counts
        ];
        
    } catch (\Exception $e) {
        Log::error('Google Business Metrics Error', [
            'message' => $e->getMessage(),
            'location_id' => $locationId ?? 'unknown'
        ]);
        
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}
}
