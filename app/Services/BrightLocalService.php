<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\BrightLocalLocation;

class BrightLocalService
{
    private $apiKey;
    private $baseUrl;
    private $httpClient;

    public function __construct()
    {
        $this->apiKey  = config('services.brightlocal.api_key');
        $this->baseUrl = 'https://api.brightlocal.com';
        $this->initializeHttpClient();
    }

    private function initializeHttpClient()
    {
        $this->httpClient = Http::withHeaders([
            'x-api-key'    => $this->apiKey,
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
        ])->timeout(120);
    }

    /**
     * Get all locations
     */
    public function getLocations()
    {
        try {
 $response = $this->httpClient
            ->retry(3, 100)
            ->get($this->baseUrl . '/manage/v1/locations');
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to fetch locations',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal API Error: ' . $e->getMessage());
             if (strpos($e->getMessage(), 'cURL error 28') !== false) {
            return [
                'success' => false,
                'error'   => 'Connection timeout. BrightLocal API is taking too long to respond. Please try again.',
            ];
        }
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Get single location details
     */
    public function getLocation($locationId)
    {
        try {
            $response = $this->httpClient->get($this->baseUrl . "/manage/v1/locations/{$locationId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Location not found',
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Get Location Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Create duplicate location for keyword tracking
     */
    public function createDuplicateLocation($originalLocationId, $keywordIdentifier)
    {
        try {
            // First get original location details
            $originalLocation = $this->getLocation($originalLocationId);

            if (! $originalLocation['success']) {
                return [
                    'success' => false,
                    'error'   => 'Original location not found',
                ];
            }

            $locationData = $originalLocation['data'];

            // Create duplicate with modified name
            $payload = [
                'business_name'        => $locationData['business_name'] . ' - ' . $keywordIdentifier,
                'location_reference'   => $locationData['location_reference'] . '-' . $keywordIdentifier,
                'country'              => $locationData['country'],
                'address'              => [
                    'address1'    => $locationData['address']['address1'],
                    'address2'    => $locationData['address']['address2'] ?? '',
                    'region'      => $locationData['address']['region'] ?? '',
                    'region_code' => $locationData['address']['region_code'] ?? '',
                    'city'        => $locationData['address']['city'] ?? '',
                    'postcode'    => $locationData['address']['postcode'] ?? '',
                ],
                'telephone'            => $locationData['telephone'],
                'business_category_id' => $locationData['business_category_id'],
                'description'         => $locationData['description'],
                'urls'                 => [
                    'website_url' => $locationData['urls']['website_url'],
                ],
                'geo_location'         => $locationData['geo_location'] ?? null,
            ];

            if (isset($locationData['google_place_id'])) {
                $payload['google_place_id'] = $locationData['google_place_id'];
            }

            $response = $this->httpClient->post(
                $this->baseUrl . '/manage/v1/locations',
                $payload
            );

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success'     => true,
                    'location_id' => $data['location_id'],
                    'data'        => $data,
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to create duplicate location',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Create Duplicate Location Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete location
     */
    public function deleteLocation($locationId)
    {
        try {
            $response = $this->httpClient->delete(
                $this->baseUrl . "/manage/v1/locations/{$locationId}"
            );

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Location deleted successfully' : 'Failed to delete location',
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Delete Location Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Create LSG Report
     */
    public function createLsgReport($payload)
    {
        try {
            $response = $this->httpClient->post(
                $this->baseUrl . '/manage/v1/lsg/reports',
                $payload
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            Log::error('BrightLocal Create LSG Report Failed', [
                'payload'  => $payload,
                'response' => $response->json(),
                'status'   => $response->status(),
            ]);

            return [
                'success' => false,
                'error'   => 'Failed to create report',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Create Report Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Update LSG Report
     */
    public function updateLsgReport($reportId, $payload)
    {
        try {
            $response = $this->httpClient->put(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}",
                $payload
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to update report configuration',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Update Report Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete LSG Report
     */
    public function deleteLsgReport($reportId)
    {
        try {
            $response = $this->httpClient->delete(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}"
            );

            // 204 No Content is success for delete
            return [
                'success' => $response->status() === 204,
                'message' => $response->status() === 204 ? 'Report deleted successfully' : 'Failed to delete report',
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Delete Report Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Get Report Details
     */
    public function getReportDetails($reportId)
    {
        try {
            $response = $this->httpClient->get(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}"
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to get report details',
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Get Report Details Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Run Report
     */
    public function runReport($reportId)
    {
        try {
            $response = $this->httpClient->post(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/actions/run"
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to run report',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Run Report Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Get Latest Run for Keyword
     */
    public function getLatestKeywordRun($reportId, $keywordId)
    {
        try {
            $response = $this->httpClient->get(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/latest/keywords/{$keywordId}"
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            if ($response->status() === 404) {
                return [
                    'success' => false,
                    'error'   => 'not_ready',
                    'message' => 'Report not ready yet',
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to get keyword run',
                'details' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('BrightLocal Get Keyword Run Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Check if report is ready
     */
    public function isReportReady($reportId)
    {
        try {
            $response = $this->httpClient->get(
                $this->baseUrl . "/manage/v1/lsg/reports/{$reportId}/runs/latest"
            );

            if ($response->successful()) {
                $data   = $response->json();
                $status = $data['status'] ?? 'unknown';
                return ! in_array($status, ['created', 'processing', 'pending']);
            }

            return false;

        } catch (\Exception $e) {
            Log::error('BrightLocal Check Report Status Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
 * Create Citation Builder Campaign
 */
public function createCitationCampaign($locationId, $emailAlerts = [])
{
    try {
        $payload = [
            'location_id' => $locationId,
            'email_alerts' => [
                'enabled' => !empty($emailAlerts),
                'addresses' => $emailAlerts
            ]
        ];

        $response = $this->httpClient->post(
            $this->baseUrl . '/manage/v1/citation-builder',
            $payload
        );

        if ($response->successful()) {
            return [
                'success' => true,
                'data'    => $response->json(),
            ];
        }

        Log::error('BrightLocal Create Citation Campaign Failed', [
            'response' => $response->json(),
            'status'   => $response->status(),
        ]);

        return [
            'success' => false,
            'error'   => 'Failed to create citation campaign',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Create Citation Campaign Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}

/**
 * Confirm Citation Builder Campaign
 */
public function confirmCitationCampaign($campaignId,  $publishers = [], $packageId = 'cb0', $autoSelect = false)
{
    try {
        $payload = [
            'package_id' => $packageId,
            'auto_select' => $autoSelect,
            'publishers' => $publishers,  // Add publishers to payload
        ];

        $response = $this->httpClient->put(
            $this->baseUrl . "/manage/v1/citation-builder/{$campaignId}/confirm",
            $payload
        );

        if ($response->successful()) {
            return [
                'success' => true,
                'message' => 'Campaign confirmed successfully',
            ];
        }

        Log::error('BrightLocal Confirm Citation Campaign Failed', [
            'campaign_id' => $campaignId,
            'response' => $response->json(),
            'status'   => $response->status(),
        ]);

        return [
            'success' => false,
            'error'   => 'Failed to confirm citation campaign',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Confirm Citation Campaign Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}

public function getCampaignLookup($campaignId)
{
    try {
        $response = $this->httpClient->get(
            $this->baseUrl . "/manage/v1/citation-builder/{$campaignId}/lookup"
        );

        if ($response->successful()) {
            return [
                'success' => true,
                'data'    => $response->json(),
            ];
        }

        return [
            'success' => false,
            'error'   => 'Failed to get campaign lookup status',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Get Campaign Lookup Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}
// Get Compaign By Id 
public function getCampaignDetails($campaignId)
{
    try {
        $response = $this->httpClient->get(
            $this->baseUrl . "/manage/v1/citation-builder/{$campaignId}"
        );

        if ($response->successful()) {
            return [
                'success' => true,
                'data'    => $response->json(),
            ];
        }

        return [
            'success' => false,
            'error'   => 'Failed to get campaign details',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Get Campaign Details Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}

/**
 * Get business categories for a country
 */
public function getBusinessCategories($country = 'USA')
{
    try {
        $response = $this->httpClient->get(
            $this->baseUrl . "/manage/v1/business-categories/{$country}"
        );

        if ($response->successful()) {
            return [
                'success' => true,
                'data'    => $response->json(),
            ];
        }

        Log::error('BrightLocal Get Business Categories Failed', [
            'country' => $country,
            'response' => $response->json(),
            'status'   => $response->status(),
        ]);

        return [
            'success' => false,
            'error'   => 'Failed to fetch business categories',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Get Business Categories Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}
// Delete Campaign BY Id
public function deleteCitationCampaign($campaignId)
{
    try {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
        ])
        ->delete($this->baseUrl . "/manage/v1/citation-builder/{$campaignId}");

        return [
            'success' => $response->status() === 204,
            'status_code' => $response->status(),
        ];
    } catch (\Exception $e) {
        Log::error('Delete Citation Campaign Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}


/**
 * Create base location from profile data
 */
public function createBaseLocationFromProfile($profile, $user, $useTimestamp = false)
{
    try {
        // Generate unique location reference
 $locationReference = 'base-profile-' . $profile->id;
        if ($useTimestamp) {
            $locationReference .= '-' . time();
        }

        // Find matching category ID for business industry
        $categoryId = 1; // Default
        if ($profile->business_industry) {
            $category = DB::table('brightlocal_business_categories')
                ->where('name', 'LIKE', '%' . $profile->business_industry . '%')
                ->first();
            if ($category) {
                $categoryId = $category->id;
            }
        }
        
        // Parse business_search address (assuming it's a string like "123 Main St, Chicago, IL 60659")
        $addressParts = $this->parseUsAddress($profile->business_search);
        
        $payload = [
            'business_name' => $profile->public_business_name,
            'location_reference' => $locationReference,
            'country' => 'USA',
            'address' => [
                'address1' => $addressParts['street'] ?? '123 Main St',
                'city' => $addressParts['city'] ?? 'City',
                'region' => $addressParts['state'] ?? 'State',
                'region_code' => $addressParts['state_code'] ?? 'ST',
                'postcode' => $addressParts['zip'] ?? '12345',
            ],
            'telephone' => $user->secondary_phone_number ?? '+10000000000',
            'business_category_id' => $categoryId,
            'description' => $profile->public_business_name . ' - ' . ($profile->business_industry ?? 'Business'),
            'urls' => [
                'website_url' => $profile->web ?? 'https://example.com',
            ],
        ];

        $response = $this->httpClient->post(
            $this->baseUrl . '/manage/v1/locations',
            $payload
        );

        if ($response->successful()) {
            $data = $response->json();
            
            // Update profile with base location ID
            $profile->brightlocal_base_location_id = $data['location_id'];
            $profile->save();
            
            Log::info('Base location created successfully', [
                'profile_id' => $profile->id,
                'location_id' => $data['location_id']
            ]);
            
            return [
                'success' => true,
                'location_id' => $data['location_id'],
            ];
        }

        Log::error('BrightLocal Create Base Location Failed', [
            'response' => $response->json(),
            'status' => $response->status(),
        ]);

        return [
            'success' => false,
            'error' => 'Failed to create base location',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Create Base Location Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

public function createLocationFromPlaceId($placeId, $categoryId, $isServiceArea = false, $latitude = null, $longitude = null, $locationData = [])
{
    try {
        // First try with just Place ID
        $payload = [
            'place_id' => $placeId,
            'business_category_id' => $categoryId,
            'is_service_area_business' => $isServiceArea,
        ];

        if ($latitude && $longitude) {
            $payload['latitude'] = $latitude;
            $payload['longitude'] = $longitude;
        }

        $response = $this->httpClient->post(
            $this->baseUrl . '/manage/v1/locations/actions/create-from-place-id',
            $payload
        );

        if ($response->successful()) {
            $data = $response->json();
            return [
                'success' => true,
                'location_id' => $data['location_id'],
            ];
        }

        // If validation errors, add missing fields from fallback data
        $errors = $response->json()['errors'] ?? [];
        if (isset($errors['general']) && strpos($errors['general'], "don't pass our validation rules") !== false) {
            
            // Add missing fields to payload
            if (isset($errors['location_reference'])) {
                $payload['location_reference'] = $locationData['location_reference'];
            }
            if (isset($errors['country'])) {
                $payload['country'] = $locationData['country'];
            }
            if (isset($errors['address'])) {
                $payload['address'] = $locationData['address'];
            }
            if (isset($errors['telephone'])) {
                $payload['telephone'] = $locationData['telephone'];
            }
            if (isset($errors['business_name'])) {
                $payload['business_name'] = $locationData['business_name'];
            }
            if (isset($errors['urls'])) {
                $payload['urls'] = $locationData['urls'];
            }

            // Retry with complete payload
            $response = $this->httpClient->post(
                $this->baseUrl . '/manage/v1/locations/actions/create-from-place-id',
                $payload
            );

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'location_id' => $data['location_id'],
                ];
            }
        }

        Log::error('BrightLocal Create Location from Place ID Failed', [
            'payload' => $payload,
            'response' => $response->json(),
            'status'   => $response->status(),
        ]);

        return [
            'success' => false,
            'error'   => 'Failed to create location from Place ID',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Create Location from Place ID Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}

/**
 * Get state code from state name
 */
private function getStateCode($stateName)
{
    $states = array_flip($this->getStatesArray());
    return $states[$stateName] ?? null;
}

/**
 * Get states array
 */
public function getStatesArray()
{
    return [
        'AL' => 'Alabama', 'AK' => 'Alaska', 'AZ' => 'Arizona', 'AR' => 'Arkansas',
        'CA' => 'California', 'CO' => 'Colorado', 'CT' => 'Connecticut', 'DE' => 'Delaware',
        'FL' => 'Florida', 'GA' => 'Georgia', 'HI' => 'Hawaii', 'ID' => 'Idaho',
        'IL' => 'Illinois', 'IN' => 'Indiana', 'IA' => 'Iowa', 'KS' => 'Kansas',
        'KY' => 'Kentucky', 'LA' => 'Louisiana', 'ME' => 'Maine', 'MD' => 'Maryland',
        'MA' => 'Massachusetts', 'MI' => 'Michigan', 'MN' => 'Minnesota', 'MS' => 'Mississippi',
        'MO' => 'Missouri', 'MT' => 'Montana', 'NE' => 'Nebraska', 'NV' => 'Nevada',
        'NH' => 'New Hampshire', 'NJ' => 'New Jersey', 'NM' => 'New Mexico', 'NY' => 'New York',
        'NC' => 'North Carolina', 'ND' => 'North Dakota', 'OH' => 'Ohio', 'OK' => 'Oklahoma',
        'OR' => 'Oregon', 'PA' => 'Pennsylvania', 'RI' => 'Rhode Island', 'SC' => 'South Carolina',
        'SD' => 'South Dakota', 'TN' => 'Tennessee', 'TX' => 'Texas', 'UT' => 'Utah',
        'VT' => 'Vermont', 'VA' => 'Virginia', 'WA' => 'Washington', 'WV' => 'West Virginia',
        'WI' => 'Wisconsin', 'WY' => 'Wyoming', 'DC' => 'District of Columbia'
    ];
}

public function createLocationFromPlaceIdWithStorage($placeId, $categoryId, $isServiceArea, $latitude, $longitude, $locationData, $gmbProfileId)
{
    try {
        // Always create with complete data
         $payload = [
            'place_id' => $placeId,
            'business_category_id' => $categoryId,
            'is_service_area_business' => $isServiceArea,
            'location_reference' => $locationData['location_reference'],
            'country' => $locationData['country'],
            'address' => $locationData['address'],
            'telephone' => $locationData['telephone'],
            'business_name' => $locationData['business_name'],
            'urls' => $locationData['urls'],
        ];

        if ($latitude && $longitude) {
            $payload['latitude'] = $latitude;
            $payload['longitude'] = $longitude;
        }

        $response = $this->httpClient->post(
            $this->baseUrl . '/manage/v1/locations/actions/create-from-place-id',
            $payload
        );

        if ($response->successful()) {
            $data = $response->json();
            $locationId = $data['location_id'];
            
            // Store what we sent
            $brightLocalLocation =BrightLocalLocation::create([
                'google_business_profile_id' => $gmbProfileId,
                'brightlocal_location_id' => $locationId,
                'location_reference' => $locationData['location_reference'],
                'place_id' => $placeId,
                'business_name' => $locationData['business_name'],
                'country' => $locationData['country'],
                'address1' => $locationData['address']['address1'],
                'city' => $locationData['address']['city'],
                'region' => $locationData['address']['region'],
                'region_code' => $locationData['address']['region_code'],
                'postcode' => $locationData['address']['postcode'],
                'telephone' => $locationData['telephone'],
                'website_url' => $locationData['urls']['website_url'],
                'business_category_id' => $categoryId,
                'is_service_area_business' => $isServiceArea,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);

            Log::info('BrightLocal location created and stored', [
                'location_id' => $locationId,
                'gmb_profile_id' => $gmbProfileId
            ]);

            return [
                'success' => true,
                'location_id' => $locationId,
                'brightlocal_location' => $brightLocalLocation,
            ];
        }

        Log::error('BrightLocal Create Location Failed', [
            'response' => $response->json(),
            'status' => $response->status(),
        ]);

        return [
            'success' => false,
            'error' => 'Failed to create location',
            'details' => $response->json(),
        ];

    } catch (\Exception $e) {
        Log::error('BrightLocal Create Location Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error' => 'Exception: ' . $e->getMessage(),
        ];
    }
}

/**
 * Delete the last N locations (most recently created)
 */
public function deleteRecentLocations($limit = 30)
{
    try {
        // First, get all locations
        $response = $this->httpClient
            ->retry(3, 100)
            ->get($this->baseUrl . '/manage/v1/locations');
            
        if (!$response->successful()) {
            return [
                'success' => false,
                'error' => 'Failed to fetch locations',
                'details' => $response->json(),
            ];
        }
        
        $locations = $response->json();
        $items = $locations['items'] ?? [];
        
        if (empty($items)) {
            return [
                'success' => true,
                'message' => 'No locations found to delete',
                'deleted_count' => 0,
            ];
        }
        
        // Sort by created_at in descending order (newest first)
        usort($items, function($a, $b) {
            $dateA = strtotime($a['location']['created_at'] ?? '1970-01-01');
            $dateB = strtotime($b['location']['created_at'] ?? '1970-01-01');
            return $dateB - $dateA; // Descending order (newest first)
        });
        
        // Take only the last N locations
        $locationsToDelete = array_slice($items, 0, $limit);
        
        $deletedCount = 0;
        $errors = [];
        $deletedLocations = [];
        
        // Delete each location
        foreach ($locationsToDelete as $item) {
            $locationId = $item['location']['location_id'] ?? null;
            $businessName = $item['location']['business_name'] ?? 'Unknown';
            $createdAt = $item['location']['created_at'] ?? 'Unknown';
            
            if ($locationId) {
                try {
                    $deleteResponse = $this->httpClient->delete(
                        $this->baseUrl . "/manage/v1/locations/{$locationId}"
                    );
                    
                    if ($deleteResponse->successful()) {
                        $deletedCount++;
                        $deletedLocations[] = [
                            'location_id' => $locationId,
                            'business_name' => $businessName,
                            'created_at' => $createdAt,
                        ];
                        Log::info("Deleted location: {$locationId} - {$businessName}");
                    } else {
                        $errors[] = [
                            'location_id' => $locationId,
                            'business_name' => $businessName,
                            'error' => 'Failed to delete',
                        ];
                        Log::error("Failed to delete location {$locationId}");
                    }
                } catch (\Exception $e) {
                    $errors[] = [
                        'location_id' => $locationId,
                        'business_name' => $businessName,
                        'error' => $e->getMessage(),
                    ];
                    Log::error("Exception deleting location {$locationId}: " . $e->getMessage());
                }
            }
        }
        
        return [
            'success' => true,
            'message' => "Deleted {$deletedCount} out of {$limit} most recent locations",
            'deleted_count' => $deletedCount,
            'attempted' => count($locationsToDelete),
            'total_locations' => count($items),
            'deleted_locations' => $deletedLocations,
            'errors' => $errors,
        ];
        
    } catch (\Exception $e) {
        Log::error('BrightLocal Delete Recent Locations Error: ' . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}
}
