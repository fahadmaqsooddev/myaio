<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BrightLocalKeywordTracking;
use App\Models\GoogleBusinessProfile;
use App\Models\CitationCampaign;
use App\Models\Profile;
use App\Models\User;
use App\Models\BrightLocalLocation;
use App\Models\KeywordReportRun;
use App\Models\KeywordReportGridPoint;
use App\Models\KeywordReportCompetitor;
use App\Models\KeywordReportPointCompetitor;
use Carbon\Carbon;
use App\Services\BrightLocalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;



class SeoHeatmapController extends Controller
{
    private $apiKey;
    private $baseUrl;
    private $brightLocalService;

    public function __construct(BrightLocalService $brightLocalService)
    {
        $this->apiKey             = env('BRIGHTLOCAL_API_KEY');
        $this->baseUrl            = 'https://api.brightlocal.com';
        $this->brightLocalService = $brightLocalService;

        set_time_limit(300);
    }

    /**
     * Create LSG report with new duplicate location strategy
     */
    public function createLsgReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id'         => 'required|integer|exists:profile,id',
            'keyword'            => 'required|string|max:255',
            'grid_size'          => 'required|string|in:3x3,5x5,7x7',
            'grid_point_spacing' => [
                'required',
                'string',
                'regex:/^([0-9]|10)(\.[0-9]+)?mi$/',
            ],
            'schedule'           => 'required|string|in:adhoc,weekly,monthly',
            'day_of_month'       => 'required_if:schedule,monthly|nullable|integer|min:1|max:31',
            'day_of_week'        => 'required_if:schedule,weekly|nullable|string|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'run_time'           => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your input and try again',
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $profile = Profile::find($request->profile_id);

            if (! $profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profile not found',
                ], 404);
            }
            $publicBusinessName = $profile->public_business_name;


// Check if base location exists
$gmbData = GoogleBusinessProfile::where('profile_id', $profile->id)->first();

if (!$gmbData || !$gmbData->place_id) {
    DB::rollback();
    return response()->json([
        'success' => false,
        'message' => 'Google Business Profile not found. Please import your GMB first.',
    ], 400);
}

// Check if BrightLocal location already exists for this GMB
$existingBrightLocal = BrightLocalLocation::where('google_business_profile_id', $gmbData->id)->first();

if ($existingBrightLocal) {
    // Use existing location
    $originalLocationId = $existingBrightLocal->brightlocal_location_id;
    
    Log::info('Using existing BrightLocal location', ['location_id' => $originalLocationId]);
} else {
    // Create new BrightLocal location
    $user = User::find($profile->user_id);
    
    // Get address directly from profile columns
if (!$profile->street_address || !$profile->city || !$profile->state || !$profile->zip_code) {
    DB::rollback();
    return response()->json([
        'success' => false,
        'message' => 'Incomplete address information. Please update your profile with complete address details.',
    ], 400);
}

$states = $this->brightLocalService->getStatesArray();
$stateToCode = array_flip($states);
$stateCode = $stateToCode[$profile->state] ?? null;

if (!$stateCode) {
    DB::rollback();
    return response()->json([
        'success' => false,
        'message' => 'Invalid state name: ' . $profile->state,
    ], 400);
}

$addressParts = [
    'street' => $profile->street_address,
    'city' => $profile->city,
    'state' => $profile->state,
    'state_code' => $stateCode,      // Derived state code like "IA"
    'zip' => $profile->zip_code,
];
    
    // Format phone - prefer GMB phone
    $phone = $gmbData->formatted_phone_number ?? $user->secondary_phone_number ?? '';
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) == 10) {
        $phone = '+1' . $phone;
    } elseif (strlen($phone) == 11 && substr($phone, 0, 1) == '1') {
        $phone = '+' . $phone;
    } else {
        $phone = '+13235551234';
    }
    
    // Generate unique location reference
    $locationReference = 'LOC-' . $gmbData->id . '-' . strtoupper(substr(md5(time()), 0, 8));
    
    // Prepare location data
    $locationData = [
        'business_name' => $gmbData->name ?? $profile->public_business_name,
        'location_reference' => $locationReference,
        'country' => 'USA',
'address' => [
    'address1' => $addressParts['street'],
    'city'     => $addressParts['city'],
    'region'   => $addressParts['state'],  // Full state name like "Texas"
    'region_code' => $addressParts['state_code'],  // e.g., "IA"
    'postcode' => $addressParts['zip'],
],
        'telephone' => $phone,
        'urls' => [
            'website_url' => $gmbData->website ?? $profile->web
        ],
    ];

    // Determine business category - GMB first, then profile fallback
$categoryId = null;
$gmbCategoryName = $gmbData->gmb_category ?? null;

if ($gmbCategoryName) {
    $matchedCategory = DB::table('brightlocal_business_categories')
        ->where('name', 'LIKE', '%' . $gmbCategoryName . '%')
        ->first();

    if ($matchedCategory) {
        $categoryId = $matchedCategory->id;
        Log::info('Category matched from GMB', [
            'gmb_category'   => $gmbCategoryName,
            'brightlocal_id' => $categoryId,
        ]);
    }
}

// Fallback: Profile's business_category field
if (!$categoryId && $profile->business_category) {
    $profileCategory = DB::table('brightlocal_business_categories')
        ->where('name', 'LIKE', '%' . $profile->business_industry . '%')
        ->first();
    
    if ($profileCategory) {
        $categoryId = $profileCategory->id;
        Log::info('Category matched from profile', [
            'profile_category' => $profile->business_industry,
            'brightlocal_id' => $categoryId
        ]);
    }
}

// If no category found, return error
if (!$categoryId) {
    DB::rollback();
    
    $errorDetails = [];
    if ($gmbData->categories) {
        $gmbCategories = is_string($gmbData->categories) 
            ? json_decode($gmbData->categories, true) 
            : $gmbData->categories;
        $errorDetails['gmb_category'] = $gmbCategories['primaryCategory']['displayName'] ?? 'Unknown';
    }
    $errorDetails['profile_category'] = $profile->business_category ?? 'Not set';
    
    Log::error('No matching BrightLocal category found', $errorDetails);
    
    return response()->json([
        'success' => false,
        'message' => 'Unable to match your business category with BrightLocal categories. Please update your business category in your profile settings.',
        'details' => $errorDetails
    ], 400);
}
    
    // Create location with storage
    $baseLocationResponse = $this->brightLocalService->createLocationFromPlaceIdWithStorage(
        $gmbData->place_id,
        $categoryId,
        $gmbData->is_service_area ?? false,
        $gmbData->latitude,
        $gmbData->longitude,
        $locationData,
        
        $gmbData->id // GMB Profile ID for storage
    );
    
    if (!$baseLocationResponse['success']) {
        DB::rollback();
        Log::error('Failed to create BrightLocal base location', [
            'profile_id' => $profile->id,
            'gmb_id' => $gmbData->id,
            'error' => $baseLocationResponse['error']
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create BrightLocal location. Please try again.',
            'error' => $baseLocationResponse['error'] ?? null,
        ], 500);
    }
    
    $originalLocationId = $baseLocationResponse['location_id'];
    
    sleep(10);

    Log::info('BrightLocal base location created successfully', [
        'profile_id' => $profile->id,
        'location_id' => $originalLocationId,
        'gmb_id' => $gmbData->id
    ]);
}

$businessCoordinates = null;

