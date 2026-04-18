<?php
namespace App\Http\Controllers;

use App\Models\GoogleBusinessProfile;
use App\Models\Profile;
use App\Models\User;
use App\Services\GoogleBusinessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{

    public function __construct(private GoogleBusinessService $googleBusinessService)
    {
        // optional: $this->middleware('auth:sanctum');
    }
    /**
     * Step 1: Generate OAuth URL and return as JSON
     */
    public function redirect(Request $request, $context = 'default')
    {
        $user = $request->user();

        $state = Str::random(40);

        DB::table('google_oauth_states')->insert([
            'user_id'    => $user->id,
            'state'      => $state,
            'context'    => $context,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $url = Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/business.manage',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt'      => 'consent',
                'state'       => $state,
            ])
            ->stateless()
            ->redirect()
            ->getTargetUrl();

        return response()->json([
            'success'  => true,
            'auth_url' => $url,
        ]);
    }

    /**
     * Step 2: Handle callback from Google
     */
    public function callback(Request $request)
    {
        $state = $request->get('state');

        $stateRecord = DB::table('google_oauth_states')
            ->where('state', $state)
            ->where('created_at', '>', now()->subMinutes(10))
            ->first();

        if (! $stateRecord) {
            return redirect('/')->with('error', 'Invalid or expired state');
        }

        $user = User::find($stateRecord->user_id);
        if (! $user) {
            DB::table('google_oauth_states')->where('id', $stateRecord->id)->delete();
            return redirect('/')->with('error', 'User not found');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $hasRequiredPermissions = $this->verifyBusinessPermissions($googleUser->token);

            if (! $hasRequiredPermissions) {

                DB::table('google_oauth_states')->where('id', $stateRecord->id)->delete();

                return $this->redirectWithPermissionError($stateRecord->context);
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'google_access_token'     => $googleUser->token,
                    'google_refresh_token'    => $googleUser->refreshToken,
                    'google_token_expires_at' => now()->addSeconds($googleUser->expiresIn ?? 3600),
                    'gbp_connected'           => true,
                ]);

            DB::table('google_oauth_states')->where('id', $stateRecord->id)->delete();

            switch ($stateRecord->context) {
                case 'gbp_connect':
                    return redirect('/dashboard/gbp-galactic/overview?gbp=connected');
                case 'signup':
                    return redirect('/onboarding/step5?gbp=connected');
                case 'home':
                    return redirect('/dashboard?gbp=connected');
                default:
                    return redirect('/dashboard');
            }

        } catch (\Exception $e) {
            \Log::error('OAuth callback error: ' . $e->getMessage());
            DB::table('google_oauth_states')->where('id', $stateRecord->id)->delete();
            return redirect('/')->with('error', 'Authentication failed');
        }
    }

    public function getAccessTokenByUserId(int $userId)
    {
        $user = User::findOrFail($userId);
        try {
            $token = $this->googleBusinessService->getAccessToken($user);

            $profile = Profile::where('user_id', $userId)->first();

            $googleBusinessProfile = null;
            if ($profile) {
                $googleBusinessProfile = GoogleBusinessProfile::where('profile_id', $profile->id)
                    ->first();
            }

            return response()->json([
                'access_token' => $token,
                'location_id'  => $googleBusinessProfile ? $googleBusinessProfile->location_id : null,
                'account_id'   => $googleBusinessProfile ? $googleBusinessProfile->account_id : null,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Check if the token has business.manage scope
     */
    private function verifyBusinessPermissions($accessToken)
    {
        try {
            $response = \Illuminate\Support\Facades\Http::get('https://www.googleapis.com/oauth2/v1/tokeninfo', [
                'access_token' => $accessToken,
            ]);

            if ($response->successful()) {
                $data   = $response->json();
                $scopes = $data['scope'] ?? '';

                return str_contains($scopes, 'https://www.googleapis.com/auth/business.manage');
            }
        } catch (\Exception $e) {
            \Log::error('Failed to verify Google permissions: ' . $e->getMessage());
        }

        return false;
    }

/**
 * Redirect with permission error
 */
    private function redirectWithPermissionError($context)
    {
        $errorData = [
            'error'   => 'insufficient_permissions',
        ];

        switch ($context) {
            case 'gbp_connect':
                return redirect('/dashboard/gbp-galactic/overview?' . http_build_query($errorData));
            case 'signup':
                return redirect('/onboarding?' . http_build_query($errorData));
            case 'home':
                return redirect('/dashboard?' . http_build_query($errorData));
            default:
                return redirect('/dashboard?' . http_build_query($errorData));
        }
    }

}
