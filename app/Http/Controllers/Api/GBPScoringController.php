<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoogleBusinessProfile;
use App\Models\User;
use App\Services\GBPScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GBPScoringController extends Controller
{
    protected $scoringService;

    public function __construct(GBPScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
    }

    /**
     * Get GBP score for a user's location
     */
    public function getGbpScore(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'user_id' => 'required|integer',
            ]);

            $userId = $request->input('user_id');

            $user = User::with('profile')->find($userId);

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'error'   => 'User not found',
                ], 404);
            }

            if (! $user->gbp_connected) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Google Business Profile is not connected',
                ], 400);
            }

            if (! $user->profile) {
                return response()->json([
                    'success' => false,
                    'error'   => 'User profile not found',
                ], 404);
            }

            $gbp = GoogleBusinessProfile::where('profile_id', $user->profile->id)->first();

            if (! $gbp) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Google Business Profile not found',
                ], 404);
            }

            if (empty($gbp->account_id) || empty($gbp->location_id)) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Account ID or Location ID is missing',
                ], 400);
            }

            $result = $this->scoringService->calculateScore(
                $user,
                $gbp->account_id,
                $gbp->location_id
            );

            return response()->json($result, $result['success'] ? 200 : 500);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success'  => false,
                'error'    => 'Validation failed',
                'messages' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Failed to calculate GBP score',
                'message' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }
    }
}