if (isset($existingBrightLocal) && $existingBrightLocal && $existingBrightLocal->latitude && $existingBrightLocal->longitude) {
    $businessCoordinates = [
        'latitude' => (float) $existingBrightLocal->latitude,
        'longitude' => (float) $existingBrightLocal->longitude,
    ];
    Log::info('Using coordinates from BrightLocal location table', $businessCoordinates);
} 
// Otherwise use GMB coordinates (which we always have)
elseif ($gmbData->latitude && $gmbData->longitude) {
    $businessCoordinates = [
        'latitude' => (float) $gmbData->latitude,
        'longitude' => (float) $gmbData->longitude,
    ];
    Log::info('Using coordinates from GMB profile', $businessCoordinates);
}

// Check if keyword already exists
$existingKeyword = BrightLocalKeywordTracking::where('profile_id', $profile->id)
    ->where('keyword', $request->keyword)
    ->first();

            // if ($existingKeyword) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'This keyword is already being tracked for your business',
            //     ], 409);
            // }

            // Create duplicate location
            $keywordIdentifier         = substr(md5($request->keyword . time()), 0, 8);
            $duplicateLocationResponse = $this->brightLocalService->createDuplicateLocation(
                $originalLocationId,
                $keywordIdentifier
            );

            if (! $duplicateLocationResponse['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create tracking location. Please try again',
                ], 500);
            }

            $duplicateLocationId = $duplicateLocationResponse['location_id'];

            sleep(10);

            // Prepare report payload
            $reportPayload = [
                'location_id'        => $duplicateLocationId,
                'grid_size'          => $request->grid_size,
                'grid_point_spacing' => $request->grid_point_spacing,
                'keywords'           => [$request->keyword],
                'schedule'           => $request->schedule,
            ];

            if ($businessCoordinates) {
                $reportPayload['business_latitude']  = $businessCoordinates['latitude'];
                $reportPayload['business_longitude'] = $businessCoordinates['longitude'];
            }

            if ($request->schedule === 'weekly') {
                $reportPayload['day_of_week'] = $request->day_of_week;
            } elseif ($request->schedule === 'monthly') {
                $reportPayload['day_of_month'] = $request->day_of_month;
            }

            if ($request->run_time) {
                $reportPayload['run_time'] = $request->run_time;
            }

            // Create report
            $createReportResponse = $this->brightLocalService->createLsgReport($reportPayload);

            if (! $createReportResponse['success']) {
                // Cleanup duplicate location
                $this->brightLocalService->deleteLocation($duplicateLocationId);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create tracking report. Please try again',
                ], 500);
            }

            $reportData = $createReportResponse['data'];
            $reportId   = $reportData['report_id'];

            // Get keyword ID
            $reportDetailsResponse = $this->brightLocalService->getReportDetails($reportId);

            if (! $reportDetailsResponse['success']) {
                // Cleanup on failure
                $this->brightLocalService->deleteLsgReport($reportId);
                $this->brightLocalService->deleteLocation($duplicateLocationId);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to initialize keyword tracking. Please try again',
                ], 500);
            }

            $keywordId     = null;
            $creditsPerRun = $reportDetailsResponse['data']['credits_per_run'] ?? null;

            foreach ($reportDetailsResponse['data']['keywords'] ?? [] as $kw) {
                if ($kw['keyword'] === $request->keyword) {
                    $keywordId = $kw['id'];
                    break;
                }
            }

            $runResponse = $this->brightLocalService->runReport($reportId);

            if (! $runResponse['success']) {
                Log::warning('Failed to trigger initial report run', [
                    'report_id' => $reportId,
                    'error'     => $runResponse,
                ]);
            }

            $tracking = BrightLocalKeywordTracking::create([
                'profile_id'              => $profile->id,
                'original_location_id'    => $originalLocationId,
                'keyword'                 => $request->keyword,
                'brightlocal_location_id' => $duplicateLocationId,
                'brightlocal_report_id'   => $reportId,
                'brightlocal_keyword_id'  => $keywordId,
                'grid_size'               => $request->grid_size,
                'grid_point_spacing'      => $request->grid_point_spacing,
                'schedule_type'           => $request->schedule,
                'day_of_week'             => $request->day_of_week,
                'day_of_month'            => $request->day_of_month,
                'run_time'                => $request->run_time,
                'credits_per_run'         => $creditsPerRun,
                'is_active'               => true,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Keyword tracking has been set up successfully',
                'data'    => [
                    'tracking_id'     => $tracking->id,
                    'keyword'         => $tracking->keyword,
                    'report_id'       => $reportId,
                    'location_id'     => $duplicateLocationId,
                    'credits_per_run' => $creditsPerRun,
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Create Report Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
 * Get heatmap data for a keyword with event-driven caching
 */
public function getKeywordHeatmap($id)
{
    try {
        $tracking = BrightLocalKeywordTracking::find($id);

        if (!$tracking) {
            return response()->json([
                'success' => false,
                'message' => 'Keyword tracking not found',
            ], 404);
        }

        // Check for existing runs in database
        $latestStoredRun = KeywordReportRun::where('keyword_tracking_id', $tracking->id)
            ->orderBy('brightlocal_run_id', 'desc')
            ->first();

        // Check if we recently checked the API (5-minute cache)
       $shouldCheckApi = true;
if ($latestStoredRun && $latestStoredRun->api_last_checked) {
    $minutesSinceLastCheck = $latestStoredRun->api_last_checked->diffInMinutes(now());
    
    // If status is running, check more frequently (every 30 seconds)
    if ($latestStoredRun->status === 'running') {
        $secondsSinceLastCheck = $latestStoredRun->api_last_checked->diffInSeconds(now());
        $shouldCheckApi = $secondsSinceLastCheck >= 5;
    } else {
        // For finished status, use 5-minute cache
        $shouldCheckApi = $minutesSinceLastCheck >= 5;
    }
}

        // Make lightweight API check if needed
        $currentBrightLocalRunId = null;
        if ($shouldCheckApi) {
            try {
                $reportDetails = $this->brightLocalService->getReportDetails($tracking->brightlocal_report_id);
                
                if ($reportDetails['success']) {
                    $currentBrightLocalRunId = $reportDetails['data']['last_run_id'] ?? null;
                    
                    if ($latestStoredRun) {
                        $latestStoredRun->update(['api_last_checked' => now()]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('Failed to check BrightLocal for new runs', ['error' => $e->getMessage()]);
            }
        }

        // Determine if we need to fetch new data
       $needToFetchNewRun = false;
$needToUpdateExistingRun = false;

if (!$latestStoredRun) {
    $needToFetchNewRun = true;
} elseif ($currentBrightLocalRunId && $currentBrightLocalRunId != $latestStoredRun->brightlocal_run_id) {
    $needToFetchNewRun = true;
} elseif ($latestStoredRun->status === 'running' && $shouldCheckApi) {
    // If current status is running and enough time has passed, check for updates
    $needToUpdateExistingRun = true;
}

        // Fetch and store new run if needed
        if ($needToFetchNewRun) {
            DB::beginTransaction();
            try {
                $response = $this->brightLocalService->getLatestKeywordRun(
                    $tracking->brightlocal_report_id,
                    $tracking->brightlocal_keyword_id
                );

                if (!$response['success']) {
                    DB::rollback();
                    
                    if ($response['error'] === 'not_ready') {
                        return response()->json([
                            'success' => false,
                            'message' => 'Heatmap data is being generated. Please check back in a few minutes',
                        ], 202);
                    }

                    if ($latestStoredRun) {
                        Log::warning('Failed to fetch new run, using cached data');
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Unable to retrieve heatmap data. Please try again later',
                        ], 500);
                    }
                } else {
                    $runData = $response['data'];
                    
                    // Create new run record
                    $newRun = KeywordReportRun::create([
                        'keyword_tracking_id' => $tracking->id,
                        'brightlocal_run_id' => $runData['run_id'],
                        'status' => $runData['status'] ?? 'finished',
                        'start_date' => isset($runData['start_date']) ? Carbon::parse($runData['start_date']) : null,
                        'end_date' => isset($runData['end_date']) ? Carbon::parse($runData['end_date']) : null,
                        'grid_url' => $runData['grid_url'] ?? null,
                        'avg_rank' => $runData['summary']['avg_rank'] ?? null,
                        'num_points' => $runData['summary']['num_points'] ?? 0,
                        'num_high_ranking_points' => $runData['summary']['num_high_ranking_points'] ?? 0,
                        'num_med_ranking_points' => $runData['summary']['num_med_ranking_points'] ?? 0,
                        'num_low_ranking_points' => $runData['summary']['num_low_ranking_points'] ?? 0,
                        'api_last_checked' => now(),
                    ]);

                    // Store grid points
                    if (isset($runData['grid_points']) && is_array($runData['grid_points'])) {
                        foreach ($runData['grid_points'] as $point) {
                            KeywordReportGridPoint::create([
                                'report_run_id' => $newRun->id,
                                'point_id' => $point['point_id'],
                                'latitude' => $point['latitude'],
                                'longitude' => $point['longitude'],
                                'rank' => $point['rank'] ?? null,
                                'created_at' => now(),
                            ]);
                        }
                    }

                    DB::commit();
                    $latestStoredRun = $newRun;
                }
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Failed to store new run data', ['error' => $e->getMessage()]);
                
                if (!$latestStoredRun) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to process heatmap data',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }
        }

        // Update existing run if it was in running status
if ($needToUpdateExistingRun && $latestStoredRun) {
    DB::beginTransaction();
    try {
        $response = $this->brightLocalService->getLatestKeywordRun(
            $tracking->brightlocal_report_id,
            $tracking->brightlocal_keyword_id
        );

        if ($response['success']) {
            $runData = $response['data'];
            
            // Check if status has changed from running to finished
            if ($runData['status'] !== 'running' && $latestStoredRun->status === 'running') {
                // Update the existing run with complete data
                $latestStoredRun->update([
                    'status' => $runData['status'] ?? 'finished',
                    'end_date' => isset($runData['end_date']) ? Carbon::parse($runData['end_date']) : $latestStoredRun->end_date,
                    'avg_rank' => $runData['summary']['avg_rank'] ?? $latestStoredRun->avg_rank,
                    'num_points' => $runData['summary']['num_points'] ?? $latestStoredRun->num_points,
                    'num_high_ranking_points' => $runData['summary']['num_high_ranking_points'] ?? 0,
                    'num_med_ranking_points' => $runData['summary']['num_med_ranking_points'] ?? 0,
                    'num_low_ranking_points' => $runData['summary']['num_low_ranking_points'] ?? 0,
                    'api_last_checked' => now(),
                ]);

                // Delete old grid points and insert new ones
                KeywordReportGridPoint::where('report_run_id', $latestStoredRun->id)->delete();
                
                if (isset($runData['grid_points']) && is_array($runData['grid_points'])) {
                    foreach ($runData['grid_points'] as $point) {
                        KeywordReportGridPoint::create([
                            'report_run_id' => $latestStoredRun->id,
                            'point_id' => $point['point_id'],
                            'latitude' => $point['latitude'],
                            'longitude' => $point['longitude'],
                            'rank' => $point['rank'] ?? null,
                            'created_at' => now(),
                        ]);
                    }
                }
                
                Log::info('Updated running report to finished status', [
                    'run_id' => $latestStoredRun->brightlocal_run_id,
                    'keyword_id' => $tracking->id
                ]);
            } else {
                // Just update the last checked time
                $latestStoredRun->update(['api_last_checked' => now()]);
            }
            
            DB::commit();
            $latestStoredRun->refresh();
            $latestStoredRun->load('gridPoints');
        } else {
            // Just update the last checked time even if API call failed
            $latestStoredRun->update(['api_last_checked' => now()]);
            DB::commit();
        }
    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Failed to update running report', ['error' => $e->getMessage()]);
        
        // Update last checked time to prevent rapid retries
        $latestStoredRun->update(['api_last_checked' => now()]);
    }
}

        // Prepare response from stored data
        if (!$latestStoredRun) {
            return response()->json([
                'success' => false,
                'message' => 'No heatmap data available',
            ], 404);
        }

        $latestStoredRun->load('gridPoints');

        return response()->json([
            'success' => true,
            'message' => 'Heatmap data retrieved successfully',
            'data' => [
                'keyword' => $tracking->keyword,
                'grid_size' => $tracking->grid_size,
                'grid_spacing' => $tracking->grid_point_spacing,
                'keyword_id' => $tracking->brightlocal_keyword_id,
                'report_id' => $tracking->brightlocal_report_id,
                'heatmap_data' => [
                    'run_id' => $latestStoredRun->brightlocal_run_id,
                    'status' => $latestStoredRun->status,
                    'keyword' => $tracking->keyword,
                    'start_date' => $latestStoredRun->start_date ? $latestStoredRun->start_date->format('Y-m-d H:i:s') : null,
                    'end_date' => $latestStoredRun->end_date ? $latestStoredRun->end_date->format('Y-m-d H:i:s') : null,
                    'grid_url' => $latestStoredRun->grid_url,
                    'summary' => [
                        'avg_rank' => (float) $latestStoredRun->avg_rank,  // ADD (float) cast
                        'num_points' => $latestStoredRun->num_points,
                        'num_high_ranking_points' => $latestStoredRun->num_high_ranking_points,
                        'num_med_ranking_points' => $latestStoredRun->num_med_ranking_points,
                        'num_low_ranking_points' => $latestStoredRun->num_low_ranking_points,
                    ],
                    'grid_points' => $latestStoredRun->gridPoints->map(function ($point) {
                        return [
                            'point_id' => $point->point_id,
                            'latitude' => (float) $point->latitude,   // ADD (float) cast
                            'longitude' => (float) $point->longitude, // ADD (float) cast
                            'rank' => (int) $point->rank,           
                        ];
                    })->toArray(),
                ],
            ],
        ], 200);

    } catch (\Exception $e) {
        Log::error('Get Heatmap Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve heatmap data',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

    /**
     * Update keyword configuration
     */
    public function updateKeywordConfig(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'grid_size'          => 'nullable|string|in:3x3,5x5,7x7',
            'grid_point_spacing' => 'nullable|string|regex:/^([0-9]|10)(\.[0-9]+)?mi$/',
            'schedule'           => 'nullable|string|in:adhoc,weekly,monthly',
            'day_of_month'       => 'required_if:schedule,monthly|nullable|integer|min:1|max:31',
            'day_of_week'        => 'required_if:schedule,weekly|nullable|string|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'run_time'           => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your input and try again',
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $tracking = BrightLocalKeywordTracking::find($id);

            if (! $tracking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keyword tracking not found',
                ], 404);
            }

            // Prepare update payload
            $updatePayload = [];

            if ($request->has('grid_size')) {
                $updatePayload['grid_size'] = $request->grid_size;
            }

            if ($request->has('grid_point_spacing')) {
                $updatePayload['grid_point_spacing'] = $request->grid_point_spacing;
            }

            if ($request->has('schedule')) {
                $updatePayload['schedule'] = $request->schedule;

                if ($request->schedule === 'weekly') {
                    $updatePayload['day_of_week'] = $request->day_of_week;
                } elseif ($request->schedule === 'monthly') {
                    $updatePayload['day_of_month'] = $request->day_of_month;
                }
            }

            if ($request->has('run_time')) {
                $updatePayload['run_time'] = $request->run_time;
            }

            if (empty($updatePayload)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No changes to update',
                ], 400);
            }

            // Update report in BrightLocal
            $updateResponse = $this->brightLocalService->updateLsgReport(
                $tracking->brightlocal_report_id,
                $updatePayload
            );

            if (! $updateResponse['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update tracking configuration. Please try again',
                ], 500);
            }

            // Update database
            $tracking->update([
                'grid_size'          => $request->grid_size ?? $tracking->grid_size,
                'grid_point_spacing' => $request->grid_point_spacing ?? $tracking->grid_point_spacing,
                'schedule_type'      => $request->schedule ?? $tracking->schedule_type,
                'day_of_week'        => $request->schedule === 'weekly' ? $request->day_of_week : null,
                'day_of_month'       => $request->schedule === 'monthly' ? $request->day_of_month : null,
                'run_time'           => $request->run_time ?? $tracking->run_time,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Keyword configuration updated successfully',
                'data'    => $tracking->fresh(),
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Update Keyword Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update configuration',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete keyword tracking
     */
public function deleteKeyword($id)
{
    DB::beginTransaction();

    try {
        $tracking = BrightLocalKeywordTracking::find($id);

        if (!$tracking) {
            return response()->json([
                'success' => false,
                'message' => 'Keyword tracking not found',
            ], 404);
        }

        // Delete all related data from database first
        
        // 1. Delete all keyword report runs and related data
        $reportRuns = KeywordReportRun::where('keyword_tracking_id', $tracking->id)->get();
        
        foreach ($reportRuns as $run) {
            // Delete grid points and their competitors
            $gridPoints = KeywordReportGridPoint::where('report_run_id', $run->id)->get();
            
            foreach ($gridPoints as $point) {
                // Delete point competitors
                KeywordReportPointCompetitor::where('grid_point_id', $point->id)->delete();
            }
            
            // Delete grid points
            KeywordReportGridPoint::where('report_run_id', $run->id)->delete();
            
            // Delete competitors
            KeywordReportCompetitor::where('report_run_id', $run->id)->delete();
        }
        
        // Delete all runs
        KeywordReportRun::where('keyword_tracking_id', $tracking->id)->delete();

        // 2. Delete from BrightLocal
        try {
            // Delete report from BrightLocal
            if ($tracking->brightlocal_report_id) {
                $this->brightLocalService->deleteLsgReport($tracking->brightlocal_report_id);
            }

            // Delete duplicate location from BrightLocal
            if ($tracking->brightlocal_location_id) {
                $this->brightLocalService->deleteLocation($tracking->brightlocal_location_id);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to delete from BrightLocal, continuing with local deletion', [
                'error' => $e->getMessage(),
                'report_id' => $tracking->brightlocal_report_id,
                'location_id' => $tracking->brightlocal_location_id
            ]);
        }

        // 3. Delete the keyword tracking record
        $tracking->delete();

        DB::commit();

        Log::info('Keyword and all related data deleted successfully', [
            'keyword_id' => $id,
            'keyword' => $tracking->keyword,
            'report_runs_deleted' => $reportRuns->count()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Keyword tracking and all related data removed successfully',
        ], 200);

    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Delete Keyword Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to remove keyword tracking',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

    /**
     * Manual run report
     */
    public function runKeywordReport($id)
    {
        try {
            $tracking = BrightLocalKeywordTracking::find($id);

            if (! $tracking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keyword tracking not found',
                ], 404);
            }

            $response = $this->brightLocalService->runReport($tracking->brightlocal_report_id);

            if (! $response['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to run report. Please try again later',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Report is now running. Data will be available in a few minutes',
                'data'    => $response['data'],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Run Report Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to run report',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function listKeywords($profileId)
{
    try {
        Log::info('Listing keywords for business:', ['profile_id' => $profileId]);

        $keywords = BrightLocalKeywordTracking::where('profile_id', $profileId)
    ->where('is_active', true)
    ->orderBy('created_at', 'desc')
    ->get();

        Log::info('Found keywords:', ['count' => $keywords->count()]);

        if ($keywords->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No keywords found for this business',
                'data'    => [],
            ], 200);
        }

        $keywordsWithStats = [];

        foreach ($keywords as $keyword) {
            try {
                Log::info('Processing keyword:', ['id' => $keyword->id, 'keyword' => $keyword->keyword]);

                // Get latest run from database first
                $latestStoredRun = KeywordReportRun::where('keyword_tracking_id', $keyword->id)
                    ->orderBy('brightlocal_run_id', 'desc')
                    ->first();

                $lastRunId = null;
                $runData = null;

                // Check if we need to update a "running" status
if ($latestStoredRun && $latestStoredRun->status === 'running') {
    $secondsSinceLastCheck = $latestStoredRun->api_last_checked 
        ? $latestStoredRun->api_last_checked->diffInSeconds(now()) 
        : PHP_INT_MAX;
    
    // Only check API if more than 30 seconds have passed
    if ($secondsSinceLastCheck > 30) {
        try {
            $response = $this->brightLocalService->getLatestKeywordRun(
                $keyword->brightlocal_report_id,
                $keyword->brightlocal_keyword_id
            );
            
            if ($response['success']) {
                $apiRunData = $response['data'];
                
                // Check if status has changed from running to finished
                if ($apiRunData['status'] !== 'running') {
                    // Update the existing run with complete data
                    $latestStoredRun->update([
                        'status' => $apiRunData['status'] ?? 'finished',
                        'end_date' => isset($apiRunData['end_date']) ? Carbon::parse($apiRunData['end_date']) : $latestStoredRun->end_date,
                        'avg_rank' => $apiRunData['summary']['avg_rank'] ?? 0,
                        'num_points' => $apiRunData['summary']['num_points'] ?? 0,
                        'num_high_ranking_points' => $apiRunData['summary']['num_high_ranking_points'] ?? 0,
                        'num_med_ranking_points' => $apiRunData['summary']['num_med_ranking_points'] ?? 0,
                        'num_low_ranking_points' => $apiRunData['summary']['num_low_ranking_points'] ?? 0,
                        'api_last_checked' => now(),
                    ]);
                    
                    // Delete old grid points and insert new ones
                    // Delete old grid points and insert new ones
DB::beginTransaction();
try {
    KeywordReportGridPoint::where('report_run_id', $latestStoredRun->id)->delete();
    
    if (isset($apiRunData['grid_points']) && is_array($apiRunData['grid_points'])) {
        foreach ($apiRunData['grid_points'] as $point) {
            KeywordReportGridPoint::create([
                'report_run_id' => $latestStoredRun->id,
                'point_id' => $point['point_id'],
                'latitude' => $point['latitude'],
                'longitude' => $point['longitude'],
                'rank' => $point['rank'] ?? null,
                'created_at' => now(),
            ]);
        }
    }
    DB::commit();
} catch (\Exception $e) {
    DB::rollback();
    Log::error('Failed to update grid points', ['error' => $e->getMessage()]);
}
                    
                    // Refresh the model to get updated data
$latestStoredRun->refresh()->load('gridPoints');
                     
                    Log::info('Updated running report to finished in list view', [
                        'keyword_id' => $keyword->id,
                        'run_id' => $latestStoredRun->brightlocal_run_id
                    ]);
                } else {
                    // Still running, just update the last checked time
                    $latestStoredRun->update(['api_last_checked' => now()]);
                }
            } else {
                // API call failed, update last checked to prevent rapid retries
                $latestStoredRun->update(['api_last_checked' => now()]);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to check status update in list view', [
                'keyword_id' => $keyword->id,
                'error' => $e->getMessage()
            ]);
            // Update last checked to prevent rapid retries
            if ($latestStoredRun->exists) {
                $latestStoredRun->update(['api_last_checked' => now()]);
            }
        }
    }
}

                if ($latestStoredRun) {
                    // Use stored data
                    $lastRunId = $latestStoredRun->brightlocal_run_id;
                    
                    $runData = [
                        'run_id' => $latestStoredRun->brightlocal_run_id,
                        'status' => $latestStoredRun->status,
                        'keyword' => $keyword->keyword,
                        'start_date' => $latestStoredRun->start_date ? $latestStoredRun->start_date->format('Y-m-d H:i:s') : null,
                        'end_date' => $latestStoredRun->end_date ? $latestStoredRun->end_date->format('Y-m-d H:i:s') : null,
                        'grid_url' => $latestStoredRun->grid_url,
                        'summary' => [
                            'avg_rank' => (float) $latestStoredRun->avg_rank,
                            'num_points' => $latestStoredRun->num_points,
                            'num_high_ranking_points' => $latestStoredRun->num_high_ranking_points,
                            'num_med_ranking_points' => $latestStoredRun->num_med_ranking_points,
                            'num_low_ranking_points' => $latestStoredRun->num_low_ranking_points,
                        ],
                        'grid_points' => $latestStoredRun->gridPoints->map(function ($point) {
                            return [
                                'point_id' => $point->point_id,
                                'latitude' => (float) $point->latitude,
                                'longitude' => (float) $point->longitude,
                                'rank' => $point->rank,
                            ];
                        })->toArray(),
                    ];
                } else {
                    // No stored data, check if report exists in BrightLocal
                    try {
                        $reportDetails = $this->brightLocalService->getReportDetails($keyword->brightlocal_report_id);
                        if ($reportDetails['success']) {
                            $lastRunId = $reportDetails['data']['last_run_id'] ?? null;
                        }
                    } catch (\Exception $e) {
                        Log::warning('Failed to check report details', ['error' => $e->getMessage()]);
                    }
                }

                $keywordData = [
                    'id'                      => $keyword->id,
                    'keyword'                 => $keyword->keyword,
                    'grid_size'               => $keyword->grid_size,
                    'grid_point_spacing'      => $keyword->grid_point_spacing,
                    'schedule_type'           => $keyword->schedule_type,
                    'day_of_week'             => $keyword->day_of_week,
                    'day_of_month'            => $keyword->day_of_month,
                    'run_time'                => $keyword->run_time,
                    'credits_per_run'         => $keyword->credits_per_run,
                    'brightlocal_report_id'   => $keyword->brightlocal_report_id,
                    'brightlocal_keyword_id'  => $keyword->brightlocal_keyword_id,
                    'brightlocal_location_id' => $keyword->brightlocal_location_id,
                    'last_run_id'             => $lastRunId,
                    'run_data'                => $runData,
                    'is_active'               => $keyword->is_active,
                    'created_at'              => $keyword->created_at,
                    'updated_at'              => $keyword->updated_at,
                ];

                Log::info('Keyword processed successfully:', ['keyword_id' => $keyword->id]);
                $keywordsWithStats[] = $keywordData;

            } catch (\Exception $e) {
                Log::error('Error processing keyword:', [
                    'keyword_id' => $keyword->id,
                    'error'      => $e->getMessage(),
                ]);

                // Still include complete keyword data even if processing fails
                $keywordsWithStats[] = [
                    'id'                      => $keyword->id,
                    'keyword'                 => $keyword->keyword,
                    'grid_size'               => $keyword->grid_size,
                    'grid_point_spacing'      => $keyword->grid_point_spacing,
                    'schedule_type'           => $keyword->schedule_type,
                    'day_of_week'             => $keyword->day_of_week,
                    'day_of_month'            => $keyword->day_of_month,
                    'run_time'                => $keyword->run_time,
                    'credits_per_run'         => $keyword->credits_per_run,
                    'brightlocal_report_id'   => $keyword->brightlocal_report_id,
                    'brightlocal_keyword_id'  => $keyword->brightlocal_keyword_id,
                    'brightlocal_location_id' => $keyword->brightlocal_location_id,
                    'last_run_id'             => null,
                    'run_data'                => null,
                    'is_active'               => $keyword->is_active,
                    'created_at'              => $keyword->created_at,
                    'updated_at'              => $keyword->updated_at,
                    'error'                   => 'Failed to fetch run data',
                ];
            }
        }

        Log::info('Returning keywords:', ['count' => count($keywordsWithStats)]);

        return response()->json([
            'success' => true,
            'message' => 'Keywords retrieved successfully',
            'data'    => $keywordsWithStats,
        ], 200);

    } catch (\Exception $e) {
        Log::error('List Keywords Error:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve keywords',
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

    /**
     * Check report status (keeping existing method)
     */
    public function checkReportStatus($reportId)
    {
        try {
            $reportDetails = $this->getReportDetails($reportId);

            if (! $reportDetails) {
                return response()->json([
                    'success'   => false,
                    'message'   => 'Report not found',
                    'report_id' => $reportId,
                ], 404);
            }

            $keywordData   = $this->extractKeywordData($reportDetails);
            $creditsPerRun = $reportDetails['credits_per_run'] ?? null;
            $results       = [];

            foreach ($keywordData as $keyword) {
                $result    = $this->fetchKeywordResult($reportId, $keyword['id'], $keyword['keyword']);
                $results[] = $result;
            }

            $status = 'completed';
            foreach ($results as $result) {
                if ($result['status'] === 'not_ready') {
                    $status = 'not_ready';
                    break;
                }
            }

            return response()->json([
                'success' => true,
                'message' => $status === 'completed' ? 'Report completed' : 'Report not ready',
                'data'    => [
                    'report_id'       => $reportId,
                    'status'          => $status,
                    'last_run_id'     => $reportDetails['last_run_id'] ?? null,
                    'credits_per_run' => $creditsPerRun,
                    'keywords'        => $keywordData,
                    'results'         => $results,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking report status',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // Keep existing helper methods
    private function getReportDetails($reportId)
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept'    => 'application/json',
            ])
                ->timeout(60)
                ->get($this->baseUrl . "/manage/v1/lsg/reports/{$reportId}");

            if ($response->successful()) {
                return $response->json();
            }

        } catch (\Exception $e) {
            Log::error('Error getting report details: ' . $e->getMessage());
        }

        return null;
    }

    private function extractKeywordData($reportDetails)
    {
        $keywords = [];

        if ($reportDetails && isset($reportDetails['keywords'])) {
            foreach ($reportDetails['keywords'] as $keyword) {
                if (is_array($keyword)) {
                    $keywords[] = [
                        'id'      => $keyword['id'],
                        'keyword' => $keyword['keyword'],
                    ];
                } else {
                    $keywords[] = [
                        'id'      => count($keywords) + 1,
                        'keyword' => $keyword,
                    ];
                }
            }
        }

        return $keywords;
    }

    private function fetchKeywordResult($reportId, $keywordId, $keywordName)
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept'    => 'application/json',
            ])
                ->timeout(60)
                ->get($this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/latest/keywords/{$keywordId}");

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'keyword'    => $keywordName,
                    'keyword_id' => $keywordId,
                    'status'     => 'success',
                    'data'       => $data,
                ];
            }

            if ($response->status() === 404) {
                return [
                    'keyword'    => $keywordName,
                    'keyword_id' => $keywordId,
                    'status'     => 'not_ready',
                    'error'      => 'Run not ready yet',
                ];
            }

            return [
                'keyword'     => $keywordName,
                'keyword_id'  => $keywordId,
                'status'      => 'error',
                'error'       => 'Failed to fetch results',
                'http_status' => $response->status(),
            ];

        } catch (\Exception $e) {
            return [
                'keyword'    => $keywordName,
                'keyword_id' => $keywordId,
                'status'     => 'error',
                'error'      => $e->getMessage(),
            ];
        }
    }

    // Keep existing methods unchanged
    public function getRunTimes()
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept'    => 'application/json',
            ])
                ->timeout(30)
                ->get($this->baseUrl . '/manage/v1/time-options');

            if (! $response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch time options from BrightLocal',
                ], 500);
            }

            $data = $response->json();

            return response()->json([
                'success' => true,
                'message' => 'Run times fetched successfully',
                'data'    => [
                    'run_times' => $data['run_times'] ?? [],
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception fetching run times: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching run times',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getCompetitors(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'report_id'  => 'required|integer',
            'run_id'     => 'required|integer',
            'keyword_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $reportId  = $request->input('report_id');
        $runId     = $request->input('run_id');
        $keywordId = $request->input('keyword_id');

        // Check if competitors already stored
        $storedRun = KeywordReportRun::where('brightlocal_run_id', $runId)->first();
        
        if ($storedRun) {
            $competitors = KeywordReportCompetitor::where('report_run_id', $storedRun->id)->get();
            
            if ($competitors->isNotEmpty()) {
                // Return from database
                return response()->json([
                    'success' => true,
                    'message' => 'Competitors fetched from cache',
                    'data' => [
                        'run_id' => $runId,
                        'keyword' => $keywordId,
                        'competitors' => $competitors->toArray(),
                    ],
                ], 200);
            }
        }

        // Fetch from API
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Accept'    => 'application/json',
        ])
            ->timeout(30)
            ->get($this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/{$runId}/keywords/{$keywordId}/competitors");

        if (!$response->successful()) {
            Log::error('Failed to fetch competitors', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch competitors from BrightLocal',
                'error'   => $response->json(),
            ], $response->status());
        }

        $data = $response->json();

        // Store competitors if we have a stored run
        if ($storedRun && isset($data['competitors']) && is_array($data['competitors'])) {
            DB::beginTransaction();
            try {
                foreach ($data['competitors'] as $competitor) {
                    KeywordReportCompetitor::create([
                        'report_run_id' => $storedRun->id,
                        'cid' => $competitor['cid'],
                        'place_id' => $competitor['place_id'] ?? null,
                        'business_name' => $competitor['title'] ?? 'Unknown',
                        'avg_rank' => $competitor['avg_rank'] ?? null,
                        'num_reviews' => $competitor['num_reviews'] ?? 0,
                        'review_rating' => $competitor['review_rating'] ?? null,
                        'primary_category' => $competitor['primary_category'] ?? null,
                        'profile_url' => $competitor['profile_url'] ?? null,
                        'latitude' => $competitor['latitude'] ?? null,
                        'longitude' => $competitor['longitude'] ?? null,
                        'created_at' => now(),
                    ]);
                }
                
                $storedRun->update(['competitors_fetched' => true]);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Failed to store competitors', ['error' => $e->getMessage()]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Competitors fetched successfully',
            'data'    => $data,
        ], 200);

    } catch (\Exception $e) {
        Log::error('Exception fetching competitors: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching competitors',
            'error'   => $e->getMessage(),
        ], 500);
    }
}

    public function getCompetitorDetails(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'report_id'  => 'required|integer',
                'run_id'     => 'required|integer',
                'keyword_id' => 'required|integer',
                'cid'        => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $reportId  = $request->input('report_id');
            $runId     = $request->input('run_id');
            $keywordId = $request->input('keyword_id');
            $cid       = $request->input('cid');

            Log::info('Fetching competitor details', [
                'report_id'  => $reportId,
                'run_id'     => $runId,
                'keyword_id' => $keywordId,
                'cid'        => $cid,
            ]);

            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'Accept'    => 'application/json',
            ])
                ->timeout(30)
                ->get($this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/{$runId}/keywords/{$keywordId}/competitors/{$cid}");

            if (! $response->successful()) {
                Log::error('Failed to fetch competitor details', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'The requested resource was not found.',
                    'error'   => $response->json(),
                ], $response->status());
            }

            $data = $response->json();

            return response()->json([
                'success' => true,
                'message' => 'Competitor details fetched successfully',
                'data'    => $data,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception fetching competitor details: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching competitor details',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

public function getPointCompetitors(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'report_id'  => 'required|integer',
            'run_id'     => 'required|integer',
            'keyword_id' => 'required|integer',
            'point_id'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $reportId  = $request->input('report_id');
        $runId     = $request->input('run_id');
        $keywordId = $request->input('keyword_id');
        $pointId   = $request->input('point_id');

        // Check if point competitors already stored
        $storedRun = KeywordReportRun::where('brightlocal_run_id', $runId)->first();
        
        if ($storedRun) {
            $gridPoint = KeywordReportGridPoint::where('report_run_id', $storedRun->id)
                ->where('point_id', $pointId)
                ->first();
            
            if ($gridPoint) {
                $pointCompetitors = KeywordReportPointCompetitor::where('grid_point_id', $gridPoint->id)->get();
                
                if ($pointCompetitors->isNotEmpty()) {
                    // Return from database
                    return response()->json([
                        'success' => true,
                        'message' => 'Point competitors fetched from cache',
                        'data' => [
                            'point_id' => $pointId,
                            'latitude' => $gridPoint->latitude,
                            'longitude' => $gridPoint->longitude,
                            'total_results' => $pointCompetitors->count(),
                            'competitors' => $pointCompetitors->toArray(),
                        ],
                    ], 200);
                }
            }
        }

        // Fetch from API
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Accept'    => 'application/json',
        ])
            ->timeout(30)
            ->get($this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/{$runId}/keywords/{$keywordId}/points/{$pointId}");

        if (!$response->successful()) {
            Log::error('Failed to fetch point competitors', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch competitors at this point',
                'error'   => $response->json(),
            ], $response->status());
        }

        $data = $response->json();

        // Store point competitors if we have a grid point
        if ($storedRun && isset($data['items']) && is_array($data['items'])) {
            $gridPoint = KeywordReportGridPoint::where('report_run_id', $storedRun->id)
                ->where('point_id', $pointId)
                ->first();
            
            if ($gridPoint) {
                DB::beginTransaction();
                try {
                    foreach ($data['items'] as $competitor) {
                        KeywordReportPointCompetitor::create([
                            'grid_point_id' => $gridPoint->id,
                            'rank_position' => $competitor['rank'],
                            'business_name' => $competitor['name'] ?? 'Unknown',
                            'cid' => $competitor['cid'],
                            'latitude' => $competitor['latitude'] ?? null,
                            'longitude' => $competitor['longitude'] ?? null,
                            'proximity' => $competitor['proximity'] ?? null,
                            'num_reviews' => $competitor['num_reviews'] ?? 0,
                            'review_rating' => $competitor['review_rating'] ?? null,
                            'website' => $competitor['website'] ?? null,
                            'profile_url' => $competitor['profile_url'] ?? null,
                            'is_customer_business' => $competitor['is_customer_business'] ?? false,
                            'created_at' => now(),
                        ]);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollback();
                    Log::error('Failed to store point competitors', ['error' => $e->getMessage()]);
                }
            }
        }

        // Format response
        $formattedData = [
            'point_id' => $pointId,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'total_results' => count($data['items'] ?? []),
            'competitors' => $data['items'] ?? [],
        ];

        return response()->json([
            'success' => true,
            'message' => 'Point competitors fetched successfully',
            'data'    => $formattedData,
        ], 200);

    } catch (\Exception $e) {
        Log::error('Exception fetching point competitors: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching point competitors',
            'error'   => $e->getMessage(),
        ], 500);
    }
}


    public function createCitationCampaign(Request $request)
{
    $validator = Validator::make($request->all(), [
        'profile_id'     => 'required|integer|exists:profile,id',
        'publishers'     => 'required|array|min:1',
        'publishers.*'   => 'string|in:dataaxle,neustar,foursquare,gpsnetwork,ypnetwork',
        'email_alerts'   => 'nullable|array',
        'email_alerts.*' => 'email',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Please check your input and try again',
            'errors'  => $validator->errors(),
        ], 422);
    }

    DB::beginTransaction();

    try {
        $profile = Profile::find($request->profile_id);
        $publicBusinessName = $profile->public_business_name;

        if (empty($publicBusinessName)) {
            return response()->json([
                'success' => false,
                'message' => 'Business name not found in profile. Please update your profile with a business name',
            ], 400);
        }

        // Get location ID from BrightLocal
        $locationsResponse = $this->brightLocalService->getLocations();

        if (!$locationsResponse['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to access BrightLocal locations. Please try again later',
                'error'   => $locationsResponse['error'] ?? null,
            ], 500);
        }

        $locationId = null;
        $existingCampaignId = null;

        foreach ($locationsResponse['data']['items'] ?? [] as $item) {
            if ($item['location']['business_name'] === $publicBusinessName) {
                $locationId = $item['location']['location_id'];
                
                // Check for existing campaign
                if (isset($item['location']['reports']['cb']['id'])) {
                    $existingCampaignId = $item['location']['reports']['cb']['id'];
                }
                break;
            }
        }

        if (!$locationId) {
            return response()->json([
                'success' => false,
                'message' => "Business location not found in BrightLocal for: {$publicBusinessName}",
            ], 404);
        }

        // Check if campaign already exists in our database
        if ($existingCampaignId) {
            $existingCampaign = CitationCampaign::where('brightlocal_campaign_id', $existingCampaignId)->first();
            if ($existingCampaign) {
                return response()->json([
                    'success' => false,
                    'message' => 'A citation campaign already exists for this business',
                    'data' => [
                        'campaign_id' => $existingCampaignId,
                        'status' => $existingCampaign->status,
                    ]
                ], 409);
            }
        }

        // Create campaign in BrightLocal
        $createCampaignResponse = $this->brightLocalService->createCitationCampaign(
            $locationId,
            $request->email_alerts ?? []
        );

        if (!$createCampaignResponse['success']) {
            // Handle "already exists" error
            $errorMessage = $createCampaignResponse['details']['errors']['general'] ?? '';
            if (strpos($errorMessage, 'already has assigned CB campaign') !== false) {
                preg_match('/id: (\d+)/', $errorMessage, $matches);
                $campaignId = $matches[1] ?? null;
                
                if ($campaignId) {
                    // Store this existing campaign in our DB
                    $campaign = CitationCampaign::create([
                        'profile_id' => $profile->id,
                        'brightlocal_campaign_id' => $campaignId,
                        'brightlocal_location_id' => $locationId,
                        'business_name' => $publicBusinessName,
                        'publishers' => $request->publishers,
                        'status' => 'pending_search',
                        'email_alerts' => $request->email_alerts,
                    ]);

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'message' => 'Found existing campaign. Citation search in progress.',
                        'data' => [
                            'id' => $campaign->id,
                            'campaign_id' => $campaignId,
                            'status' => 'pending_search',
                        ]
                    ], 200);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create citation campaign',
                'error'   => $createCampaignResponse['details'] ?? $createCampaignResponse['error'] ?? null,
            ], 500);
        }

        $campaignId = $createCampaignResponse['data']['campaign_id'] ?? null;

        // Store in database
        $campaign = CitationCampaign::create([
            'profile_id' => $profile->id,
            'brightlocal_campaign_id' => $campaignId,
            'brightlocal_location_id' => $locationId,
            'business_name' => $publicBusinessName,
            'publishers' => $request->publishers,
            'status' => 'pending_search',
            'email_alerts' => $request->email_alerts,
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Citation campaign created. Citation search in progress (usually takes 2-5 minutes).',
            'data' => [
                'id' => $campaign->id,
                'campaign_id' => $campaignId,
                'status' => 'pending_search',
            ]
        ], 201);

    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Create Citation Campaign Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred while creating the citation campaign',
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

