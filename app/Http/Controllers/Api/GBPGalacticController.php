<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Http\Controllers\Controller;


class GBPGalacticController extends Controller
{
    /**
     * Step 1: Redirect user to Google OAuth consent screen.
     */
public function redirectToGoogle(Request $request)
{
    // 1) Grab the JWT from the Authorization header
    $apiToken = $request->bearerToken();
    if (! $apiToken) {
        abort(401, 'Missing API token');
    }

    // 2) Redirect but include it in state
    return Socialite::driver('google')
        ->stateless()
        ->with(['state' => $apiToken])
        ->scopes([
            'https://www.googleapis.com/auth/business.manage',
            'openid','email','profile',
        ])
        ->with(['access_type'=>'offline','prompt'=>'consent'])
        ->redirect();
}



    /**
     * Step 2: Handle Google callback, cache tokens, and return them.
     */
public function handleGoogleCallback(Request $request)
{
    // 1) Retrieve the original API token from state
    $apiToken = $request->query('state');
    if (! $apiToken) {
        abort(401, 'Missing state token');
    }

    // 2) Tell the JWT guard to use that token
    auth()->setToken($apiToken);
    $user = Auth::user();
    if (! $user) {
        abort(401, 'Invalid or expired API token');
    }

    // 3) Now fetch the Google user
    $googleUser = Socialite::driver('google')->stateless()->user();

    // 4) Cache tokens against the correct user
    $tokens = [
        'access_token'  => $googleUser->token,
        'refresh_token' => $googleUser->refreshToken,
        'expires_at'    => now()->addSeconds($googleUser->expiresIn),
    ];
    Cache::put("google_tokens_user_{$user->id}", $tokens, now()->addDay());

    return response()->json([
        'message'    => 'Google account connected',
        'tokens'     => $tokens,
        'expires_in' => $googleUser->expiresIn,
    ]);
}


    /**
     * Step 3: List “raw” businesses from Google (unsaved).
     */
    public function listRaw()
    {
        $locations = $this->getAllLocations(Auth::id());
        return response()->json(['locations' => $locations]);
    }

    /**
     * Step 4: Given a list of locationNames, fetch insights for each.
     */
    public function saveSelection(Request $request)
    {
        $request->validate([
            'locations'   => 'required|array',
            'locations.*' => 'string',
        ]);

        $results = [];
        foreach ($request->input('locations') as $locName) {
            $results[] = [
                'location_name' => $locName,
                'insights'      => $this->fetchInsights($locName),
            ];
        }

        return response()->json([
            'message' => 'Insights fetched for selected locations',
            'results' => $results,
        ]);
    }

    /**
     * Step 5: Return all locations + their insights.
     */
    public function index()
    {
        $locations = $this->getAllLocations(Auth::id());

        $results = [];
        foreach ($locations as $loc) {
            $results[] = [
                'location' => $loc,
                'insights' => $this->fetchInsights($loc['name']),
            ];
        }

        return response()->json(['businesses' => $results]);
    }

    /**
     * Step 6: Manual “refresh all”—same as index, but returns 202.
     */
    public function refreshAll()
    {
        $locations = $this->getAllLocations(Auth::id());

        $results = [];
        foreach ($locations as $loc) {
            $results[] = [
                'location' => $loc,
                'insights' => $this->fetchInsights($loc['name']),
            ];
        }

        return response()->json([
            'message'    => 'All insights refreshed',
            'businesses' => $results,
        ], 202);
    }

    /**
     * Retrieve cached tokens, refresh if expired.
     */
    private function getTokens(int $userId): array
    {
        $cacheKey = "google_tokens_user_{$userId}";
        $tokens   = Cache::get($cacheKey);

        if (! $tokens) {
            throw new HttpResponseException(response()->json([
                'error' => 'No Google tokens found. Please connect your account.'
            ], 401));
        }

        if (Carbon::parse($tokens['expires_at'])->isPast()) {
            $refreshed = $this->refreshAccessToken($tokens['refresh_token']);
            $tokens['access_token'] = $refreshed['access_token'];
            $tokens['expires_at']   = now()->addSeconds($refreshed['expires_in']);
            Cache::put($cacheKey, $tokens, now()->addDay());
        }

        return $tokens;
    }

    /**
     * Exchange refresh_token for a new access_token.
     */
    private function refreshAccessToken(string $refreshToken): array
    {
        $resp = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id'     => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $refreshToken,
            'grant_type'    => 'refresh_token',
        ]);

        if (! $resp->successful()) {
            throw new HttpResponseException(response()->json([
                'error'   => 'Failed to refresh Google access token',
                'details' => $resp->json(),
            ], 500));
        }

        return $resp->json();
    }

    /**
     * Return all locations across all GBP accounts for this user.
     */
    private function getAllLocations(int $userId): array
    {
        $access = $this->getTokens($userId)['access_token'];

        $acctResp = Http::withToken($access)
            ->get('https://mybusiness.googleapis.com/v4/accounts');

        if (! $acctResp->successful()) {
            throw new HttpResponseException(response()->json([
                'error'   => 'Failed to list GBP accounts',
                'details' => $acctResp->json(),
            ], 500));
        }

        $all = [];
        foreach ($acctResp->json('accounts', []) as $acct) {
            $locResp = Http::withToken($access)
                ->get("https://mybusiness.googleapis.com/v4/{$acct['name']}/locations");

            if ($locResp->successful()) {
                $all = array_merge($all, $locResp->json('locations', []));
            }
        }

        return $all;
    }

    /**
     * Fetch 30-day insights for a single locationName.
     */
    private function fetchInsights(string $locationName): array
    {
        $access = $this->getTokens(Auth::id())['access_token'];

        $resp = Http::withToken($access)
            ->post("https://mybusiness.googleapis.com/v4/{$locationName}:fetchInsights", [
                'basicRequest' => [
                    'metricRequests' => [['metric' => 'ALL']],
                    'timeRange'      => [
                        'startTime' => now()->subDays(30)->toIso8601String(),
                        'endTime'   => now()->toIso8601String(),
                    ],
                ],
            ]);

        if (! $resp->successful()) {
            throw new HttpResponseException(response()->json([
                'error'   => "Failed to fetch insights for {$locationName}",
                'details' => $resp->json(),
            ], 500));
        }

        return $resp->json();
    }
}
