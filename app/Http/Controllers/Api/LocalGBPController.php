<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\BrightLocalLocation;
use App\Models\GoogleBusinessProfile;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\BrightLocalService;

class LocalGBPController extends Controller
{


    private BrightLocalService $brightLocalService;
    private string $brightLocalApiKey;

    public function __construct(BrightLocalService $brightLocalService)
    {
        $this->brightLocalService = $brightLocalService;
        $this->brightLocalApiKey = config('services.brightlocal.api_key');
    }
    public function createReport()
    {
        $user = auth()->user()->load('profile', 'projects');
        $brightLocalLocationId = $this->getBrightLocationId($user);
        if ($brightLocalLocationId) {
            $runReport = $this->runReport($brightLocalLocationId);
            $report = $this->getReport($brightLocalLocationId);
            if ($report['error'] == true) {
                $createLocation = $this->createLocation($user);
                if ($createLocation) {
                    $locationId = $createLocation['location_id'];
                    $generateReport = $this->generateReport($locationId);
                    $reportId = $generateReport['report-id'];
                    $runReport = $this->runReport($reportId);
                    if ($runReport == true) {
                        $report = $this->getReport($reportId);
                        return [
                            'success' => true,
                            'status' => 200,
                            'message' => 'Report Fetched successfully',
                            'body' => $report
                        ];
                    }
                }
            }
            return [
                'success' => true,
                'status' => 200,
                'message' => 'Report Fetched successfully',
                'body' => $report
            ];
        } else {
            $createLocation = $this->createLocation($user);
            if ($createLocation) {
                $locationId = $createLocation['location_id'];
                $generateReport = $this->generateReport($locationId);
                $reportId = $generateReport['report-id'];
                $runReport = $this->runReport($reportId);
                if ($runReport == true) {
                    $report = $this->getReport($reportId);
                    return [
                        'success' => true,
                        'status' => 200,
                        'message' => 'Report Fetched successfully',
                        'body' => $report
                    ];
                }
            }
        }
    }

    public function createLocation($user)
    {
        $gmbData = GoogleBusinessProfile::where('profile_id', $user->profile->id)->first();
        if (!$gmbData || !$gmbData->place_id) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Google Business Profile not found. Please import your GMB first.',
            ], 400);
        }

        $phone = $gmbData->formatted_phone_number ?? $user->secondary_phone_number ?? '';
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) == 10) {
            $phone = '+1' . $phone;
        } elseif (strlen($phone) == 11 && substr($phone, 0, 1) == '1') {
            $phone = '+' . $phone;
        } else {
            $phone = '+13235551234';
        }
        $states = $this->brightLocalService->getStatesArray();
        $stateToCode = array_flip($states);
        $stateCode = $stateToCode[$user->profile->state] ?? null;
        $locationReference = 'LOC-' . $gmbData->id . '-' . strtoupper(substr(md5(time()), 0, 8));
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
        $addressParts = [
            'street' => $user->profile->street_address,
            'city' => $user->profile->city,
            'state' => $user->profile->state,
            'state_code' => $stateCode,
            'zip' => $user->profile->zip_code,
        ];

        $payload = [
            'business_name'      => $gmbData->name ?? $user->profile->public_business_name,
            'location_reference' => $locationReference,
            'country'            => "USA",
            'address' => [
                'address1' => $addressParts['street'],
                'city'     => $addressParts['city'],
                'region'   => $addressParts['state'],
                'region_code' => $addressParts['state_code'],
                'postcode' => $addressParts['zip'],
            ],
            'telephone'          => $phone,
            'business_category_id' => $categoryId,
            'description'        => $user->profile->description ?? '',
            'urls' => [
                'website_url' => $user->projects[0]->url ?? '',
            ],
            'metadata' => [
                'active_sync' => [
                    'gmb' => [
                        'active_sync_enabled' => true
                    ]
                ]
            ]
        ];
        // Call BrightLocal API
        $response = Http::withHeaders([
            'x-api-key'     => $this->brightLocalApiKey,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->post('https://api.brightlocal.com/manage/v1/locations', $payload);

        if ($response->successful()) {
            return $response->json();
        } else {
            return null;
        }
    }

    public function getBrightLocationId($user)
    {
        $googleBusinessProfile = GoogleBusinessProfile::where(
            'profile_id',
            $user->profile->id
        )->first();
        if ($googleBusinessProfile) {
            $brightLocalLocation = BrightLocalLocation::where(
                'google_business_profile_id',
                $googleBusinessProfile->id
            )->first();
            if ($brightLocalLocation) {
                $brightLocalLocationId  = $brightLocalLocation?->brightlocal_location_id;
                return $brightLocalLocationId;
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function generateReport($locationId)
    {
        if (empty($locationId)) {
            return response()->json([
                'success' => false,
                'message' => 'BrightLocal Location ID is required',
            ], 400);
        }

        $apiResponse = Http::withHeaders([
            'x-api-key' => $this->brightLocalApiKey,
        ])->post(
            'https://tools.brightlocal.com/seo-tools/api/v4/gpw/add',
            [
                'location_id'     => $locationId,
                'schedule'        => 'Adhoc',
                'day_of_month'    => 2,
                'report_type'     => 'with',
                'google_location' => 'Summerville, SC',
                'search_terms'    => json_encode([" ", "painter near me"]),
            ]
        );

        if ($apiResponse) {
            return $apiResponse->json();
        } else {
            return null;
        }
    }

    public function runReport($reportId)
    {
        if (empty($reportId)) {
            return response()->json([
                'success' => false,
                'message' => 'Report ID is required',
            ], 400);
        }

        $apiResponse = Http::withHeaders([
            'x-api-key' => $this->brightLocalApiKey,
        ])->post(
            'https://tools.brightlocal.com/seo-tools/api/v4/gpw/run',
            [
                'report-id' => $reportId,
            ]
        );

        if ($apiResponse->successful()) {
            return true;
        } else {
            return false;
        }
    }

    public function getReport($reportId)
    {
        // $reportId = "754660";
        if (!$reportId) {
            return;
        }
        try {
            $resultsUrl = "https://tools.brightlocal.com/seo-tools/api/v4/gpw/{$reportId}/results";

            $resultsResponse = Http::get($resultsUrl, [
                'api-key' => $this->brightLocalApiKey
            ]);

            if ($resultsResponse->failed()) {
                return [
                    'error' => true,
                    'status' => $resultsResponse->status(),
                    'message' => $resultsResponse->json()['errors'] ?? 'Failed to fetch results',
                    'body' => $resultsResponse->body()
                ];
            }
            return $resultsResponse->json();
        } catch (\Throwable $e) {
            Log::error('BrightLocal Exception', [
                'message' => $e->getMessage()
            ]);

            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }
}