public function checkCampaignStatus($id)
{
    try {
        $campaign = CitationCampaign::find($id);
        
        if (!$campaign) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not found',
            ], 404);
        }

        // If already confirmed, just return status
        if ($campaign->status === 'confirmed') {
            return response()->json([
                'success' => true,
                'data' => [
                    'status' => 'confirmed',
                    'message' => 'Campaign is already confirmed',
                ]
            ], 200);
        }

        // Get lookup status from BrightLocal
        $lookupResponse = $this->brightLocalService->getCampaignLookup($campaign->brightlocal_campaign_id);
        
        if (!$lookupResponse['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check campaign status',
                'error' => $lookupResponse['error'] ?? null,
            ], 500);
        }

        $lookupStatus = $lookupResponse['data']['lookup_status'] ?? 'unknown';
        
        // Update status based on lookup
        if ($lookupStatus === 'complete' && $campaign->status === 'pending_search') {
            $campaign->update([
                'status' => 'ready_to_confirm',
                'search_completed_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'status' => $campaign->status,
                'lookup_status' => $lookupStatus,
                'can_confirm' => $lookupStatus === 'complete',
                'citations_found' => $lookupResponse['data']['citations'] ?? [],
            ]
        ], 200);

    } catch (\Exception $e) {
        Log::error('Check Campaign Status Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to check campaign status',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

public function confirmCampaign($id)
{
    try {
        $campaign = CitationCampaign::find($id);
        
        if (!$campaign) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not found',
            ], 404);
        }

        if ($campaign->status === 'confirmed') {
            return response()->json([
                'success' => true,
                'message' => 'Campaign is already confirmed',
            ], 200);
        }

        // Try to confirm with BrightLocal
        $confirmResponse = $this->brightLocalService->confirmCitationCampaign(
            $campaign->brightlocal_campaign_id,
            $campaign->publishers,
            'cb0',
            false
        );

        if ($confirmResponse['success']) {
            $campaign->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Campaign confirmed successfully',
                'data' => [
                    'campaign_id' => $campaign->brightlocal_campaign_id,
                    'status' => 'confirmed',
                ]
            ], 200);
        }

        // Check if still searching
        $errorMessage = $confirmResponse['details']['errors']['not_ready'] ?? null;
        if ($errorMessage && strpos($errorMessage, 'Citation Tracker is searching') !== false) {
            return response()->json([
                'success' => false,
                'message' => 'Citation search still in progress. Please wait and try again.',
                'status' => 'still_searching',
                'retry_after' => 60, // seconds
            ], 202);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to confirm campaign',
            'error' => $confirmResponse['details'] ?? null,
        ], 400);

    } catch (\Exception $e) {
        Log::error('Confirm Campaign Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to confirm campaign',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

public function listCitationCampaigns(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'nullable|integer|exists:profile,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get campaigns from database
        $query = CitationCampaign::with('profile');
        
        if ($request->profile_id) {
            $query->where('profile_id', $request->profile_id);
        }
        
        $campaigns = $query->orderBy('created_at', 'desc')->get();

        // Format campaigns for display
        $formattedCampaigns = [];
        
        foreach ($campaigns as $campaign) {
            // NO API CALL NEEDED - everything comes from database
            $formattedCampaigns[] = [
                'id' => $campaign->id,
                'campaign_id' => $campaign->brightlocal_campaign_id,
                'business_name' => $campaign->business_name,
                'status' => $campaign->status,
                'data_aggregators' => $campaign->publishers,
                'amount' => count($campaign->publishers) * 30,
                'submitted_on' => $campaign->confirmed_at,
                'created_at' => $campaign->created_at,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $formattedCampaigns,
        ], 200);

    } catch (\Exception $e) {
        Log::error('List Citation Campaigns Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve campaigns',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

/**
 * Get Citation Campaign Details
 */
public function getCampaignDetails($id)
{
    try {
        $campaign = CitationCampaign::find($id);
        
        if (!$campaign) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not found',
            ], 404);
        }
        
        // Get full details from BrightLocal
        if (!$campaign->brightlocal_campaign_id) {
            return response()->json([
                'success' => false,
                'message' => 'BrightLocal campaign ID not found',
            ], 400);
        }
        
        $detailsResponse = $this->brightLocalService->getCampaignDetails($campaign->brightlocal_campaign_id);
        
        if (!$detailsResponse['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch campaign details from BrightLocal',
                'error' => $detailsResponse['error'] ?? null,
            ], 500);
        }
        
        // Return complete BrightLocal response
        return response()->json([
            'success' => true,
            'message' => 'Campaign details retrieved successfully',
            'data' => $detailsResponse['data'], // Full BrightLocal response
            'campaign_info' => [
                'id' => $campaign->id,
                'profile_id' => $campaign->profile_id,
                'business_name' => $campaign->business_name,
                'publishers_requested' => $campaign->publishers,
                'status' => $campaign->status,
                'created_at' => $campaign->created_at,
                'confirmed_at' => $campaign->confirmed_at,
            ]
        ], 200);
        
    } catch (\Exception $e) {
        Log::error('Get Campaign Details Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve campaign details',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

/**
 * Delete Citation Campaign
 */
public function deleteCampaign($id)
{
    DB::beginTransaction();
    
    try {
        $campaign = CitationCampaign::find($id);
        
        if (!$campaign) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not found',
            ], 404);
        }
        
        // Delete from BrightLocal if campaign exists there
        if ($campaign->brightlocal_campaign_id) {
            $deleteResponse = $this->brightLocalService->deleteCitationCampaign($campaign->brightlocal_campaign_id);
            
            if (!$deleteResponse['success'] && $deleteResponse['status_code'] !== 204) {
                DB::rollback();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete campaign from BrightLocal',
                    'error' => $deleteResponse['error'] ?? null,
                ], 500);
            }
        }
        
        // Delete from database
        $campaign->delete();
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Campaign deleted successfully',
        ], 200);
        
    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Delete Campaign Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete campaign',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}



