<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleSearchConsoleService;
use App\Services\SerpstatService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSearchConsoleController extends Controller
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $siteUrl;
    protected $serpstatService;
    protected $keywordService;

    public function __construct(SerpstatService $serpstatService = null, GoogleSearchConsoleService $keywordService = null)
    {
        $this->clientId        = config('services.gsc.client_id');
        $this->clientSecret    = config('services.gsc.client_secret');
        $this->redirectUri     = config('services.gsc.redirect_uri');
        $this->serpstatService = $serpstatService;
        $this->keywordService  = $keywordService;
    }

    public function handleCallback()
    {
        $code  = request()->get('code');
        $error = request()->get('error');
        $state = request()->get('state');

        if ($error) {
            return redirect('/dashboard?error=' . urlencode($error));
        }

        if (! $code) {
            return redirect('/dashboard?error=no_code');
        }

        try {
            // Decrypt and validate state
            $stateData = decrypt($state);

            if (time() - $stateData['timestamp'] > 7200) {
                return redirect('/dashboard?error=state_expired');
            }

            $userId = $stateData['user_id'];
            $user   = User::find($userId);

            if (! $user) {
                return redirect('/dashboard?error=user_not_found');
            }

            // Exchange code for tokens directly in callback
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'code'          => $code,
                'client_id'     => config('services.gsc.client_id'),
                'client_secret' => config('services.gsc.client_secret'),
                'redirect_uri'  => config('services.gsc.redirect_uri'),
                'grant_type'    => 'authorization_code',
            ]);

            if (! $response->successful()) {
                return redirect('/dashboard?error=token_exchange_failed');
            }

            $tokenData = $response->json();

            // Validate scope
            if (isset($tokenData['scope'])) {
                $scopes = explode(' ', $tokenData['scope']);
                if (! in_array('https://www.googleapis.com/auth/webmasters', $scopes)) {
                    return redirect('/dashboard?error=invalid_scope');
                }
            }

            // Store tokens directly
            $user->gsc_access_token = $tokenData['access_token'];
            if (isset($tokenData['refresh_token'])) {
                $user->gsc_refresh_token = $tokenData['refresh_token'];
            }
            $user->gsc_token_expires_at = now()->addSeconds($tokenData['expires_in'] ?? 3600);
            $user->gsc_connected        = true;
            $user->save();

            // Redirect based on context
            $redirectContext = $stateData['context'] ?? 'dashboard';
            $redirectUrls    = [
                'signup'    => '/onboarding/step5?success=gsc_connected',
                'dashboard' => '/dashboard/site-metrics/gsc/overview?success=connected',
                'home'      => '/dashboard?success=connected'
            ];

            $redirectPath = $redirectUrls[$redirectContext] ?? '/dashboard?success=connected';

            return redirect($redirectPath);

        } catch (\Exception $e) {
            \Log::error('GSC OAuth callback error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect('/dashboard?error=connection_failed');
        }
    }

    public function getAuthUrl(Request $request)
    {
        $request->validate([
            'redirect_context' => 'nullable|string|in:signup,home,dashboard',
        ]);

        $user = $request->user();

        // Create encrypted state with all needed data
        $stateData = [
            'user_id'   => $user->id,
            'context'   => $request->redirect_context ?? 'dashboard',
            'timestamp' => time(),
            'nonce'     => \Str::random(16),
        ];

        // Encrypt the state (Laravel handles signing automatically)
        $state = encrypt($stateData);

        $params = [
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'scope'         => 'https://www.googleapis.com/auth/webmasters',
            'access_type'   => 'offline',
            'prompt'        => 'consent',
            'state'         => $state,
        ];

        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);

        return response()->json([
            'success'      => true,
            'auth_url'     => $authUrl,
            'redirect_uri' => $this->redirectUri,
        ]);
    }

    public function checkTokenScope(Request $request)
    {
        $user        = $request->user();
        $accessToken = $this->getValidAccessToken($user);

        if (! $accessToken) {
            return response()->json(['error' => 'No valid token']);
        }

        $response = Http::get('https://www.googleapis.com/oauth2/v1/tokeninfo', [
            'access_token' => $accessToken,
        ]);

        return response()->json([
            'token_info'        => $response->json(),
            'expected_scope'    => 'https://www.googleapis.com/auth/webmasters',
            'has_correct_scope' => str_contains($response->json()['scope'] ?? '', 'webmasters'),
        ]);
    }
    /**
     * Check if user has GSC connected
     */
    public function checkConnection(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success'   => false,
                'connected' => false,
            ]);
        }

        $isConnected = $user->gsc_connected;
        $tokenValid  = $user->gsc_token_expires_at &&
        Carbon::parse($user->gsc_token_expires_at)->isFuture();

        return response()->json([
            'success'     => true,
            'connected'   => $isConnected,
            'token_valid' => $tokenValid,
            'expires_at'  => $user->gsc_token_expires_at,
        ]);
    }

    /**
     * Disconnect GSC (revoke tokens)
     */
    public function disconnect(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['success' => false, 'error' => 'User not found'], 404);
        }

        // Clear ALL GSC data
        $user->gsc_access_token     = null;
        $user->gsc_refresh_token    = null;
        $user->gsc_token_expires_at = null;
        $user->gsc_connected        = false;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Google Search Console disconnected',
        ]);
    }

    /**
     * Get valid access token (refresh if needed)
     */
    protected function getValidAccessToken($user)
    {

        if (! $user->gsc_access_token) {
            return null;
        }

        if ($user->gsc_token_expires_at && Carbon::parse($user->gsc_token_expires_at)->isPast()) {
            return $this->refreshAccessToken($user);
        }

        return $user->gsc_access_token;
    }

    /**
     * Refresh expired access token
     */
    protected function refreshAccessToken($user)
    {
        if (! $user->gsc_refresh_token) {
            return null;
        }

        try {
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'refresh_token' => $user->gsc_refresh_token,
                'client_id'     => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type'    => 'refresh_token',
            ]);

            if (! $response->successful()) {
                $user->gsc_connected = false;
                $user->save();
                throw new Exception('Failed to refresh token');
            }

            $tokenData = $response->json();

            $user->gsc_access_token     = $tokenData['access_token'];
            $user->gsc_token_expires_at = now()->addSeconds($tokenData['expires_in'] ?? 3600);
            $user->save();

            return $tokenData['access_token'];

        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get verified sites - Updated to use database tokens
     */
    public function getVerifiedSites(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $response = Http::withToken($accessToken)
                ->get('https://www.googleapis.com/webmasters/v3/sites');

            if (! $response->successful()) {
                throw new Exception('Failed to fetch sites');
            }

            $data  = $response->json();
            $sites = [];

            foreach ($data['siteEntry'] ?? [] as $site) {
                $sites[] = [
                    'url'        => $site['siteUrl'],
                    'permission' => $site['permissionLevel'],
                ];
            }

            return response()->json([
                'success' => true,
                'sites'   => $sites,
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    /**
     * Fetch metrics - Updated to use database tokens
     */
    public function fetchMetrics(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $startTime = microtime(true);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);

            $dates = $this->getDateRanges($request);

            $currentData  = $this->fetchPeriodData($accessToken, $dates['current'], $request->country);
            $previousData = $this->fetchPeriodData($accessToken, $dates['previous'], $request->country);

            $metrics = $this->calculateMetrics($currentData, $previousData);

            if (! $this->serpstatService) {
                $this->serpstatService = new SerpstatService();
            }

            if (config('services.serpstat.token')) {
                $domainForSerpstat = $this->siteUrl;

                $domainForSerpstat = str_replace('sc-domain:', '', $domainForSerpstat);

                if (filter_var($domainForSerpstat, FILTER_VALIDATE_URL)) {
                    $domainForSerpstat = parse_url($domainForSerpstat, PHP_URL_HOST);
                }

                $domainForSerpstat = str_replace('www.', '', $domainForSerpstat);
                $domainForSerpstat = rtrim($domainForSerpstat, '/');

                $metrics['backlink_metrics'] = $this->serpstatService->getSimplifiedMetrics($domainForSerpstat);
            } else {
                $metrics['backlink_metrics'] = [
                    'domain_rank'       => 0,
                    'referring_domains' => 0,
                    'total_backlinks'   => 0,
                ];
            }

            $responseTime = round(microtime(true) - $startTime, 2);

            return response()->json([
                'success'  => true,
                'data'     => $metrics,
                'metadata' => [
                    'fetched_at'    => Carbon::now()->toIso8601String(),
                    'response_time' => $responseTime,
                    'site_url'      => $this->siteUrl,
                    'country'       => $request->country ?? 'global',
                    'date_range'    => $dates['current'],
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    /**
     * Normalize site URL
     */
    protected function normalizeSiteUrl($url)
    {
        if (! str_starts_with($url, 'http://') &&
            ! str_starts_with($url, 'https://') &&
            ! str_starts_with($url, 'sc-domain:')) {
            $url = 'https://' . $url;
        }

        if (! str_contains($url, 'sc-domain:') && ! str_ends_with($url, '/')) {
            $url .= '/';
        }

        return $url;
    }

    /**
     * Get date ranges
     */
    protected function getDateRanges($request = null)
    {
        // If specific dates are provided
        if ($request && $request->has('start_date') && $request->has('end_date')) {
            $endDate   = Carbon::parse($request->end_date);
            $startDate = Carbon::parse($request->start_date);

            // Calculate previous period (same duration)
            $daysDiff      = $startDate->diffInDays($endDate) + 1;
            $prevEndDate   = $startDate->copy()->subDay();
            $prevStartDate = $prevEndDate->copy()->subDays($daysDiff - 1);

            return [
                'current'  => [
                    'start' => $startDate->format('Y-m-d'),
                    'end'   => $endDate->format('Y-m-d'),
                ],
                'previous' => [
                    'start' => $prevStartDate->format('Y-m-d'),
                    'end'   => $prevEndDate->format('Y-m-d'),
                ],
            ];
        }

        if ($request && $request->has('date_range')) {
            switch ($request->date_range) {
                case 'last_7_days':
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = $endDate->copy()->subDays(6);
                    break;

                case 'last_14_days':
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = $endDate->copy()->subDays(13);
                    break;

                case 'last_30_days':
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = $endDate->copy()->subDays(29);
                    break;

                case 'last_90_days':
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = $endDate->copy()->subDays(89);
                    break;

                case 'last_month':
                    $endDate   = Carbon::now()->subMonth()->endOfMonth();
                    $startDate = Carbon::now()->subMonth()->startOfMonth();
                    break;

                case 'this_month':
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = Carbon::now()->startOfMonth();
                    break;

                default:
                    // Default to last 30 days
                    $endDate   = Carbon::now()->subDays(3);
                    $startDate = $endDate->copy()->subDays(29);
            }

            // Calculate previous period
            $daysDiff      = $startDate->diffInDays($endDate) + 1;
            $prevEndDate   = $startDate->copy()->subDay();
            $prevStartDate = $prevEndDate->copy()->subDays($daysDiff - 1);

            return [
                'current'  => [
                    'start' => $startDate->format('Y-m-d'),
                    'end'   => $endDate->format('Y-m-d'),
                ],
                'previous' => [
                    'start' => $prevStartDate->format('Y-m-d'),
                    'end'   => $prevEndDate->format('Y-m-d'),
                ],
            ];
        }

        $endDate   = Carbon::now()->subDays(3);
        $startDate = $endDate->copy()->subDays(29);

        $prevEndDate   = $startDate->copy()->subDay();
        $prevStartDate = $prevEndDate->copy()->subDays(29);

        return [
            'current'  => [
                'start' => $startDate->format('Y-m-d'),
                'end'   => $endDate->format('Y-m-d'),
            ],
            'previous' => [
                'start' => $prevStartDate->format('Y-m-d'),
                'end'   => $prevEndDate->format('Y-m-d'),
            ],
        ];
    }

    /**
     * Fetch data for a period
     */
    protected function fetchPeriodData($accessToken, $dateRange, $country = null)
    {
        try {
            $totals = $this->fetchTotals($accessToken, $dateRange, $country);
            if (! $this->keywordService) {
                $this->keywordService = new GoogleSearchConsoleService($accessToken);
            } else {
                $this->keywordService->setAccessToken($accessToken);
            }

            $keywordsFromService = $this->keywordService->getKeywords($this->siteUrl, [
                'start_date' => $dateRange['start'],
                'end_date'   => $dateRange['end'],
                'country'    => $country,
                'limit'      => 25000,
                'fields'     => 'all',
                'use_cache'  => false,
            ]);

            $keywords = array_map(function ($k) {
                return [
                    'query'       => $k['keyword'],
                    'position'    => $k['position'],
                    'clicks'      => $k['clicks'],
                    'impressions' => $k['impressions'],
                ];
            }, $keywordsFromService);
            $positions = $this->calculatePositionDistribution($keywords);

            return [
                'totals'        => $totals,
                'keywords'      => $keywords,
                'positions'     => $positions,
                'keyword_count' => count($keywords),
            ];
        } catch (Exception $e) {
            throw $e;
        }
    }

    protected function fetchTotals($accessToken, $dateRange, $country = null)
    {
        try {
            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dateRange['start'],
                'endDate'    => $dateRange['end'],
                'dimensions' => [],
                'dataState'  => 'final',
            ];

            if ($country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)
                ->timeout(60)
                ->retry(2, 100)
                ->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch totals. Status: ' . $response->status());
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            if (empty($rows)) {
                return [
                    'clicks'      => 0,
                    'impressions' => 0,
                    'ctr'         => 0,
                    'position'    => 0,
                ];
            }

            $row = $rows[0];

            $result = [
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
                'position'    => round($row['position'] ?? 0, 1),
            ];
            return $result;

        } catch (Exception $e) {

            throw $e;
        }
    }

    /**
     * Fetch keywords
     */
    protected function fetchKeywords($accessToken, $dateRange, $country = null)
    {
        try {
            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dateRange['start'],
                'endDate'    => $dateRange['end'],
                'dimensions' => ['query'],
                'rowLimit'   => 25000,
                'dataState'  => 'final',
            ];

            if ($country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)
                ->timeout(60)
                ->retry(2, 100)
                ->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch keywords');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            $keywords = [];
            foreach ($rows as $row) {
                if (isset($row['keys'][0])) {
                    $keywords[] = [
                        'query'       => $row['keys'][0],
                        'position'    => round($row['position'] ?? 0, 1),
                        'clicks'      => (int) ($row['clicks'] ?? 0),
                        'impressions' => (int) ($row['impressions'] ?? 0),
                    ];
                }
            }

            return $keywords;

        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Calculate position distribution
     */
    protected function calculatePositionDistribution($keywords)
    {
        $distribution = [
            'position_1'      => 0,
            'position_2_3'    => 0,
            'position_4_10'   => 0,
            'position_11_20'  => 0,
            'position_21_50'  => 0,
            'position_51_100' => 0,
        ];

        foreach ($keywords as $keyword) {
            $pos = $keyword['position'];

            if ($pos <= 1.5) {
                $distribution['position_1']++;
            } elseif ($pos <= 3.5) {
                $distribution['position_2_3']++;
            } elseif ($pos <= 10.5) {
                $distribution['position_4_10']++;
            } elseif ($pos <= 20.5) {
                $distribution['position_11_20']++;
            } elseif ($pos <= 50.5) {
                $distribution['position_21_50']++;
            } elseif ($pos <= 100) {
                $distribution['position_51_100']++;
            }
        }

        return $distribution;
    }

    /**
     * Calculate final metrics with growth
     */
    protected function calculateMetrics($current, $previous)
    {
        // Calculate improved/declined
        $changes = $this->calculateKeywordChanges($current['keywords'], $previous['keywords']);

        return [
            'organic'   => [
                'keywords'     => $current['keyword_count'],
                'traffic'      => $current['totals']['clicks'],
                'impressions'  => $current['totals']['impressions'],
                'ctr'          => $current['totals']['ctr'],
                'avg_position' => $current['totals']['position'],
            ],
            'positions' => array_merge($current['positions'], [
                'improved' => $changes['improved'],
                'declined' => $changes['declined'],
            ]),
            'growth'    => [
                'keywords_change'    => $current['keyword_count'] - $previous['keyword_count'],
                'traffic_change'     => $current['totals']['clicks'] - $previous['totals']['clicks'],
                'impressions_change' => $current['totals']['impressions'] - $previous['totals']['impressions'],
            ],
        ];
    }

    /**
     * Calculate keyword changes
     */
    protected function calculateKeywordChanges($currentKeywords, $previousKeywords)
    {
        $currentMap  = [];
        $previousMap = [];

        foreach ($currentKeywords as $kw) {
            $currentMap[$kw['query']] = $kw['position'];
        }

        foreach ($previousKeywords as $kw) {
            $previousMap[$kw['query']] = $kw['position'];
        }

        $improved = 0;
        $declined = 0;

        foreach ($currentMap as $query => $currentPos) {
            if (isset($previousMap[$query])) {
                $previousPos = $previousMap[$query];

                if ($currentPos < $previousPos - 0.5) {
                    $improved++;
                } elseif ($currentPos > $previousPos + 0.5) {
                    $declined++;
                }
            }
        }

        return [
            'improved' => $improved,
            'declined' => $declined,
        ];
    }

    //   ==============  Get Backlinks Metrics
    public function getBacklinkMetrics(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'domain' => 'required|string',
        ]);

        if (! config('services.serpstat.token')) {
            return response()->json([
                'success' => false,
                'error'   => 'Backlink service not configured',
            ], 503);
        }

        try {

            if (! $this->serpstatService) {
                $this->serpstatService = new SerpstatService();
            }
            $metrics = $this->serpstatService->getFullDomainMetrics($request->domain);

            return response()->json([
                'success' => true,
                'data'    => $metrics,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Failed to fetch backlink metrics: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle errors
     */
    protected function handleError(Exception $e)
    {
        $message = $e->getMessage();

        $errorType   = 'GENERAL_ERROR';
        $userMessage = 'Something went wrong. Please try again.';
        $statusCode  = 500;

        if (str_contains($message, 'Not authenticated') || str_contains($message, 'expired')) {
            $errorType   = 'AUTH_ERROR';
            $userMessage = 'Please reconnect your Google Search Console account.';
            $statusCode  = 401;
        } elseif (str_contains($message, '403')) {
            $errorType   = 'PERMISSION_ERROR';
            $userMessage = 'You don\'t have permission to access this resource.';
            $statusCode  = 403;
        } elseif (str_contains($message, '429')) {
            $errorType   = 'RATE_LIMIT';
            $userMessage = 'Too many requests. Please wait and try again.';
            $statusCode  = 429;
        }

        return response()->json([
            'success' => false,
            'error'   => [
                'type'    => $errorType,
                'message' => $userMessage,
            ],
        ], $statusCode);
    }

/**
 * Get all pages with complete metrics including keywords
 */
    public function getPagesWithMetrics(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $startTime = microtime(true);

        $request->validate([
            'site_url'         => 'required|string',
            'start_date'       => 'nullable|date',
            'end_date'         => 'nullable|date',
            'date_range'       => 'nullable|string',
            'country'          => 'nullable|string',
            'include_keywords' => 'nullable|boolean',
            'limit'            => 'nullable|integer|min:1|max:1000',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            $pages = $this->fetchPagesData(
                $accessToken,
                $dates['current'],
                $request->country,
                $request->limit ?? 100
            );

            // Step 2: If requested, fetch keyword data for each page
            if ($request->include_keywords ?? true) {
                $pages = $this->enrichPagesWithKeywords(
                    $accessToken,
                    $pages,
                    $dates['current'],
                    $request->country
                );
            }

            $responseTime = round(microtime(true) - $startTime, 2);

            return response()->json([
                'success'  => true,
                'pages'    => $pages,
                'metadata' => [
                    'total_pages'   => count($pages),
                    'fetched_at'    => Carbon::now()->toIso8601String(),
                    'response_time' => $responseTime,
                    'site_url'      => $this->siteUrl,
                    'country'       => $request->country ?? 'global',
                    'date_range'    => $dates['current'],
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Fetch pages data WITH COUNTRY FILTER
 */
    protected function fetchPagesData($accessToken, $dateRange, $country = null, $limit = 100)
    {
        try {
            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dateRange['start'],
                'endDate'    => $dateRange['end'],
                'dimensions' => ['page'],
                'rowLimit'   => $limit,
                'dataState'  => 'final',
            ];

            if ($country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch pages data');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            $pages = [];
            foreach ($rows as $row) {
                $pages[] = [
                    'page'           => $row['keys'][0] ?? '',
                    'traffic'        => (int) ($row['clicks'] ?? 0),
                    'avg_position'   => round($row['position'] ?? 0, 1),
                    'impressions'    => (int) ($row['impressions'] ?? 0),
                    'ctr'            => round(($row['ctr'] ?? 0) * 100, 2),
                    'total_keywords' => 0,
                    'top_keyword'    => null,
                ];
            }

            return $pages;

        } catch (Exception $e) {
            throw $e;
        }
    }

/**
 * Enrich pages with keyword data WITH COUNTRY FILTER
 */
    protected function enrichPagesWithKeywords($accessToken, $pages, $dateRange, $country = null)
    {
        foreach ($pages as &$page) {
            try {
                $keywords = $this->fetchKeywordsForPage(
                    $accessToken,
                    $page['page'],
                    $dateRange,
                    $country
                );

                $page['total_keywords'] = count($keywords);

                if (! empty($keywords)) {
                    usort($keywords, function ($a, $b) {
                        return $b['impressions'] - $a['impressions'];
                    });

                    $page['top_keyword'] = [
                        'query'       => $keywords[0]['query'],
                        'impressions' => $keywords[0]['impressions'],
                        'clicks'      => $keywords[0]['clicks'],
                        'position'    => $keywords[0]['position'],
                    ];
                }

            } catch (Exception $e) {
                throw $e;
            }
        }

        return $pages;
    }

/**
 * Fetch keywords for a specific page WITH COUNTRY FILTER
 */
    protected function fetchKeywordsForPage($accessToken, $pageUrl, $dateRange, $country = null)
    {
        try {
            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dateRange['start'],
                'endDate'    => $dateRange['end'],
                'dimensions' => ['query'],
                'rowLimit'   => 25000,
                'dataState'  => 'final',
            ];

            $filters = [
                [
                    'dimension'  => 'page',
                    'expression' => $pageUrl,
                    'operator'   => 'equals',
                ],
            ];

            if ($country) {
                $filters[] = [
                    'dimension'  => 'country',
                    'expression' => strtolower($country),
                    'operator'   => 'equals',
                ];
            }

            $requestBody['dimensionFilterGroups'] = [
                ['filters' => $filters],
            ];

            $response = Http::withToken($accessToken)->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch keywords for page');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            $keywords = [];
            foreach ($rows as $row) {
                $keywords[] = [
                    'query'       => $row['keys'][0] ?? '',
                    'position'    => round($row['position'] ?? 0, 1),
                    'clicks'      => (int) ($row['clicks'] ?? 0),
                    'impressions' => (int) ($row['impressions'] ?? 0),
                ];
            }

            return $keywords;

        } catch (Exception $e) {
            throw $e;
        }
    }

// ============================================ Pages Count Ranking on Page 1

/**
 * Get total organic pages and pages ranking on page 1
 */
    public function getSiteStats(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dates['current']['start'],
                'endDate'    => $dates['current']['end'],
                'dimensions' => ['page'],
                'rowLimit'   => 5000,
                'dataState'  => 'final',
            ];

            if ($request->country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($request->country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch site stats');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            $totalOrganicPages = count($rows);
            $pagesOnFirstPage  = 0;

            // Count pages with position <= 10
            foreach ($rows as $row) {
                if (($row['position'] ?? 0) <= 10) {
                    $pagesOnFirstPage++;
                }
            }

            return response()->json([
                'success' => true,
                'data'    => [
                    'total_organic_pages'     => $totalOrganicPages,
                    'pages_ranking_on_page_1' => $pagesOnFirstPage,
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Get keywords with flexible options
 */
    public function getKeywords(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'        => 'required|string',
            'country'         => 'nullable|string',
            'date_range'      => 'nullable|string',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date',
            'limit'           => 'nullable|integer|min:1|max:25000',
            'fields'          => 'nullable',
            'min_impressions' => 'nullable|integer',
            'min_position'    => 'nullable|numeric',
            'max_position'    => 'nullable|numeric',
            'include_pages'   => 'nullable|boolean',
            'include_summary' => 'nullable|boolean',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            // Initialize service if not injected
            if (! $this->keywordService) {
                $this->keywordService = new GoogleSearchConsoleService($accessToken);
            } else {
                $this->keywordService->setAccessToken($accessToken);
            }

            $keywords = $this->keywordService->getKeywords($request->site_url, [
                'country'         => $request->country,
                'date_range'      => $request->date_range ?? 'last_30_days',
                'start_date'      => $request->start_date,
                'end_date'        => $request->end_date,
                'limit'           => $request->limit ?? 1000,
                'fields'          => $request->fields ?? 'all',
                'min_impressions' => $request->min_impressions ?? 0,
                'min_position'    => $request->min_position ?? 0,
                'max_position'    => $request->max_position ?? 100,
                'include_pages'   => $request->include_pages ?? true,
                'include_summary' => $request->include_summary ?? true,
                'use_cache'       => true,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $keywords,
                'count'   => count($keywords),
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    public function getMonthlyMetrics(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
            'metrics'    => 'nullable|array',
            'metrics.*'  => 'in:impressions,clicks,ctr,position',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl    = $this->normalizeSiteUrl($request->site_url);
            $requestedMetrics = $request->metrics ?? ['impressions', 'clicks'];

            $dates     = $this->getDateRanges($request);
            $startDate = Carbon::parse($dates['current']['start']);
            $endDate   = Carbon::parse($dates['current']['end']);

            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $startDate->format('Y-m-d'),
                'endDate'    => $endDate->format('Y-m-d'),
                'dimensions' => ['date'],
                'dataState'  => 'final',
            ];

            if ($request->country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($request->country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)
                ->timeout(60)
                ->retry(2, 100)
                ->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch metrics data');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            // Format daily data instead of aggregating by month
            $dailyData = [];
            $totals    = [
                'impressions' => 0,
                'clicks'      => 0,
            ];

            foreach ($rows as $row) {
                $dayData = [
                    'date' => $row['keys'][0] ?? '',
                ];

                if (in_array('impressions', $requestedMetrics)) {
                    $dayData['impressions'] = (int) ($row['impressions'] ?? 0);
                    $totals['impressions'] += $dayData['impressions'];
                }

                if (in_array('clicks', $requestedMetrics)) {
                    $dayData['clicks'] = (int) ($row['clicks'] ?? 0);
                    $totals['clicks'] += $dayData['clicks'];
                }

                if (in_array('ctr', $requestedMetrics)) {
                    $dayData['ctr'] = round(($row['ctr'] ?? 0) * 100, 2);
                }

                if (in_array('position', $requestedMetrics)) {
                    $dayData['position'] = round($row['position'] ?? 0, 1);
                }

                $dailyData[] = $dayData;
            }

            $summary = [
                'days_covered' => count($dailyData),
                'period'       => [
                    'start' => $startDate->format('Y-m-d'),
                    'end'   => $endDate->format('Y-m-d'),
                ],
            ];

            if (in_array('impressions', $requestedMetrics)) {
                $summary['total_impressions']         = $totals['impressions'];
                $summary['average_daily_impressions'] = count($dailyData) > 0 ?
                round($totals['impressions'] / count($dailyData)) : 0;
            }

            if (in_array('clicks', $requestedMetrics)) {
                $summary['total_clicks']         = $totals['clicks'];
                $summary['average_daily_clicks'] = count($dailyData) > 0 ?
                round($totals['clicks'] / count($dailyData)) : 0;
            }

            return response()->json([
                'success'           => true,
                'daily_data'        => $dailyData,
                'summary'           => $summary,
                'requested_metrics' => $requestedMetrics,
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

// Get daily Position by google
    public function getDailyRankings(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);

            // Get date range
            $dates = $this->getDateRanges($request);

            $url = "https://www.googleapis.com/webmasters/v3/sites/" .
            urlencode($this->siteUrl) . "/searchAnalytics/query";

            $requestBody = [
                'startDate'  => $dates['current']['start'],
                'endDate'    => $dates['current']['end'],
                'dimensions' => ['date'],
                'dataState'  => 'final',
            ];

            if ($request->country) {
                $requestBody['dimensionFilterGroups'] = [
                    [
                        'filters' => [
                            [
                                'dimension'  => 'country',
                                'expression' => strtolower($request->country),
                                'operator'   => 'equals',
                            ],
                        ],
                    ],
                ];
            }

            $response = Http::withToken($accessToken)
                ->timeout(60)
                ->retry(2, 100)
                ->post($url, $requestBody);

            if (! $response->successful()) {
                throw new Exception('Failed to fetch ranking data');
            }

            $data = $response->json();
            $rows = $data['rows'] ?? [];

            // Format daily ranking data
            $dailyRankings = [];

            foreach ($rows as $row) {
                $dailyRankings[] = [
                    'date'     => $row['keys'][0] ?? '',
                    'position' => round($row['position'] ?? 0, 1),
                ];
            }

            return response()->json([
                'success'        => true,
                'daily_rankings' => $dailyRankings,
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    public function getOrganicPagesByTraffic(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            // Use existing method to fetch pages - increase limit to get all pages
            $pages = $this->fetchPagesData(
                $accessToken,
                $dates['current'],
                $request->country,
                5000// Get more pages for complete distribution
            );

            // Define traffic ranges
            $trafficRanges = [
                ['min' => 0, 'max' => 0, 'label' => '0'],
                ['min' => 1, 'max' => 100, 'label' => '1 - 100'],
                ['min' => 101, 'max' => 1000, 'label' => '101 - 1000'],
                ['min' => 1001, 'max' => 5000, 'label' => '1001 - 5000'],
                ['min' => 5001, 'max' => 10000, 'label' => '5001 - 10000'],
                ['min' => 10001, 'max' => PHP_INT_MAX, 'label' => '10001+'],
            ];

            // Initialize buckets
            $buckets = [];
            foreach ($trafficRanges as $range) {
                $buckets[$range['label']] = [
                    'range'              => $range['label'],
                    'pages_count'        => 0,
                    'total_traffic'      => 0,
                    'pages_percentage'   => 0,
                    'traffic_percentage' => 0,
                ];
            }

            // Calculate totals
            $totalPages   = count($pages);
            $totalTraffic = array_sum(array_column($pages, 'traffic'));

            // Categorize pages into buckets
            foreach ($pages as $page) {
                $traffic = $page['traffic'];

                foreach ($trafficRanges as $range) {
                    if ($traffic >= $range['min'] && $traffic <= $range['max']) {
                        $buckets[$range['label']]['pages_count']++;
                        $buckets[$range['label']]['total_traffic'] += $traffic;
                        break;
                    }
                }
            }

            // Calculate percentages
            foreach ($buckets as &$bucket) {
                $bucket['pages_percentage'] = $totalPages > 0 ?
                round(($bucket['pages_count'] / $totalPages) * 100, 1) : 0;
                $bucket['traffic_percentage'] = $totalTraffic > 0 ?
                round(($bucket['total_traffic'] / $totalTraffic) * 100, 1) : 0;
            }

            // Convert to indexed array for response
            $distribution = array_values($buckets);

            return response()->json([
                'success'      => true,
                'distribution' => $distribution,
                'summary'      => [
                    'total_pages'           => $totalPages,
                    'total_traffic'         => $totalTraffic,
                    'pages_with_traffic'    => $totalPages - $buckets['0']['pages_count'],
                    'traffic_concentration' => $this->calculateTrafficConcentration($pages, $totalTraffic),
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Calculate traffic concentration metrics
 */
    protected function calculateTrafficConcentration($pages, $totalTraffic)
    {
        if (empty($pages) || $totalTraffic == 0) {
            return [
                'top_10_percent_pages_traffic_share' => 0,
                'top_page_traffic_share'             => 0,
            ];
        }

        // Sort pages by traffic descending
        usort($pages, function ($a, $b) {
            return $b['traffic'] - $a['traffic'];
        });

        // Calculate top 10% of pages traffic share
        $top10PercentCount   = max(1, ceil(count($pages) * 0.1));
        $top10PercentTraffic = array_sum(array_column(array_slice($pages, 0, $top10PercentCount), 'traffic'));

        return [
            'top_10_percent_pages_traffic_share' => round(($top10PercentTraffic / $totalTraffic) * 100, 1),
            'top_page_traffic_share'             => round(($pages[0]['traffic'] / $totalTraffic) * 100, 1),
        ];
    }

    // Organic keyword poistion Daily metrics
    public function getDailyKeywordDistribution(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            $startDate = Carbon::parse($dates['current']['start']);
            $endDate   = Carbon::parse($dates['current']['end']);
            $dailyData = [];

            // Loop through each day to get position distribution
            $currentDate = $startDate->copy();

            while ($currentDate <= $endDate) {
                $dayData = $this->fetchDayKeywordDistribution(
                    $accessToken,
                    $currentDate->format('Y-m-d'),
                    $request->country
                );

                $dailyData[] = [
                    'date'           => $currentDate->format('Y-m-d'),
                    'total_keywords' => $dayData['total'],
                    'distribution'   => $dayData['distribution'],
                ];

                $currentDate->addDay();
            }

            return response()->json([
                'success'            => true,
                'daily_distribution' => $dailyData,
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    protected function fetchDayKeywordDistribution($accessToken, $date, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $date,
            'endDate'    => $date,
            'dimensions' => ['query'],
            'rowLimit'   => 25000,
            'dataState'  => 'final',
        ];

        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'country',
                            'expression' => strtolower($country),
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            throw new Exception('Failed to fetch keyword distribution');
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];

        // Count keywords in position ranges
        $distribution = [
            'position_1'      => 0,
            'position_2_3'    => 0,
            'position_4_10'   => 0,
            'position_11_20'  => 0,
            'position_21_50'  => 0,
            'position_51_100' => 0,
        ];

        foreach ($rows as $row) {
            $position = $row['position'] ?? 0;

            if ($position <= 1) {
                $distribution['position_1']++;
            } elseif ($position <= 3) {
                $distribution['position_2_3']++;
            } elseif ($position <= 10) {
                $distribution['position_4_10']++;
            } elseif ($position <= 20) {
                $distribution['position_11_20']++;
            } elseif ($position <= 50) {
                $distribution['position_21_50']++;
            } elseif ($position <= 100) {
                $distribution['position_51_100']++;
            }
        }

        return [
            'total'        => count($rows),
            'distribution' => $distribution,
        ];
    }
    // -=--------------- End ------------- Organic keyword poistion Daily metrics

    public function getKeywordMovements(Request $request)
    {
        set_time_limit(300); // 5 minutes
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'          => 'required|string',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date',
            'date_range'        => 'nullable|string',
            'country'           => 'nullable|string',
            'comparison_period' => 'nullable|string|in:day,week,month',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            $startDate        = Carbon::parse($dates['current']['start']);
            $endDate          = Carbon::parse($dates['current']['end']);
            $comparisonPeriod = $request->comparison_period ?? 'week';

            $dailyMovements = [];
            $currentDate    = $startDate->copy();

            // Skip initial period where we don't have comparison data
            $skipDays = $comparisonPeriod === 'day' ? 1 : ($comparisonPeriod === 'week' ? 7 : 30);
            $currentDate->addDays($skipDays);

            while ($currentDate <= $endDate) {
                // Define comparison dates based on period
                if ($comparisonPeriod === 'day') {
                    $currentStart  = $currentDate->format('Y-m-d');
                    $currentEnd    = $currentDate->format('Y-m-d');
                    $previousStart = $currentDate->copy()->subDay()->format('Y-m-d');
                    $previousEnd   = $currentDate->copy()->subDay()->format('Y-m-d');
                } elseif ($comparisonPeriod === 'week') {
                    $currentStart  = $currentDate->copy()->subDays(6)->format('Y-m-d');
                    $currentEnd    = $currentDate->format('Y-m-d');
                    $previousStart = $currentDate->copy()->subDays(13)->format('Y-m-d');
                    $previousEnd   = $currentDate->copy()->subDays(7)->format('Y-m-d');
                } else { // month
                    $currentStart  = $currentDate->copy()->subDays(29)->format('Y-m-d');
                    $currentEnd    = $currentDate->format('Y-m-d');
                    $previousStart = $currentDate->copy()->subDays(59)->format('Y-m-d');
                    $previousEnd   = $currentDate->copy()->subDays(30)->format('Y-m-d');
                }

                // Fetch keywords for both periods
                $currentKeywords  = $this->fetchPeriodKeywords($accessToken, $currentStart, $currentEnd, $request->country);
                $previousKeywords = $this->fetchPeriodKeywords($accessToken, $previousStart, $previousEnd, $request->country);

                // Calculate movements
                $movements = $this->calculateMovements($currentKeywords, $previousKeywords);

                $dailyMovements[] = [
                    'date'     => $currentDate->format('Y-m-d'),
                    'new'      => $movements['new'],
                    'improved' => $movements['improved'],
                    'declined' => $movements['declined'],
                    'lost'     => $movements['lost'],
                    'stable'   => $movements['stable'],
                ];

                $currentDate->addDay();
            }

            return response()->json([
                'success'           => true,
                'daily_movements'   => $dailyMovements,
                'comparison_period' => $comparisonPeriod,
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    protected function fetchPeriodKeywords($accessToken, $startDate, $endDate, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'dimensions' => ['query'],
            'rowLimit'   => 25000,
            'dataState'  => 'final',
        ];

        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'country',
                            'expression' => strtolower($country),
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data     = $response->json();
        $keywords = [];

        foreach ($data['rows'] ?? [] as $row) {
            $keywords[$row['keys'][0]] = [
                'position'    => $row['position'] ?? 0,
                'impressions' => $row['impressions'] ?? 0,
            ];
        }

        return $keywords;
    }

    protected function calculateMovements($current, $previous)
    {
        $new      = 0;
        $improved = 0;
        $declined = 0;
        $lost     = 0;
        $stable   = 0;

        // Check current keywords
        foreach ($current as $keyword => $currentData) {
            if (! isset($previous[$keyword])) {
                $new++;
            } else {
                $positionChange = $previous[$keyword]['position'] - $currentData['position'];

                if ($positionChange > 0.5) {
                    $improved++;
                } elseif ($positionChange < -0.5) {
                    $declined++;
                } else {
                    $stable++;
                }
            }
        }

        // Check lost keywords
        foreach ($previous as $keyword => $data) {
            if (! isset($current[$keyword])) {
                $lost++;
            }
        }

        return [
            'new'      => $new,
            'improved' => $improved,
            'declined' => $declined,
            'lost'     => $lost,
            'stable'   => $stable,
        ];
    }

    public function getSitemaps(Request $request)
    {

        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url' => 'required|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            if (! $this->keywordService) {
                $this->keywordService = new GoogleSearchConsoleService($accessToken);
            } else {
                $this->keywordService->setAccessToken($accessToken);
            }

            $sitemaps = $this->keywordService->getSitemaps($request->site_url);

            // Calculate totals
            $totalPages    = 0;
            $totalVideos   = 0;
            $totalImages   = 0;
            $totalErrors   = 0;
            $totalWarnings = 0;

            foreach ($sitemaps as $sitemap) {
                $totalPages += $sitemap['discovered_pages'];
                $totalVideos += $sitemap['discovered_videos'];
                $totalImages += $sitemap['discovered_images'];
                $totalErrors += $sitemap['errors'];
                $totalWarnings += $sitemap['warnings'];
            }

            return response()->json([
                'success'  => true,
                'sitemaps' => $sitemaps,
                'summary'  => [
                    'total_sitemaps' => count($sitemaps),
                    'total_pages'    => $totalPages,
                    'total_videos'   => $totalVideos,
                    'total_images'   => $totalImages,
                    'total_errors'   => $totalErrors,
                    'total_warnings' => $totalWarnings,
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    public function createEvent(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'event_date'     => 'required|date',
            'event_type'     => 'required|string',
            'affected_scope' => 'required|in:page,site',
            'page_url'       => 'nullable|required_if:affected_scope,page|string',
        ]);

        $user = $request->user();

        // Store in database (you'll need to create events table)
        $event = \DB::table('site_events')->insert([
            'user_id'        => $user->id,
            'name'           => $request->name,
            'event_date'     => $request->event_date,
            'event_type'     => $request->event_type,
            'affected_scope' => $request->affected_scope,
            'page_url'       => $request->page_url,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
        ]);
    }

    public function getEvents(Request $request)
    {
        $user = $request->user();

        $events = \DB::table('site_events')
            ->where('user_id', $user->id)
            ->orderBy('event_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'events'  => $events,
        ]);
    }

    public function getEventDetails(Request $request, $eventId)
    {
        set_time_limit(300);

        $request->validate([
            'comparison_period' => 'required|in:1_week,2_weeks,1_month',
            'site_url'          => 'required|string',
        ]);

        $user        = $request->user();
        $accessToken = $this->getValidAccessToken($user);

        if (! $accessToken) {
            return response()->json([
                'success' => false,
                'error'   => ['message' => 'Not authenticated'],
            ], 401);
        }

        $event = \DB::table('site_events')
            ->where('id', $eventId)
            ->where('user_id', $user->id)
            ->first();

        if (! $event) {
            return response()->json(['success' => false, 'error' => 'Event not found'], 404);
        }

        $eventDate  = Carbon::parse($event->event_date);
        $daysBefore = $this->getPeriodDays($request->comparison_period);
        $daysAfter  = $daysBefore;

        $beforeStart = $eventDate->copy()->subDays($daysBefore);
        $beforeEnd   = $eventDate->copy()->subDay();
        $afterStart  = $eventDate->copy()->addDay();
        $afterEnd    = $eventDate->copy()->addDays($daysAfter);

        // Normalize the page URL for GSC
        $targetUrl = null;
        if ($event->affected_scope === 'page' && $event->page_url) {
            // Ensure URL matches GSC format
            $targetUrl = $this->normalizeSiteUrl($event->page_url);
        }

        // Fetch aggregated metrics for before/after
        $beforeMetrics = $this->fetchPageAggregatedMetrics(
            $accessToken,
            $request->site_url,
            $beforeStart->format('Y-m-d'),
            $beforeEnd->format('Y-m-d'),
            $targetUrl
        );

        $afterMetrics = $this->fetchPageAggregatedMetrics(
            $accessToken,
            $request->site_url,
            $afterStart->format('Y-m-d'),
            $afterEnd->format('Y-m-d'),
            $targetUrl
        );

        // Get keyword-level data
        $beforeKeywords = $this->fetchPageKeywords(
            $accessToken,
            $request->site_url,
            $beforeStart->format('Y-m-d'),
            $beforeEnd->format('Y-m-d'),
            $targetUrl
        );

        $afterKeywords = $this->fetchPageKeywords(
            $accessToken,
            $request->site_url,
            $afterStart->format('Y-m-d'),
            $afterEnd->format('Y-m-d'),
            $targetUrl
        );

        // Get daily trend data
        $dailyMetrics = $this->fetchDailyTrend(
            $accessToken,
            $request->site_url,
            $beforeStart->format('Y-m-d'),
            $afterEnd->format('Y-m-d'),
            $targetUrl
        );

        // Calculate comparison
        $comparison = [
            'keywords_count' => [
                'before'         => count($beforeKeywords),
                'after'          => count($afterKeywords),
                'change'         => count($afterKeywords) - count($beforeKeywords),
                'change_percent' => $this->calculatePercentChange(count($beforeKeywords), count($afterKeywords)),
            ],
            'traffic'        => [
                'before'         => $beforeMetrics['clicks'],
                'after'          => $afterMetrics['clicks'],
                'change'         => $afterMetrics['clicks'] - $beforeMetrics['clicks'],
                'change_percent' => $this->calculatePercentChange($beforeMetrics['clicks'], $afterMetrics['clicks']),
            ],
            'impressions'    => [
                'before'         => $beforeMetrics['impressions'],
                'after'          => $afterMetrics['impressions'],
                'change'         => $afterMetrics['impressions'] - $beforeMetrics['impressions'],
                'change_percent' => $this->calculatePercentChange($beforeMetrics['impressions'], $afterMetrics['impressions']),
            ],
            'avg_position'   => [
                'before'      => $beforeMetrics['position'],
                'after'       => $afterMetrics['position'],
                'change'      => round($beforeMetrics['position'] - $afterMetrics['position'], 1),
                'improvement' => $beforeMetrics['position'] > $afterMetrics['position'],
            ],
            'ctr'            => [
                'before' => $beforeMetrics['ctr'],
                'after'  => $afterMetrics['ctr'],
                'change' => round($afterMetrics['ctr'] - $beforeMetrics['ctr'], 2),
            ],
        ];

        // Add keywords comparison for page events
        if ($event->affected_scope === 'page') {
            $comparison['top_keywords_before'] = array_slice($beforeKeywords, 0, 10);
            $comparison['top_keywords_after']  = array_slice($afterKeywords, 0, 10);
        }

        return response()->json([
            'success'     => true,
            'event'       => $event,
            'comparison'  => $comparison,
            'daily_trend' => $dailyMetrics,
            'period'      => [
                'before' => ['start' => $beforeStart->format('Y-m-d'), 'end' => $beforeEnd->format('Y-m-d')],
                'after'  => ['start' => $afterStart->format('Y-m-d'), 'end' => $afterEnd->format('Y-m-d')],
            ],
        ]);
    }

    protected function fetchPageAggregatedMetrics($accessToken, $siteUrl, $startDate, $endDate, $pageUrl = null)
    {
        $this->siteUrl = $this->normalizeSiteUrl($siteUrl);

        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'dataState' => 'final',
        ];

        // Add page filter if provided
        if ($pageUrl) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'page',
                            'expression' => $pageUrl,
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [
                'clicks'      => 0,
                'impressions' => 0,
                'ctr'         => 0,
                'position'    => 0,
            ];
        }

        $data = $response->json();
        $row  = $data['rows'][0] ?? null;

        if (! $row) {
            return [
                'clicks'      => 0,
                'impressions' => 0,
                'ctr'         => 0,
                'position'    => 0,
            ];
        }

        return [
            'clicks'      => (int) ($row['clicks'] ?? 0),
            'impressions' => (int) ($row['impressions'] ?? 0),
            'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
            'position'    => round($row['position'] ?? 0, 1),
        ];
    }

    protected function fetchPageKeywords($accessToken, $siteUrl, $startDate, $endDate, $pageUrl = null)
    {
        $this->siteUrl = $this->normalizeSiteUrl($siteUrl);

        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'dimensions' => ['query'],
            'rowLimit'   => 1000,
            'dataState'  => 'final',
        ];

        if ($pageUrl) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'page',
                            'expression' => $pageUrl,
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data     = $response->json();
        $keywords = [];

        foreach ($data['rows'] ?? [] as $row) {
            $keywords[] = [
                'keyword'     => $row['keys'][0] ?? '',
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'position'    => round($row['position'] ?? 0, 1),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
            ];
        }

        // Sort by impressions
        usort($keywords, function ($a, $b) {
            return $b['impressions'] - $a['impressions'];
        });

        return $keywords;
    }

    protected function fetchDailyTrend($accessToken, $siteUrl, $startDate, $endDate, $pageUrl = null)
    {
        $this->siteUrl = $this->normalizeSiteUrl($siteUrl);

        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'dimensions' => ['date'],
            'dataState'  => 'final',
        ];

        if ($pageUrl) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'page',
                            'expression' => $pageUrl,
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data      = $response->json();
        $dailyData = [];

        foreach ($data['rows'] ?? [] as $row) {
            $dailyData[] = [
                'date'        => $row['keys'][0] ?? '',
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'position'    => round($row['position'] ?? 0, 1),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
            ];
        }

        return $dailyData;
    }

    protected function getPeriodDays($period)
    {
        switch ($period) {
            case '1_week':
                return 7;
            case '2_weeks':
                return 14;
            case '1_month':
                return 30;
            default:
                return 14;
        }
    }

    protected function calculatePercentChange($before, $after)
    {
        if ($before == 0) {
            return $after > 0 ? 100 : 0;
        }
        return round((($after - $before) / $before) * 100, 1);
    }

    public function getDetailedKeywordMovements(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'      => 'required|string',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date',
            'date_range'    => 'nullable|string',
            'country'       => 'nullable|string',
            'include_pages' => 'nullable|boolean',
            'limit'         => 'nullable|integer|min:1',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);

            // Fetch current and previous period data with pages
            $currentData = $this->fetchDetailedKeywordsWithPages(
                $accessToken,
                $dates['current'],
                $request->country,
                $request->limit ?? 1000
            );

            $previousData = $this->fetchDetailedKeywordsWithPages(
                $accessToken,
                $dates['previous'],
                $request->country,
                $request->limit ?? 1000
            );

            // Calculate detailed movements
            $movements = $this->calculateDetailedMovements($currentData, $previousData);

            return response()->json([
                'success' => true,
                'data'    => $movements,
                'period'  => [
                    'current'  => $dates['current'],
                    'previous' => $dates['previous'],
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

    protected function fetchDetailedKeywordsWithPages($accessToken, $dateRange, $country = null, $limit = 1000)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $dateRange['start'],
            'endDate'    => $dateRange['end'],
            'dimensions' => ['query', 'page'], // Include both keyword and page
            'rowLimit'   => 25000,
            'dataState'  => 'final',
        ];

        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'country',
                            'expression' => strtolower($country),
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            throw new Exception('Failed to fetch detailed keywords');
        }

        $data     = $response->json();
        $keywords = [];

        // Group by keyword and aggregate pages
        foreach ($data['rows'] ?? [] as $row) {
            $keyword = $row['keys'][0] ?? '';
            $page    = $row['keys'][1] ?? '';

            if (! isset($keywords[$keyword])) {
                $keywords[$keyword] = [
                    'keyword'           => $keyword,
                    'total_clicks'      => 0,
                    'total_impressions' => 0,
                    'best_position'     => 999,
                    'avg_position'      => 0,
                    'position_sum'      => 0,
                    'position_count'    => 0,
                    'pages'             => [],
                ];
            }

            // Add page data
            $keywords[$keyword]['pages'][] = [
                'url'         => $page,
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'position'    => round($row['position'] ?? 0, 1),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
            ];

            // Aggregate metrics
            $keywords[$keyword]['total_clicks'] += (int) ($row['clicks'] ?? 0);
            $keywords[$keyword]['total_impressions'] += (int) ($row['impressions'] ?? 0);
            $keywords[$keyword]['position_sum'] += $row['position'] ?? 0;
            $keywords[$keyword]['position_count']++;

            if ($row['position'] < $keywords[$keyword]['best_position']) {
                $keywords[$keyword]['best_position'] = round($row['position'], 1);
            }
        }

        // Calculate averages and sort pages
        foreach ($keywords as &$keywordData) {
            $keywordData['avg_position'] = round(
                $keywordData['position_sum'] / $keywordData['position_count'],
                1
            );
            $keywordData['avg_ctr'] = $keywordData['total_impressions'] > 0
            ? round(($keywordData['total_clicks'] / $keywordData['total_impressions']) * 100, 2)
            : 0;

            // Sort pages by impressions
            usort($keywordData['pages'], function ($a, $b) {
                return $b['impressions'] - $a['impressions'];
            });

            $keywordData['top_page']   = $keywordData['pages'][0]['url'] ?? null;
            $keywordData['page_count'] = count($keywordData['pages']);

            unset($keywordData['position_sum']);
            unset($keywordData['position_count']);
        }

        return $keywords;
    }

    protected function calculateDetailedMovements($current, $previous)
    {
        $movements = [
            'new'      => [],
            'improved' => [],
            'declined' => [],
            'lost'     => [],
            'stable'   => [],
            'summary'  => [
                'new_count'      => 0,
                'improved_count' => 0,
                'declined_count' => 0,
                'lost_count'     => 0,
                'stable_count'   => 0,
            ],
        ];

        // Check current keywords
        foreach ($current as $keyword => $currentData) {
            if (! isset($previous[$keyword])) {
                // New keyword
                $movements['new'][] = [
                    'keyword'             => $keyword,
                    'current_position'    => $currentData['best_position'],
                    'current_clicks'      => $currentData['total_clicks'],
                    'current_impressions' => $currentData['total_impressions'],
                    'current_ctr'         => $currentData['avg_ctr'],
                    'pages'               => $currentData['pages'],
                    'page_count'          => $currentData['page_count'],
                    'top_page'            => $currentData['top_page'],
                ];
                $movements['summary']['new_count']++;
            } else {
                // Compare positions
                $previousData      = $previous[$keyword];
                $positionChange    = $previousData['best_position'] - $currentData['best_position'];
                $clicksChange      = $currentData['total_clicks'] - $previousData['total_clicks'];
                $impressionsChange = $currentData['total_impressions'] - $previousData['total_impressions'];

                $movementData = [
                    'keyword'                    => $keyword,
                    'previous_position'          => $previousData['best_position'],
                    'current_position'           => $currentData['best_position'],
                    'position_change'            => round($positionChange, 1),
                    'previous_clicks'            => $previousData['total_clicks'],
                    'current_clicks'             => $currentData['total_clicks'],
                    'clicks_change'              => $clicksChange,
                    'clicks_change_percent'      => $this->calculatePercentChange(
                        $previousData['total_clicks'],
                        $currentData['total_clicks']
                    ),
                    'previous_impressions'       => $previousData['total_impressions'],
                    'current_impressions'        => $currentData['total_impressions'],
                    'impressions_change'         => $impressionsChange,
                    'impressions_change_percent' => $this->calculatePercentChange(
                        $previousData['total_impressions'],
                        $currentData['total_impressions']
                    ),
                    'previous_ctr'               => $previousData['avg_ctr'],
                    'current_ctr'                => $currentData['avg_ctr'],
                    'ctr_change'                 => round($currentData['avg_ctr'] - $previousData['avg_ctr'], 2),
                    'pages'                      => $currentData['pages'],
                    'page_count'                 => $currentData['page_count'],
                    'top_page'                   => $currentData['top_page'],
                    'previous_page_count'        => $previousData['page_count'],
                    'page_count_change'          => $currentData['page_count'] - $previousData['page_count'],
                ];

                if ($positionChange > 0.5) {
                    $movements['improved'][] = $movementData;
                    $movements['summary']['improved_count']++;
                } elseif ($positionChange < -0.5) {
                    $movements['declined'][] = $movementData;
                    $movements['summary']['declined_count']++;
                } else {
                    $movements['stable'][] = $movementData;
                    $movements['summary']['stable_count']++;
                }
            }
        }

        // Check for lost keywords
        foreach ($previous as $keyword => $previousData) {
            if (! isset($current[$keyword])) {
                $movements['lost'][] = [
                    'keyword'              => $keyword,
                    'previous_position'    => $previousData['best_position'],
                    'previous_clicks'      => $previousData['total_clicks'],
                    'previous_impressions' => $previousData['total_impressions'],
                    'previous_ctr'         => $previousData['avg_ctr'],
                    'pages'                => $previousData['pages'],
                    'page_count'           => $previousData['page_count'],
                    'top_page'             => $previousData['top_page'],
                ];
                $movements['summary']['lost_count']++;
            }
        }

        // Sort each category by impact
        usort($movements['new'], function ($a, $b) {
            return $b['current_impressions'] - $a['current_impressions'];
        });

        usort($movements['improved'], function ($a, $b) {
            return $b['impressions_change'] - $a['impressions_change'];
        });

        usort($movements['declined'], function ($a, $b) {
            return $a['impressions_change'] - $b['impressions_change'];
        });

        usort($movements['lost'], function ($a, $b) {
            return $b['previous_impressions'] - $a['previous_impressions'];
        });

        return $movements;
    }

// Folder Structure Api ==== Site Structure

    public function getSiteStructureWithMetrics(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            // Get API key from config
            $apiKey = config('services.myaio_api_key.api_key');

            if (! $apiKey) {
                throw new Exception('MyAIO API key not configured');
            }

            // Step 1: Construct WordPress API endpoint using the site URL
            $siteUrl = $request->site_url;

            // Clean up the site URL to get the base domain
            $cleanedUrl = $this->cleanSiteUrl($siteUrl);

            // Construct the WordPress endpoint
            $wpApiUrl = $cleanedUrl . '/wp-json/myaio/v1/folder-structure?api_key=' . $apiKey;

            Log::info('Fetching site structure from: ' . $cleanedUrl . '/wp-json/myaio/v1/folder-structure');

            // Step 2: Fetch folder structure from WordPress API
            $wpResponse = Http::timeout(60)->get($wpApiUrl);

            if (! $wpResponse->successful()) {
                throw new Exception('Failed to fetch site structure from WordPress endpoint');
            }

            $siteStructure = $wpResponse->json();

            // Step 3: Normalize the site URL for GSC
            $this->siteUrl = $this->normalizeSiteUrl($siteUrl);
            $dates         = $this->getDateRanges($request);

            // Step 4: Fetch all pages metrics from GSC
            $gscMetrics = $this->fetchAllPagesMetrics(
                $accessToken,
                $dates['current'],
                $request->country
            );

            // Step 5: Enrich structure with metrics
            $enrichedStructure = $this->enrichStructureWithMetrics(
                $siteStructure,
                $gscMetrics,
                $siteUrl
            );

            return response()->json([
                'success'  => true,
                'data'     => $enrichedStructure,
                'metadata' => [
                    'fetched_at' => Carbon::now()->toIso8601String(),
                    'site_url'   => $this->siteUrl,
                    'date_range' => $dates['current'],
                ],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Clean and format site URL for WordPress API
 */
    protected function cleanSiteUrl($url)
    {
        // Remove any trailing slashes
        $url = rtrim($url, '/');

        // Add https:// if no protocol is specified
        if (! preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }

        // Remove www. if present (optional - depends on your WordPress setup)
        // $url = str_replace('www.', '', $url);

        return $url;
    }

/**
 * Fetch all pages metrics from GSC in one call
 */
    protected function fetchAllPagesMetrics($accessToken, $dateRange, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $dateRange['start'],
            'endDate'    => $dateRange['end'],
            'dimensions' => ['page'],
            'rowLimit'   => 25000, // Maximum to get all pages
            'dataState'  => 'final',
        ];

        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'country',
                            'expression' => strtolower($country),
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data    = $response->json();
        $metrics = [];

        // Create a lookup array by URL path
        foreach ($data['rows'] ?? [] as $row) {
            $pageUrl = $row['keys'][0] ?? '';

            // Parse the URL to get the path
            $parsedUrl = parse_url($pageUrl);
            $path      = $parsedUrl['path'] ?? '/';

            // Store metrics by path for easy lookup
            $metrics[$path] = [
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
                'position'    => round($row['position'] ?? 0, 1),
            ];

            // Also store with full URL
            $metrics[$pageUrl] = [
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
                'position'    => round($row['position'] ?? 0, 1),
            ];
        }

        // Also fetch keyword count for each page
        $keywordMetrics = $this->fetchKeywordCountsForPages($accessToken, $dateRange, $country);

        // Merge keyword counts into metrics
        foreach ($keywordMetrics as $path => $keywordData) {
            if (isset($metrics[$path])) {
                $metrics[$path]['organic_keywords'] = $keywordData['keyword_count'];
            }
        }

        return $metrics;
    }

// ... [Keep all the other helper methods from the previous implementation]

/**
 * Fetch keyword counts for all pages
 */
    protected function fetchKeywordCountsForPages($accessToken, $dateRange, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $requestBody = [
            'startDate'  => $dateRange['start'],
            'endDate'    => $dateRange['end'],
            'dimensions' => ['page', 'query'], // Get page + keyword combinations
            'rowLimit'   => 25000,
            'dataState'  => 'final',
        ];

        if ($country) {
            $requestBody['dimensionFilterGroups'] = [
                [
                    'filters' => [
                        [
                            'dimension'  => 'country',
                            'expression' => strtolower($country),
                            'operator'   => 'equals',
                        ],
                    ],
                ],
            ];
        }

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data          = $response->json();
        $keywordCounts = [];

        // Count unique keywords per page
        foreach ($data['rows'] ?? [] as $row) {
            $pageUrl   = $row['keys'][0] ?? '';
            $parsedUrl = parse_url($pageUrl);
            $path      = $parsedUrl['path'] ?? '/';

            if (! isset($keywordCounts[$path])) {
                $keywordCounts[$path] = ['keyword_count' => 0];
            }
            $keywordCounts[$path]['keyword_count']++;

            // Also store with full URL
            if (! isset($keywordCounts[$pageUrl])) {
                $keywordCounts[$pageUrl] = ['keyword_count' => 0];
            }
            $keywordCounts[$pageUrl]['keyword_count']++;
        }

        return $keywordCounts;
    }

/**
 * Enrich the WordPress structure with GSC metrics
 */
    protected function enrichStructureWithMetrics($structure, $gscMetrics, $siteUrl)
    {
        // Parse the base site URL
        $parsedSiteUrl = parse_url($siteUrl);
        $siteHost      = $parsedSiteUrl['host'] ?? '';

        // Process root level
        if (isset($structure['root'])) {
            $rootPath                         = '/';
            $structure['organic_traffic']     = $gscMetrics[$rootPath]['clicks'] ?? 0;
            $structure['organic_impressions'] = $gscMetrics[$rootPath]['impressions'] ?? 0;
            $structure['organic_keywords']    = $gscMetrics[$rootPath]['organic_keywords'] ?? 0;
            $structure['organic_pages']       = $this->countPagesInMetrics($gscMetrics);
            $structure['subdirectories']      = count($structure['structure'] ?? []);
        }

        // Process each folder in the structure
        if (isset($structure['structure']) && is_array($structure['structure'])) {
            $structure['structure'] = $this->enrichFoldersRecursively(
                $structure['structure'],
                $gscMetrics,
                $siteHost,
                $structure['base_path'] ?? ''
            );
        }

        return $structure;
    }

/**
 * Recursively enrich folders with metrics
 */
    protected function enrichFoldersRecursively($folders, $gscMetrics, $siteHost, $basePath)
    {
        foreach ($folders as &$folder) {
            $urlPath = $this->convertFilePathToUrlPath($folder['path'] ?? '', $basePath, $siteHost);

            $folder['organic_traffic']     = 0;
            $folder['organic_impressions'] = 0;
            $folder['organic_keywords']    = 0;
            $folder['organic_pages']       = 0;

            $folderMetrics = $this->calculateFolderMetrics($urlPath, $gscMetrics);

            $folder['organic_traffic']     = $folderMetrics['clicks'];
            $folder['organic_impressions'] = $folderMetrics['impressions'];
            $folder['organic_keywords']    = $folderMetrics['keywords'];
            $folder['organic_pages']       = $folderMetrics['pages'];
            $folder['subdirectories']      = count($folder['subfolders'] ?? []);

            if (isset($folder['subfolders']) && is_array($folder['subfolders'])) {
                $folder['subfolders'] = $this->enrichFoldersRecursively(
                    $folder['subfolders'],
                    $gscMetrics,
                    $siteHost,
                    $basePath
                );
            }
        }

        return $folders;
    }

/**
 * Convert file system path to URL path
 */
    protected function convertFilePathToUrlPath($filePath, $basePath, $siteHost)
    {
        $relativePath = str_replace($basePath, '', $filePath);

        $relativePath = str_replace('//', '/', $relativePath);
        $relativePath = trim($relativePath, '/');

        if (empty($relativePath)) {
            return '/';
        }

        return '/' . $relativePath . '/';
    }

/**
 * Calculate aggregated metrics for a folder
 */
    protected function calculateFolderMetrics($folderPath, $gscMetrics)
    {
        $totalClicks      = 0;
        $totalImpressions = 0;
        $totalKeywords    = 0;
        $pageCount        = 0;

        foreach ($gscMetrics as $path => $metrics) {

            if (strpos($path, $folderPath) === 0) {
                $totalClicks += $metrics['clicks'] ?? 0;
                $totalImpressions += $metrics['impressions'] ?? 0;
                $totalKeywords += $metrics['organic_keywords'] ?? 0;
                $pageCount++;
            }
        }

        return [
            'clicks'      => $totalClicks,
            'impressions' => $totalImpressions,
            'keywords'    => $totalKeywords,
            'pages'       => $pageCount,
        ];
    }

/**
 * Count total pages in metrics
 */
    protected function countPagesInMetrics($gscMetrics)
    {
        $uniquePaths = [];
        foreach ($gscMetrics as $path => $metrics) {
            if (strpos($path, 'http') !== 0) {
                $uniquePaths[$path] = true;
            }
        }
        return count($uniquePaths);
    }
// ================ Keyword Detail With Serp + Gsc
/**
 * Get comprehensive keyword details combining GSC historical data and Serpstat metrics
 */
    public function getKeywordDetail(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'keyword'    => 'required|string',
            'site_url'   => 'required|string',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'date_range' => 'nullable|string',
            'country'    => 'nullable|string',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $keyword       = $request->keyword;
            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);
            $country       = $request->country ?? 'us';

            // 1. Fetch GSC Historical Data
            $gscData = $this->fetchKeywordHistoricalData(
                $accessToken,
                $keyword,
                $dates,
                $country
            );

            // 2. Fetch current Serpstat metrics (search volume, CPC, competition)
            $serpstatMetrics = $this->fetchSerpstatKeywordMetrics($keyword);

            // 3. Fetch SERP top 10 results from Serpstat
            $serpResults = $this->fetchSerpstatSERPResults($keyword);

            // 4. Combine all data
            $response = [
                'success'         => true,
                'keyword'         => $keyword,
                'country'         => $country,
                'date_range'      => $dates['current'],

                // GSC Historical Data
                'historical_data' => $gscData['daily_data'],
                'summary'         => $gscData['summary'],

                // Serpstat Current Metrics - Enhanced structure
                'current_metrics' => [
                    'search_volume'         => $serpstatMetrics['search_volume'] ?? 0,
                    'cpc'                   => $serpstatMetrics['cpc'] ?? 0, // Cost per click
                    'competition'           => $serpstatMetrics['competition'] ?? 0,
                    'keyword_difficulty'    => $serpstatMetrics['keyword_difficulty'] ?? 0,
                    'search_intent'         => $serpstatMetrics['search_intent'] ?? $this->classifySearchIntent($keyword),
                    'traffic_value'         => $this->calculateTrafficValue(
                        $serpstatMetrics['search_volume'] ?? 0,
                        $serpstatMetrics['cpc'] ?? 0,
                        $gscData['summary']['avg_position'] ?? 0
                    ),
                    'potential_traffic'     => $this->calculatePotentialTraffic(
                        $serpstatMetrics['search_volume'] ?? 0,
                        1// Position 1 for potential
                    ),
                    'found_results'         => $serpstatMetrics['found_results'] ?? 0,
                    'monthly_search_volume' => $serpstatMetrics['search_volume'] ?? 0, // Current monthly volume
                    'search_volume_trend'   => $serpstatMetrics['trend'] ?? [],        // Would be populated if using getTaskResult
                ],

                // SERP Competition Data
                'serp_overview'   => $serpResults,
            ];

            return response()->json($response);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Fetch keyword historical data from GSC
 */
    protected function fetchKeywordHistoricalData($accessToken, $keyword, $dates, $country)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $filters = [
            [
                'dimension'  => 'query',
                'expression' => $keyword,
                'operator'   => 'equals',
            ],
        ];

        if ($country && $country !== 'global') {
            $filters[] = [
                'dimension'  => 'country',
                'expression' => strtolower($country),
                'operator'   => 'equals',
            ];
        }

        // Fetch daily data
        $requestBody = [
            'startDate'             => $dates['current']['start'],
            'endDate'               => $dates['current']['end'],
            'dimensions'            => ['date'],
            'dataState'             => 'final',
            'dimensionFilterGroups' => [
                [
                    'filters' => $filters,
                ],
            ],
        ];

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            throw new Exception('Failed to fetch keyword data from GSC');
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];

        $dailyData        = [];
        $totalClicks      = 0;
        $totalImpressions = 0;
        $positionSum      = 0;
        $dataPoints       = 0;

        foreach ($rows as $row) {
            $clicks      = (int) ($row['clicks'] ?? 0);
            $impressions = (int) ($row['impressions'] ?? 0);
            $position    = $row['position'] ?? 0;

            $dailyData[] = [
                'date'        => $row['keys'][0] ?? '',
                'clicks'      => $clicks,
                'impressions' => $impressions,
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
                'position'    => round($position, 1),
            ];

            $totalClicks += $clicks;
            $totalImpressions += $impressions;
            $positionSum += $position;
            $dataPoints++;
        }

        $avgPosition = $dataPoints > 0 ? round($positionSum / $dataPoints, 1) : 0;
        $avgCtr      = $totalImpressions > 0 ? round(($totalClicks / $totalImpressions) * 100, 2) : 0;

        return [
            'daily_data' => $dailyData,
            'summary'    => [
                'total_clicks'      => $totalClicks,
                'total_impressions' => $totalImpressions,
                'avg_ctr'           => $avgCtr,
                'avg_position'      => $avgPosition,
                'data_points'       => $dataPoints,
            ],
        ];
    }

/**
 * Fetch keyword metrics from Serpstat
 */
    protected function fetchSerpstatKeywordMetrics($keyword)
    {
        if (! config('services.serpstat.token')) {
            return $this->getEmptyKeywordMetrics();
        }

        $retries   = 2;
        $attempt   = 0;
        $lastError = null;

        while ($attempt <= $retries) {
            try {
                $client    = new \GuzzleHttp\Client();
                $requestId = (string) \Str::uuid();

                $response = $client->request('POST', 'https://api.serpstat.com/v4/', [
                    'headers'         => [
                        'Content-Type' => 'application/json',
                        'Token'        => config('services.serpstat.token'),
                    ],
                    'json'            => [
                        'id'     => $requestId,
                        'method' => 'SerpstatKeywordProcedure.getKeywordsInfo',
                        'params' => [
                            'keywords'    => [$keyword],
                            'se'          => 'g_us',
                            'withIntents' => true,
                        ],
                    ],
                    'timeout'         => 45,
                    'connect_timeout' => 10,
                    'http_errors'     => false,
                ]);

                $statusCode = $response->getStatusCode();

                if ($statusCode === 429) {
                    $attempt++;
                    if ($attempt <= $retries) {
                        sleep(2 * $attempt);
                        continue;
                    }
                }

                if ($statusCode !== 200) {
                    throw new \Exception("Serpstat API returned status code: {$statusCode}");
                }

                $responseData = json_decode($response->getBody(), true);

                if (isset($responseData['error'])) {
                    if (strpos($responseData['error']['message'] ?? '', 'rate') !== false) {
                        $attempt++;
                        if ($attempt <= $retries) {
                            sleep(2 * $attempt);
                            continue;
                        }
                    }
                    return $this->getEmptyKeywordMetrics();
                }

                $result = $responseData['result']['data'][0] ?? null;

                if (! $result) {
                    return $this->getEmptyKeywordMetrics();
                }

                return [
                    'search_volume'      => $result['region_queries_count'] ?? 0,
                    'cpc'                => $result['cost'] ?? 0,
                    'competition'        => $result['concurrency'] ?? 0,
                    'keyword_difficulty' => $result['difficulty'] ?? 0,
                    'search_intent'      => isset($result['intents'][0]) ? $result['intents'][0] : null,
                    'found_results'      => $result['found_results'] ?? 0,
                    'trend'              => [],
                    'keyword_actual'     => $result['keyword'] ?? $keyword,
                ];

            } catch (\GuzzleHttp\Exception\TimeoutException $e) {
                $lastError = 'Timeout while fetching keyword metrics';
                $attempt++;
                if ($attempt <= $retries) {
                    sleep(1);
                    continue;
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $attempt++;
                if ($attempt <= $retries) {
                    sleep(1);
                    continue;
                }
            }
        }

        \Log::warning('Serpstat keyword metrics fetch failed after retries', [
            'keyword'  => $keyword,
            'error'    => $lastError,
            'attempts' => $attempt,
        ]);

        return $this->getEmptyKeywordMetrics();
    }

/**
 * Fetch SERP results from Serpstat
 */
    protected function fetchSerpstatSERPResults($keyword)
    {
        if (! config('services.serpstat.token')) {
            return [];
        }

        $retries   = 2;
        $attempt   = 0;
        $lastError = null;

        while ($attempt <= $retries) {
            try {
                $client    = new \GuzzleHttp\Client();
                $requestId = (string) \Str::uuid();

                $response = $client->request('POST', 'https://api.serpstat.com/v4/', [
                    'headers'         => [
                        'Content-Type' => 'application/json',
                        'Token'        => config('services.serpstat.token'),
                    ],
                    'json'            => [
                        'id'     => $requestId,
                        'method' => 'SerpstatKeywordProcedure.getKeywordFullTop',
                        'params' => [
                            'keyword' => $keyword,
                            'se'      => 'g_us',
                        ],
                    ],
                    'timeout'         => 60, // Fixed from 1000
                    'connect_timeout' => 10,
                    'http_errors'     => false,
                ]);

                $statusCode = $response->getStatusCode();

                if ($statusCode === 429) {
                    $attempt++;
                    if ($attempt <= $retries) {
                        sleep(3 * $attempt);
                        continue;
                    }
                }

                if ($statusCode !== 200) {
                    throw new \Exception("Serpstat API returned status code: {$statusCode}");
                }

                $responseData = json_decode($response->getBody(), true);

                if (isset($responseData['error'])) {
                    if (strpos($responseData['error']['message'] ?? '', 'not found') !== false) {
                        return [];
                    }

                    if (strpos($responseData['error']['message'] ?? '', 'rate') !== false) {
                        $attempt++;
                        if ($attempt <= $retries) {
                            sleep(3 * $attempt);
                            continue;
                        }
                    }

                    throw new \Exception('Failed to fetch SERP data: ' . ($responseData['error']['message'] ?? 'Unknown'));
                }

                $results     = $responseData['result']['top'] ?? [];
                $serpResults = [];

                foreach ($results as $result) {
                    $serpResults[] = [
                        'position'         => $result['position'] ?? 0,
                        'url'              => $result['url'] ?? '',
                        'domain'           => $result['domain'] ?? '',
                        'title'            => $result['title'] ?? '',
                        'snippet'          => $result['snippet'] ?? '',
                        'domain_rating'    => $result['domain_sdr'] ?? 0,
                        'domain_authority' => $result['domain_sdr'] ?? 0,
                        'backlinks'        => $result['domain_in_urls_count'] ?? 0,
                        'page_ref_domains' => $result['domain_in_domains_count'] ?? 0,
                        'organic_traffic'  => $result['domain_keywords_organic'] ?? 0,
                        'organic_keywords' => $result['domain_keywords_organic'] ?? 0,
                        'fb_shares'        => $result['fb_shares'] ?? 0,
                        'pinterest_shares' => $result['pinterest_shares'] ?? 0,
                        'page_backlinks'   => $result['url_keywords_count'] ?? 0,
                        'page_domains'     => $result['domain_in_domains_count'] ?? 0,
                        'raw_metrics'      => [
                            'domain_visibility'            => $result['domain_visibility'] ?? null,
                            'domain_keywords_ppc'          => $result['domain_keywords_ppc'] ?? null,
                            'domain_top_10_keywords_count' => $result['domain_top_10_keywords_count'] ?? null,
                            'domain_sdr'                   => $result['domain_sdr'] ?? null,
                            'domain_out_urls_count'        => $result['domain_out_urls_count'] ?? null,
                            'url_keywords_count'           => $result['url_keywords_count'] ?? null,
                        ],
                    ];
                }

                return $serpResults;

            } catch (\GuzzleHttp\Exception\TimeoutException $e) {
                $lastError = 'Timeout while fetching SERP results';
                $attempt++;
                if ($attempt <= $retries) {
                    sleep(2);
                    continue;
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $attempt++;

                if (strpos($e->getMessage(), 'not found') !== false) {
                    return [];
                }

                if ($attempt <= $retries) {
                    sleep(2);
                    continue;
                }
            }
        }

        \Log::warning('Serpstat SERP fetch failed after retries', [
            'keyword'  => $keyword,
            'error'    => $lastError,
            'attempts' => $attempt,
        ]);

        return [];
    }

/**
 * Calculate traffic value based on position
 */
    protected function calculateTrafficValue($searchVolume, $cpc, $position)
    {
        if ($searchVolume == 0 || $cpc == 0) {
            return 0;
        }

        // CTR by position (industry averages)
        $ctrByPosition = [
            1  => 0.285,
            2  => 0.157,
            3  => 0.103,
            4  => 0.068,
            5  => 0.049,
            6  => 0.036,
            7  => 0.028,
            8  => 0.023,
            9  => 0.019,
            10 => 0.016,
        ];

        $roundedPosition = min(10, max(1, round($position)));
        $ctr             = $ctrByPosition[$roundedPosition] ?? 0.01;

        $estimatedTraffic = $searchVolume * $ctr;
        return round($estimatedTraffic * $cpc, 2);
    }

/**
 * Calculate potential traffic for a given position
 */
    protected function calculatePotentialTraffic($searchVolume, $targetPosition = 1)
    {
        if ($searchVolume == 0) {
            return 0;
        }

        $ctrByPosition = [
            1  => 0.285,
            2  => 0.157,
            3  => 0.103,
            4  => 0.068,
            5  => 0.049,
            6  => 0.036,
            7  => 0.028,
            8  => 0.023,
            9  => 0.019,
            10 => 0.016,
        ];

        $ctr = $ctrByPosition[$targetPosition] ?? 0.01;
        return round($searchVolume * $ctr);
    }

/**
 * Classify search intent based on keyword patterns
 */
    protected function classifySearchIntent($keyword)
    {
        $keyword = strtolower($keyword);

        // Navigational patterns
        if (preg_match('/\b(website|site|login|sign in|homepage)\b/', $keyword)) {
            return 'navigational';
        }

        // Transactional patterns
        if (preg_match('/\b(buy|purchase|order|shop|price|cost|cheap|deal|coupon|discount|sale)\b/', $keyword)) {
            return 'transactional';
        }

        // Commercial patterns
        if (preg_match('/\b(best|top|review|compare|vs|comparison|near me|service|repair|installation)\b/', $keyword)) {
            return 'commercial';
        }

        // Informational patterns
        if (preg_match('/\b(what|how|why|when|where|who|guide|tutorial|tips|learn|define|meaning)\b/', $keyword)) {
            return 'informational';
        }

        // Default to informational if no clear pattern
        return 'informational';
    }

/**
 * Get empty keyword metrics structure
 */
    protected function getEmptyKeywordMetrics()
    {
        return [
            'search_volume'      => 0,
            'cpc'                => 0,
            'competition'        => 0,
            'keyword_difficulty' => 0,
            'search_intent'      => null,
            'found_results'      => 0,
            'trend'              => [],
        ];
    }

    protected function formatSerpResultsForDisplay($serpResults)
    {
        $formatted = [];

        foreach ($serpResults as $index => $result) {

            if ($result['position'] > 100) {
                continue;
            }

            $formatted[] = [
                'pos'              => $result['position'],
                'page_url'         => $result['url'],
                'domain'           => $result['domain'],
                'domain_rating'    => $this->formatMetric($result['domain_rating']),
                'domain_authority' => $this->formatMetric($result['domain_authority']),
                'backlinks'        => $this->formatLargeNumber($result['backlinks']),
                'page_ref_domains' => $this->formatLargeNumber($result['page_ref_domains']),
                'organic_traffic'  => $this->formatLargeNumber($result['organic_traffic']),
            ];
        }

        return $formatted;
    }

/**
 * Helper method to format large numbers (e.g., 259.5M, 913K)
 */
    protected function formatLargeNumber($number)
    {
        if ($number >= 1000000000) {
            return round($number / 1000000000, 1) . 'B';
        } elseif ($number >= 1000000) {
            return round($number / 1000000, 1) . 'M';
        } elseif ($number >= 1000) {
            return round($number / 1000, 1) . 'K';
        }
        return (string) $number;
    }

/**
 * Helper method to format metrics with +/- indicators
 */
    protected function formatMetric($value)
    {
        if ($value === null || $value === 0) {
            return '0';
        }

        return (string) round($value);
    }

// =================== Pages View Detail
/**
 * Get comprehensive page details with keywords and metrics
 * Add this method to GoogleSearchConsoleController.php
 */
    public function getPageDetail(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        $request->validate([
            'page_url'        => 'required|string',
            'site_url'        => 'required|string',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date',
            'date_range'      => 'nullable|string',
            'country'         => 'nullable|string',
            'enrich_keywords' => 'nullable|boolean',
            'keyword_limit'   => 'nullable|integer|min:10|max:1000',
        ]);

        try {
            $user        = $request->user();
            $accessToken = $this->getValidAccessToken($user);

            if (! $accessToken) {
                return response()->json([
                    'success' => false,
                    'error'   => ['message' => 'Not authenticated'],
                ], 401);
            }

            $this->siteUrl = $this->normalizeSiteUrl($request->site_url);
            $dates         = $this->getDateRanges($request);
            $pageUrl       = $request->page_url;
            $country       = $request->country;

            // 1. Get page aggregate metrics for current period only
            $currentMetrics = $this->fetchPageAggregatedMetrics(
                $accessToken,
                $this->siteUrl,
                $dates['current']['start'],
                $dates['current']['end'],
                $pageUrl
            );

            $dailyData = $this->fetchPageDailyData(
                $accessToken,
                $pageUrl,
                $dates['current'],
                $country
            );

            $keywords = $this->fetchDetailedKeywordsForPage(
                $accessToken,
                $pageUrl,
                $dates['current'],
                $country,
                $request->keyword_limit ?? 1000
            );

            if ($request->enrich_keywords ?? true) {
                $keywords = $this->enrichKeywordsWithSerpstat($keywords);
            }

            usort($keywords, function ($a, $b) {
                return $b['impressions'] - $a['impressions'];
            });

            return response()->json([
                'success'    => true,
                'page_url'   => $pageUrl,
                'metrics'    => [
                    'traffic'     => $currentMetrics['clicks'],
                    'impressions' => $currentMetrics['impressions'],
                    'position'    => $currentMetrics['position'],
                    'keywords'    => count($keywords),
                ],
                'daily_data' => $dailyData,
                'keywords'   => $keywords,
                'summary'    => [
                    'total_keywords'    => count($keywords),
                    'total_traffic'     => $currentMetrics['clicks'],
                    'total_impressions' => $currentMetrics['impressions'],
                    'avg_position'      => $currentMetrics['position'],
                    'avg_ctr'           => $currentMetrics['ctr'],
                ],
                'period'     => $dates['current'],
            ]);

        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }

/**
 * Fetch daily data for a specific page
 */
    protected function fetchPageDailyData($accessToken, $pageUrl, $dateRange, $country = null)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $filters = [
            [
                'dimension'  => 'page',
                'expression' => $pageUrl,
                'operator'   => 'equals',
            ],
        ];

        if ($country) {
            $filters[] = [
                'dimension'  => 'country',
                'expression' => strtolower($country),
                'operator'   => 'equals',
            ];
        }

        $requestBody = [
            'startDate'             => $dateRange['start'],
            'endDate'               => $dateRange['end'],
            'dimensions'            => ['date'],
            'dataState'             => 'final',
            'dimensionFilterGroups' => [
                ['filters' => $filters],
            ],
        ];

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [];
        }

        $data      = $response->json();
        $dailyData = [];

        foreach ($data['rows'] ?? [] as $row) {
            $dailyData[] = [
                'date'        => $row['keys'][0] ?? '',
                'clicks'      => (int) ($row['clicks'] ?? 0),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
                'position'    => round($row['position'] ?? 0, 1),
            ];
        }

        return $dailyData;
    }

/**
 * Fetch detailed keywords for a specific page with all metrics
 */
    protected function fetchDetailedKeywordsForPage($accessToken, $pageUrl, $dateRange, $country = null, $limit = 1000)
    {
        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $filters = [
            [
                'dimension'  => 'page',
                'expression' => $pageUrl,
                'operator'   => 'equals',
            ],
        ];

        if ($country) {
            $filters[] = [
                'dimension'  => 'country',
                'expression' => strtolower($country),
                'operator'   => 'equals',
            ];
        }

        $requestBody = [
            'startDate'             => $dateRange['start'],
            'endDate'               => $dateRange['end'],
            'dimensions'            => ['query'],
            'rowLimit'              => min($limit, 25000),
            'dataState'             => 'final',
            'dimensionFilterGroups' => [
                ['filters' => $filters],
            ],
        ];

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            throw new Exception('Failed to fetch keywords for page');
        }

        $data     = $response->json();
        $keywords = [];

        foreach ($data['rows'] ?? [] as $row) {
            $keywords[] = [
                'keyword'          => $row['keys'][0] ?? '',
                'current_position' => round($row['position'] ?? 0, 1),
                'traffic'          => (int) ($row['clicks'] ?? 0),
                'impressions'      => (int) ($row['impressions'] ?? 0),
                'ctr'              => round(($row['ctr'] ?? 0) * 100, 2),
                'url'              => $pageUrl,
                'sv'               => 0,
                'cpc'              => 0,
            ];
        }

        return $keywords;
    }

/**
 * Enrich keywords with Serpstat data (Search Volume and CPC)
 */
    protected function enrichKeywordsWithSerpstat($keywords)
    {
        if (empty($keywords)) {
            return $keywords;
        }

        if (! config('services.serpstat.token')) {
            return $keywords;
        }

        try {

            $batchSize        = 100;
            $batches          = array_chunk($keywords, $batchSize);
            $enrichedKeywords = [];

            foreach ($batches as $batch) {

                $keywordStrings = array_column($batch, 'keyword');

                $serpstatData = $this->fetchSerpstatBatchKeywords($keywordStrings);

                foreach ($batch as $keyword) {

                    $keywordText = $keyword['keyword'];

                    $serpstatInfo = $serpstatData[$keywordText] ??
                    $serpstatData[strtolower($keywordText)] ??
                        null;

                    if ($serpstatInfo) {
                        $keyword['sv']  = $serpstatInfo['search_volume'];
                        $keyword['cpc'] = $serpstatInfo['cpc'];

                    } else {
                    }

                    $enrichedKeywords[] = $keyword;
                }
            }

            return $enrichedKeywords;

        } catch (\Exception $e) {

            // Return keywords without enrichment if Serpstat fails
            return $keywords;
        }
    }

/**
 * Fetch batch of keywords from Serpstat
 */
    protected function fetchSerpstatBatchKeywords($keywords)
    {
        try {
            $client    = new \GuzzleHttp\Client();
            $requestId = (string) \Str::uuid();

            $response = $client->request('POST', 'https://api.serpstat.com/v4/', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Token'        => config('services.serpstat.token'),
                ],
                'json'    => [
                    'id'     => $requestId,
                    'method' => 'SerpstatKeywordProcedure.getKeywordsInfo',
                    'params' => [
                        'keywords' => $keywords,
                        'se'       => 'g_us',
                    ],
                ],
                'timeout' => 30,
            ]);

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['error'])) {
                return [];
            }

            $results = [];
            foreach ($responseData['result']['data'] ?? [] as $item) {
                $results[$item['keyword']] = [
                    'search_volume' => $item['region_queries_count'] ?? 0,
                    'cpc'           => $item['cost'] ?? 0,
                ];
            }

            return $results;

        } catch (\Exception $e) {
            return [];
        }
    }

/**
 * Fetch page aggregated metrics with country support
 */
    protected function fetchPageAggregatedMetricsWithCountry($accessToken, $siteUrl, $startDate, $endDate, $pageUrl, $country = null)
    {
        $this->siteUrl = $this->normalizeSiteUrl($siteUrl);

        $url = "https://www.googleapis.com/webmasters/v3/sites/" .
        urlencode($this->siteUrl) . "/searchAnalytics/query";

        $filters = [
            [
                'dimension'  => 'page',
                'expression' => $pageUrl,
                'operator'   => 'equals',
            ],
        ];

        // Add country filter if provided
        if ($country) {
            // Convert 3-letter to 2-letter country code if needed
            $countryCode = strlen($country) === 3 ? strtolower(substr($country, 0, 2)) : strtolower($country);
            $filters[]   = [
                'dimension'  => 'country',
                'expression' => $countryCode,
                'operator'   => 'equals',
            ];
        }

        $requestBody = [
            'startDate'             => $startDate,
            'endDate'               => $endDate,
            'dataState'             => 'final',
            'dimensionFilterGroups' => [
                ['filters' => $filters],
            ],
        ];

        $response = Http::withToken($accessToken)
            ->timeout(60)
            ->retry(2, 100)
            ->post($url, $requestBody);

        if (! $response->successful()) {
            return [
                'clicks'      => 0,
                'impressions' => 0,
                'ctr'         => 0,
                'position'    => 0,
            ];
        }

        $data = $response->json();
        $row  = $data['rows'][0] ?? null;

        if (! $row) {
            return [
                'clicks'      => 0,
                'impressions' => 0,
                'ctr'         => 0,
                'position'    => 0,
            ];
        }

        return [
            'clicks'      => (int) ($row['clicks'] ?? 0),
            'impressions' => (int) ($row['impressions'] ?? 0),
            'ctr'         => round(($row['ctr'] ?? 0) * 100, 2),
            'position'    => round($row['position'] ?? 0, 1),
        ];
    }

}
