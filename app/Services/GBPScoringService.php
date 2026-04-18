<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class GBPScoringService
{
    protected $googleService;

    public function __construct(GoogleBusinessService $googleService)
    {
        $this->googleService = $googleService;
    }

    /**
     * Calculate complete GBP score for a location
     */
    public function calculateScore(User $user, string $accountId, string $locationId): array
    {
        try {
            // Fetch all required data from Google APIs
            $locationData = $this->fetchLocationData($user, $locationId);
            $mediaData    = $this->fetchMediaData($user, $accountId, $locationId);
            $statsData    = $this->fetchStatsData($user, $accountId, $locationId);
            $postsData    = $this->fetchPostsData($user, $accountId, $locationId);

            // Calculate component scores
            $coreBusinessScore = $this->computeCoreBusinessScore($locationData, $mediaData);
            $operationalScore  = $this->computeOperationalScore($locationData);
            $visualTrustScore  = $this->computeVisualTrustScore($mediaData);
            $categoryScore     = $this->computeCategoryScore($locationData);
            $reputationScore   = $this->computeReputationScore($statsData);
            $freshnessScore    = $this->computeFreshnessScore($postsData);

            // Calculate total
            $totalScore = $coreBusinessScore['score']
                 + $operationalScore['score']
                 + $visualTrustScore['score']
                 + $categoryScore['score']
                 + $reputationScore['score']
                 + $freshnessScore['score'];

            return [
                'success' => true,
                'data'    => [
                    'total_score'   => $totalScore,
                    'max_score'     => 100,
                    'scores'        => [
                        'core_business' => [
                            'score'     => $coreBusinessScore['score'],
                            'max'       => 30,
                            'breakdown' => $coreBusinessScore['breakdown'],
                        ],
                        'operational'   => [
                            'score'     => $operationalScore['score'],
                            'max'       => 20,
                            'breakdown' => $operationalScore['breakdown'],
                        ],
                        'visual_trust'  => [
                            'score'     => $visualTrustScore['score'],
                            'max'       => 15,
                            'breakdown' => $visualTrustScore['breakdown'],
                        ],
                        'category'      => [
                            'score'     => $categoryScore['score'],
                            'max'       => 5,
                            'breakdown' => $categoryScore['breakdown'],
                        ],
                        'reputation'    => [
                            'score'     => $reputationScore['score'],
                            'max'       => 20,
                            'breakdown' => $reputationScore['breakdown'],
                        ],
                        'freshness'     => [
                            'score'     => $freshnessScore['score'],
                            'max'       => 10,
                            'breakdown' => $freshnessScore['breakdown'],
                        ],
                    ],
                    'calculated_at' => now()->toIso8601String(),
                ],
            ];

        } catch (\Exception $e) {
            Log::error('GBP Scoring Error', [
                'user_id'     => $user->id,
                'location_id' => $locationId,
                'error'       => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    // ==================== DATA FETCHING ====================

    protected function fetchLocationData(User $user, string $locationId): array
    {
        $result = $this->googleService->getLocation($user, $locationId);

        if (isset($result[0]['error'])) {
            throw new \Exception($result[0]['message'] ?? 'Failed to fetch location data');
        }

        return $result[0] ?? [];
    }

    protected function fetchMediaData(User $user, string $accountId, string $locationId): array
    {
        $result = $this->googleService->listMedia($user, $this->extractAccountId($accountId), $this->extractLocationId($locationId));

        if (! $result['success']) {
            Log::warning('Failed to fetch media data', ['error' => $result['error'] ?? 'Unknown']);
            return [];
        }

        return $result['data']['mediaItems'] ?? [];
    }

    protected function fetchStatsData(User $user, string $accountId, string $locationId): array
    {
        $result = $this->googleService->getStats($user, $this->extractAccountId($accountId), $this->extractLocationId($locationId));

        if (! $result['success']) {
            Log::warning('Failed to fetch stats data', ['error' => $result['error'] ?? 'Unknown']);
            return [];
        }

        return $result['data'] ?? [];
    }

    protected function fetchPostsData(User $user, string $accountId, string $locationId): array
    {
        $result = $this->googleService->listPosts($user, $this->extractAccountId($accountId), $this->extractLocationId($locationId));

        if (! $result['success']) {
            Log::warning('Failed to fetch posts data', ['error' => $result['error'] ?? 'Unknown']);
            return [];
        }

        return $result['data']['localPosts'] ?? [];
    }

    // ==================== SCORING METHODS ====================

    /**
     * Core Business Info Score (30 points max)
     * - Business Name: 5 pts
     * - Address: 5 pts
     * - Phone: 5 pts
     * - Website: 5 pts
     * - Logo: 5 pts
     * - Description: 5 pts (3 if <250 chars)
     */
    protected function computeCoreBusinessScore(array $locationData, array $mediaData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        // Business Name (5 pts)
        $nameScore                  = $this->scoreBusinessName($locationData['title'] ?? null);
        $breakdown['business_name'] = $nameScore;
        $totalScore += $nameScore['score'];

        // Address (5 pts)
        $addressScore         = $this->scoreAddress($locationData['storefrontAddress'] ?? null);
        $breakdown['address'] = $addressScore;
        $totalScore += $addressScore['score'];

        // Phone (5 pts)
        $phoneScore         = $this->scorePhone($locationData['phoneNumbers']['primaryPhone'] ?? null);
        $breakdown['phone'] = $phoneScore;
        $totalScore += $phoneScore['score'];

        // Website (5 pts)
        $websiteScore         = $this->scoreWebsite($locationData['websiteUri'] ?? null);
        $breakdown['website'] = $websiteScore;
        $totalScore += $websiteScore['score'];

        // Logo (5 pts)
        $logoScore         = $this->scoreLogo($mediaData);
        $breakdown['logo'] = $logoScore;
        $totalScore += $logoScore['score'];

        // Description (5 pts)
        $descriptionScore         = $this->scoreDescription($locationData['profile']['description'] ?? null);
        $breakdown['description'] = $descriptionScore;
        $totalScore += $descriptionScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 30,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Operational Credibility Score (20 points max)
     * - Business Status: 5 pts
     * - Regular Hours: 5 pts
     * - Service Areas: 5 pts
     * - Service Items: 5 pts
     */
    protected function computeOperationalScore(array $locationData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        // Business Status (5 pts)
        $statusScore                  = $this->scoreBusinessStatus($locationData['openInfo']['status'] ?? null);
        $breakdown['business_status'] = $statusScore;
        $totalScore += $statusScore['score'];

        // Regular Hours (5 pts)
        $hoursScore                 = $this->scoreRegularHours($locationData['regularHours']['periods'] ?? []);
        $breakdown['regular_hours'] = $hoursScore;
        $totalScore += $hoursScore['score'];

        // Service Areas (5 pts)
        $areasScore                 = $this->scoreServiceAreas($locationData['serviceArea'] ?? null);
        $breakdown['service_areas'] = $areasScore;
        $totalScore += $areasScore['score'];

        // Service Items (5 pts)
        $itemsScore                 = $this->scoreServiceItems($locationData['serviceItems'] ?? []);
        $breakdown['service_items'] = $itemsScore;
        $totalScore += $itemsScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 20,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Visual Trust Signals Score (15 points max)
     * - Media Count: 8 pts
     * - Media Quality/Recency: 7 pts
     */
    protected function computeVisualTrustScore(array $mediaData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        // Filter to owner media only
        $ownerMedia = array_filter($mediaData, function ($media) {
            $sourceType = $media['sourceType'] ?? 'OWNER';
            return $sourceType === 'OWNER';
        });

        // Media Count (8 pts)
        $countScore               = $this->scoreMediaCount($ownerMedia);
        $breakdown['media_count'] = $countScore;
        $totalScore += $countScore['score'];

        // Media Quality/Recency (7 pts)
        $recencyScore               = $this->scoreMediaRecency($ownerMedia);
        $breakdown['media_recency'] = $recencyScore;
        $totalScore += $recencyScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 15,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Category Accuracy Score (5 points max)
     * - Primary Category: 5 pts
     */
    protected function computeCategoryScore(array $locationData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        $primaryCategory = $locationData['categories']['primaryCategory'] ?? null;

        $categoryScore = [
            'score'  => 0,
            'max'    => 5,
            'value'  => null,
            'reason' => 'No primary category set',
        ];

        if ($primaryCategory && ! empty($primaryCategory['displayName'])) {
            $categoryScore = [
                'score'  => 5,
                'max'    => 5,
                'value'  => $primaryCategory['displayName'],
                'reason' => 'Primary category is set',
            ];
        }

        $breakdown['primary_category'] = $categoryScore;
        $totalScore += $categoryScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 5,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Reviews & Reputation Score (20 points max)
     * - Review Volume: 10 pts
     * - Average Rating: 10 pts
     */
    protected function computeReputationScore(array $statsData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        // Review Volume (10 pts)
        $volumeScore                = $this->scoreReviewVolume($statsData['total_reviews'] ?? 0);
        $breakdown['review_volume'] = $volumeScore;
        $totalScore += $volumeScore['score'];

        // Average Rating (10 pts)
        $ratingScore                 = $this->scoreAverageRating($statsData['average_rating'] ?? 0);
        $breakdown['average_rating'] = $ratingScore;
        $totalScore += $ratingScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 20,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * GBP Posts & Freshness Score (10 points max)
     * - Posts: 10 pts (3 for ≥5 posts, +7 if any in last 15 days)
     */
    protected function computeFreshnessScore(array $postsData): array
    {
        $breakdown  = [];
        $totalScore = 0;

        $postsScore         = $this->scorePostsFreshness($postsData);
        $breakdown['posts'] = $postsScore;
        $totalScore += $postsScore['score'];

        return [
            'score'     => $totalScore,
            'max'       => 10,
            'breakdown' => $breakdown,
        ];
    }

    // ==================== INDIVIDUAL SCORING HELPERS ====================

    protected function scoreBusinessName(?string $name): array
    {
        if (empty($name)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'Business name is missing'];
        }

        // Check if name is only whitespace or symbols
        $cleaned = preg_replace('/[\s\W]+/', '', $name);
        if (empty($cleaned)) {
            return ['score' => 0, 'max' => 5, 'value' => $name, 'reason' => 'Business name contains only whitespace or symbols'];
        }

        return ['score' => 5, 'max' => 5, 'value' => $name, 'reason' => 'Business name is valid'];
    }

    protected function scoreAddress(?array $address): array
    {
        if (empty($address)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'Address is missing'];
        }

        // Check required fields: locality (city), administrativeArea (state), postalCode, regionCode (country)
        $hasCity    = ! empty($address['locality']);
        $hasState   = ! empty($address['administrativeArea']);
        $hasPostal  = ! empty($address['postalCode']);
        $hasCountry = ! empty($address['regionCode']);

        if ($hasCity && $hasState && $hasPostal && $hasCountry) {
            return ['score' => 5, 'max' => 5, 'value' => $address, 'reason' => 'Complete address with all required fields'];
        }

        // Any missing field = 0 points (per requirements)
        $missing = [];
        if (! $hasCity) {
            $missing[] = 'city';
        }

        if (! $hasState) {
            $missing[] = 'state';
        }

        if (! $hasPostal) {
            $missing[] = 'postal code';
        }

        if (! $hasCountry) {
            $missing[] = 'country';
        }

        return ['score' => 0, 'max' => 5, 'value' => $address, 'reason' => 'Missing: ' . implode(', ', $missing)];
    }

    protected function scorePhone(?string $phone): array
    {
        if (empty($phone)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'Phone number is missing'];
        }

        // Extract digits only
        $digits = preg_replace('/\D/', '', $phone);

        // Check for placeholder (all zeros)
        if (preg_match('/^0+$/', $digits)) {
            return ['score' => 0, 'max' => 5, 'value' => $phone, 'reason' => 'Phone number is a placeholder (all zeros)'];
        }

        // Minimum 7 digits for valid phone
        if (strlen($digits) < 7) {
            return ['score' => 0, 'max' => 5, 'value' => $phone, 'reason' => 'Phone number is too short'];
        }

        return ['score' => 5, 'max' => 5, 'value' => $phone, 'reason' => 'Valid phone number'];
    }

    protected function scoreWebsite(?string $url): array
    {
        if (empty($url)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'Website URL is missing'];
        }

        // Simple URL format validation
        if (! preg_match('/^https?:\/\/.+\..+/', $url) && ! preg_match('/^[\w-]+\.[\w.-]+/', $url)) {
            return ['score' => 0, 'max' => 5, 'value' => $url, 'reason' => 'Invalid URL format'];
        }

        return ['score' => 5, 'max' => 5, 'value' => $url, 'reason' => 'Valid website URL'];
    }

    protected function scoreLogo(array $mediaData): array
    {
        if (empty($mediaData)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'No media uploaded'];
        }

        // Look for LOGO or COVER category
        foreach ($mediaData as $media) {
            $category = $media['locationAssociation']['category'] ?? '';
            if (in_array($category, ['PROFILE'])) {
                return ['score' => 5, 'max' => 5, 'value' => $category, 'reason' => "Has {$category} image"];
            }
        }

        return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'No Logo found'];
    }

    protected function scoreDescription(?string $description): array
    {
        if (empty($description)) {
            return ['score' => 0, 'max' => 5, 'value' => null, 'reason' => 'Description is missing'];
        }

        $charCount = strlen($description);

        if ($charCount >= 600) {
            return ['score' => 5, 'max' => 5, 'value' => $charCount . ' chars', 'reason' => 'Description has 600+ characters'];
        }

        return ['score' => 3, 'max' => 5, 'value' => $charCount . ' chars', 'reason' => 'Description has less than 600 characters'];
    }

    protected function scoreBusinessStatus(?string $status): array
    {
        if ($status === 'OPEN') {
            return ['score' => 5, 'max' => 5, 'value' => $status, 'reason' => 'Business is open'];
        }

        return ['score' => 0, 'max' => 5, 'value' => $status ?? 'unknown', 'reason' => 'Business is not open'];
    }

    protected function scoreRegularHours(array $periods): array
    {
        if (empty($periods)) {
            return ['score' => 0, 'max' => 5, 'value' => 0, 'reason' => 'No business hours set'];
        }

        // Count unique days
        $days = [];
        foreach ($periods as $period) {
            if (! empty($period['openDay'])) {
                $days[$period['openDay']] = true;
            }
        }
        $dayCount = count($days);

        if ($dayCount >= 5) {
            return ['score' => 5, 'max' => 5, 'value' => $dayCount . ' days', 'reason' => 'Has 5+ days of hours'];
        }

        if ($dayCount >= 1) {
            return ['score' => 3, 'max' => 5, 'value' => $dayCount . ' days', 'reason' => 'Has 1-4 days of hours'];
        }

        return ['score' => 0, 'max' => 5, 'value' => 0, 'reason' => 'No valid hours found'];
    }

    protected function scoreServiceAreas(?array $serviceArea): array
    {
        if (empty($serviceArea)) {
            return ['score' => 0, 'max' => 5, 'value' => 0, 'reason' => 'No service areas defined'];
        }

        // Count unique service areas
        $areas       = $serviceArea['places']['placeInfos'] ?? [];
        $uniqueAreas = [];

        foreach ($areas as $area) {
            $name = $area['placeName'] ?? $area['placeId'] ?? null;
            if ($name) {
                $uniqueAreas[$name] = true;
            }
        }

        $count = count($uniqueAreas);
        $score = min($count, 5); // 1 point per area, max 5

        return [
            'score'  => $score,
            'max'    => 5,
            'value'  => $count . ' areas',
            'reason' => $count > 0 ? "{$count} service area(s) defined" : 'No service areas',
        ];
    }

    protected function scoreServiceItems(array $items): array
    {
        if (empty($items)) {
            return ['score' => 0, 'max' => 5, 'value' => 0, 'reason' => 'No services listed'];
        }

        // Filter active items only
        $activeItems = array_filter($items, function ($item) {
            // Assume items without explicit inactive flag are active
            return ! isset($item['isDeleted']) || ! $item['isDeleted'];
        });

        $count = count($activeItems);

        if ($count >= 3) {
            return ['score' => 5, 'max' => 5, 'value' => $count, 'reason' => 'Has 3+ services listed'];
        }

        return ['score' => 0, 'max' => 5, 'value' => $count, 'reason' => 'Less than 3 services listed'];
    }

    protected function scoreMediaCount(array $ownerMedia): array
    {
        $count = count($ownerMedia);

        if ($count >= 5) {
            return ['score' => 8, 'max' => 8, 'value' => $count, 'reason' => 'Has 5+ owner media items'];
        }

        if ($count >= 3) {
            return ['score' => 5, 'max' => 8, 'value' => $count, 'reason' => 'Has 3-4 owner media items'];
        }

        if ($count >= 1) {
            return ['score' => 3, 'max' => 8, 'value' => $count, 'reason' => 'Has 1-2 owner media items'];
        }

        return ['score' => 0, 'max' => 8, 'value' => 0, 'reason' => 'No owner media uploaded'];
    }

    protected function scoreMediaRecency(array $ownerMedia): array
    {
        if (empty($ownerMedia)) {
            return ['score' => 0, 'max' => 7, 'value' => null, 'reason' => 'No owner media to evaluate'];
        }

        $score         = 4; // Base 4 points for having owner media
        $thirtyDaysAgo = now()->subDays(30);
        $recentCount   = 0;

        foreach ($ownerMedia as $media) {
            $createTime = $media['createTime'] ?? null;
            if ($createTime) {
                try {
                    $mediaDate = \Carbon\Carbon::parse($createTime);
                    if ($mediaDate->greaterThan($thirtyDaysAgo)) {
                        $recentCount++;
                    }
                } catch (\Exception $e) {
                    // Skip invalid dates
                }
            }
        }

        if ($recentCount >= 3) {
            $score += 3; // +3 for 3+ items in last 30 days
            return ['score' => $score, 'max' => 7, 'value' => $recentCount . ' recent', 'reason' => "Has {$recentCount} media items from last 30 days"];
        }

        return ['score' => $score, 'max' => 7, 'value' => $recentCount . ' recent', 'reason' => 'Has owner media but less than 3 recent items'];
    }

    protected function scoreReviewVolume(int $count): array
    {
        if ($count >= 51) {
            return ['score' => 10, 'max' => 10, 'value' => $count, 'reason' => 'Has 51+ reviews'];
        }

        if ($count >= 11) {
            return ['score' => 5, 'max' => 10, 'value' => $count, 'reason' => 'Has 11-50 reviews'];
        }

        return ['score' => 0, 'max' => 10, 'value' => $count, 'reason' => 'Has 0-10 reviews'];
    }

    protected function scoreAverageRating(float $rating): array
    {
        $rating = round($rating, 1);

        if ($rating > 4.2) {
            return ['score' => 10, 'max' => 10, 'value' => $rating, 'reason' => 'Rating above 4.2'];
        }

        if ($rating >= 3.5) {
            return ['score' => 5, 'max' => 10, 'value' => $rating, 'reason' => 'Rating between 3.5-4.2'];
        }

        return ['score' => 0, 'max' => 10, 'value' => $rating, 'reason' => 'Rating below 3.5'];
    }

    protected function scorePostsFreshness(array $posts): array
    {
        $count = count($posts);

        if ($count < 5) {
            return ['score' => 0, 'max' => 10, 'value' => $count . ' posts', 'reason' => 'Less than 5 posts'];
        }

        // Has 5+ posts = 3 points base
        $score          = 3;
        $fifteenDaysAgo = now()->subDays(15);
        $hasRecent      = false;

        foreach ($posts as $post) {
            $createTime = $post['createTime'] ?? null;
            if ($createTime) {
                try {
                    $postDate = \Carbon\Carbon::parse($createTime);
                    if ($postDate->greaterThan($fifteenDaysAgo)) {
                        $hasRecent = true;
                        break;
                    }
                } catch (\Exception $e) {
                    // Skip invalid dates
                }
            }
        }

        if ($hasRecent) {
            $score += 7; // +7 for having recent post
            return ['score' => $score, 'max' => 10, 'value' => $count . ' posts', 'reason' => 'Has 5+ posts with recent activity'];
        }

        return ['score' => $score, 'max' => 10, 'value' => $count . ' posts', 'reason' => 'Has 5+ posts but none in last 15 days'];
    }

    protected function extractAccountId(string $accountId): string
    {
        // "accounts/100581687097755678559" → "100581687097755678559"
        return str_replace('accounts/', '', $accountId);
    }

    protected function extractLocationId(string $locationId): string
    {
        // "locations/17819169650348228896" → "17819169650348228896"
        return str_replace('locations/', '', $locationId);
    }
}