/**
 * Helper method to format status labels
 */
private function getStatusLabel($status)
{
    $labels = [
        'created' => 'Created',
        'pending_search' => 'Searching',
        'ready_to_confirm' => 'Ready',
        'confirmed' => 'Submitted',
        'failed' => 'Failed',
    ];
    
    return $labels[$status] ?? $status;
}

/**
 * Helper method to format publishers for display
 */
private function formatPublishers($publishers)
{
    $publisherNames = [
        'dataaxle' => 'Data Axle',
        'neustar' => 'Neustar',
        'foursquare' => 'Foursquare',
        'gpsnetwork' => 'GPS Network',
        'ypnetwork' => 'YP Network',
    ];
    
    $formatted = [];
    foreach ($publishers as $publisher) {
        $formatted[] = $publisherNames[$publisher] ?? $publisher;
    }
    
    return implode(', ', $formatted);
}

/**
 * Populate business categories from BrightLocal (one-time setup)
 */
public function populateBusinessCategories(Request $request)
{
    try {
        // Check if categories already exist
        $existingCount = DB::table('brightlocal_business_categories')->count();
        
        if ($existingCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Business categories already populated. Found {$existingCount} categories. Clear the table first if you want to refresh.",
            ], 409);
        }

        // Fetch categories from BrightLocal
        $response = $this->brightLocalService->getBusinessCategories('USA');

        if (!$response['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch business categories from BrightLocal',
                'error' => $response['details'] ?? $response['error'] ?? 'Unknown error',
            ], 500);
        }

        $categories = $response['data']['items'] ?? [];
        
        if (empty($categories)) {
            return response()->json([
                'success' => false,
                'message' => 'No categories found in BrightLocal response',
            ], 404);
        }

        // Insert categories in batches
        $timestamp = now();
        $categoriesData = array_map(function($category) use ($timestamp) {
            return [
                'id' => $category['id'],
                'name' => $category['name'],
                'country' => 'USA',
                'created_at' => $timestamp,
            ];
        }, $categories);

        // Insert in chunks to avoid memory issues
        $chunks = array_chunk($categoriesData, 500);
        
        DB::beginTransaction();
        try {
            foreach ($chunks as $chunk) {
                DB::table('brightlocal_business_categories')->insert($chunk);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to insert business categories: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save business categories to database',
                'error' => 'Database error occurred while saving categories',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Business categories populated successfully',
            'data' => [
                'total_categories' => count($categories),
                'country' => 'USA',
            ],
        ], 200);

    } catch (\Exception $e) {
        Log::error('Populate Business Categories Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred while populating business categories',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

/**
 * Delete the most recent N locations from BrightLocal
 */
public function deleteRecentLocations(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'limit' => 'nullable|integer|min:1|max:100',
            'confirm' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $limit = $request->input('limit', 30); // Default to 30
        
        // Safety confirmation
        if ($request->confirm !== "DELETE_{$limit}_LOCATIONS") {
            return response()->json([
                'success' => false,
                'message' => "Please confirm this action by including confirm=DELETE_{$limit}_LOCATIONS in your request",
            ], 400);
        }
        
        DB::beginTransaction();
        
        try {
            // Delete locations from BrightLocal
            $result = $this->brightLocalService->deleteRecentLocations($limit);
            
            if ($result['success']) {
                // Clean up local database for deleted locations
                $deletedLocationIds = array_column($result['deleted_locations'], 'location_id');
                
                if (!empty($deletedLocationIds)) {
                    // Update profiles where these locations were used
                    DB::table('profile')
                        ->whereIn('brightlocal_base_location_id', $deletedLocationIds)
                        ->update(['brightlocal_base_location_id' => null]);
                    
                    // Delete keyword tracking records for these locations
                    BrightLocalKeywordTracking::whereIn('brightlocal_location_id', $deletedLocationIds)
                        ->orWhereIn('original_location_id', $deletedLocationIds)
                        ->delete();
                    
                }
                
                DB::commit();
                
                Log::info("Successfully deleted {$result['deleted_count']} recent locations and cleaned up database");
                
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'data' => [
                        'deleted_count' => $result['deleted_count'],
                        'attempted' => $result['attempted'],
                        'total_locations_before' => $result['total_locations'],
                        'deleted_locations' => $result['deleted_locations'],
                        'errors' => $result['errors'] ?? [],
                    ],
                ], 200);
            } else {
                DB::rollback();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete locations from BrightLocal',
                    'error' => $result['error'] ?? 'Unknown error',
                ], 500);
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
        
    } catch (\Exception $e) {
        Log::error('Delete Recent Locations Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred while deleting locations',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

}
