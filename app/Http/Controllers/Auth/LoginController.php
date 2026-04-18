<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\HS256Hasher;
use App\Http\Controllers\Controller;
use App\Models\BusinessGraphKeyword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Token;
use App\Models\Project;
use App\Models\Profile;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web', ['except' => ['login', 'validate_credentials']]);
    }

    public function validate_credentials(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $credentials = $validator->validated();

        // Get user from database
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'Incorrect Email'], 401);
        }

        // Check if user is deleted
        if ($user->deleted) {
            return response()->json(['message' => 'Account Has Been Deleted.'], 401);
        }

        // Verify password using HS256Hasher
        if (!HS256Hasher::check($credentials['password'], hashedPassword: $user->password)) {
            return response()->json(['message' => 'Incorrect Password'], 401);
        }

        // Check email verification
        // if (!$user->email_verified) {
        //     Log::info('Login failed: Email not verified', ['user_id' => $user->id]);
        //     return response()->json([
        //         'message' => 'Email Not Verified.',
        //         'email_status' => 'false'
        //     ], 401);
        // }

        $otpCode = 123456; // 6-digit OTP
        Mail::to($request->email)->send(new OtpMail($otpCode, $user->full_name));

        $user->email_otp = $otpCode;
        $user->save();

        return response()->json([
            "success" => true,
            'message' => 'OTP sent to your email',
            'userId' => $user->id,
            'last_step' => $user->last_step,
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'userId'    => 'required',
            'otp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $user = User::find($data['userId']);

        if (!$user) {
            return response()->json(['message' => 'Incorrect Email'], 401);
        }

        // Check if user is deleted
        if ($user->deleted) {
            return response()->json(['message' => 'Account Has Been Deleted.'], 401);
        }

        // return $otp;
        if ($data['otp'] == $user->email_otp) {
            // Generate token
            $token = Auth::login($user);

            // Store token in database
            $existingToken = Token::where('user_id', $user->id)->first();

            if ($existingToken) {
                // Update existing token
                $existingToken->update([
                    'access_toke' => $token,
                    'refresh_toke' => $token,
                    'status' => 1,
                    'created_date' => Carbon::now(),
                ]);
            } else {
                // Create new token
                Token::create([
                    'user_id' => $user->id,
                    'access_toke' => $token,
                    'refresh_toke' => $token,
                    'status' => 1,
                    'created_date' => Carbon::now(),
                ]);
            }

            return $this->respondWithToken($token, $user);
        } else {
            return response()->json(['message' => 'Incorrect Otp'], 401);
        }
    }

    /**
     * Validate token against database
     */
    public function validateToken(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token not provided'], 401);
        }

        // Check if token exists in database and is active
        $tokenRecord = Token::where('access_toke', $token) // Using actual field name
            ->where('status', 1)
            ->first();

        if (!$tokenRecord) {
            return response()->json(['message' => 'Invalid or expired token'], 401);
        }

        // Get user
        $user = User::find($tokenRecord->user_id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 401);
        }

        return response()->json([
            'message' => 'Token is valid',
            'user' => $user,
            'token_record' => $tokenRecord
        ]);
    }

    public function logout()
    {
        $user = auth()->user();

        // Mark token as inactive in database
        if ($user) {
            Token::where('user_id', $user->id)->update([
                'status' => 0,
                'created_date' => Carbon::now(),
            ]);
        }

        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function refresh()
    {
        $newToken = auth()->refresh();
        $user = auth()->user();

        // Update token in database
        $existingToken = Token::where('user_id', $user->id)->first();

        if ($existingToken) {
            $existingToken->update([
                'access_toke' => $newToken,
                'refresh_toke' => $newToken,
                'status' => 1,
                'created_date' => Carbon::now(),
            ]);
        } else {
            Token::create([
                'user_id' => $user->id,
                'access_toke' => $newToken,
                'refresh_toke' => $newToken,
                'status' => 1,
                'created_date' => Carbon::now(),
            ]);
        }

        return $this->respondWithToken($newToken, $user);
    }

    public function me()
    {
        $user = auth()->user();

        // Also check token table for additional validation
        $token = request()->bearerToken();
        $tokenRecord = Token::where('access_toke', $token) // Using actual field name
            ->where('user_id', $user->id)
            ->where('status', 1)
            ->first();

        if (!$tokenRecord) {
            return response()->json(['message' => 'Token not found in database'], 401);
        }

        return response()->json($user);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token, $user)
    {
        $project = Project::where('user_id', $user->id)->first();

        $profile = Profile::where('user_id', $user->id)->first();

        $passwordUpdatedAt = null;
        if ($user->password_updated_at) {
            try {
                if (is_string($user->password_updated_at)) {
                    $passwordUpdatedAt = Carbon::parse($user->password_updated_at)->format('Y-m-d H:i:s');
                } else {
                    $passwordUpdatedAt = $user->password_updated_at->format('Y-m-d H:i:s');
                }
            } catch (\Exception $e) {
                Log::warning('Failed to format password_updated_at', [
                    'user_id' => $user->id,
                    'value' => $user->password_updated_at,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $keywords = collect();
        
        if($project){
        $keywords = BusinessGraphKeyword::where('project_id', $project->id)
            ->select('type', 'keyword')
            ->get()
            ->groupBy('type');
        }

        // Now, instead of getting the collection directly, convert each group to a string
        $trageted_local_keywords = $keywords->get('local_keywords', collect())->pluck('keyword')->implode(', ');
        $trageted_website_keywords = $keywords->get('website_keywords', collect())->pluck('keyword')->implode(', ');

        return response()->json([
            'message' => 'Logged In Successfully.',
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_name' => $user->username,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'pin_login_status' => $user->pin_status,
            'social_login_status' => $user->social_login_status,
            'face_id_status' => $user->face_id_status,
            'biometric_status' => $user->biometric_status,
            'birth_date' => $user->birth_date,
            'password_updated_at' => $passwordUpdatedAt,
            'access_token' => $token,
            'refresh_token' => $token, // Use the same token instead of calling auth()->refresh()
            'Profile_Image' => $user->image_url,
            'user_permissions' => $user->getAllPermissions()->pluck('name'),
            'user_role' => $user->roles->first() ? $user->roles->first()->name : null,
            'gsc_connected' => $user->gsc_connected,
            'project_url' => $project ? $project->url : null,
            'project_id' => $project ? $project->id : null,
            'website_id' => $project ? $project->website_id : null,
            'project_name' => $project ? $project->name : null,
            'profile' => $profile ? $profile->id : null,
            'business_name' => $profile ? $profile->public_business_name : null,
            'PBN'  => $profile ? $profile->public_business_name : null,
            'DBN'  => $profile ? $profile->doing_business_name : null,
            'LBN'  => $profile ? $profile->legal_business_name : null,
            'city' => $profile ? $profile->city : null,
            'country' => $profile ? $profile->country : null,
            'state' => $profile ? $profile->state : null,
            'zip_code' => $profile ? $profile->zip_code : null,
            'street_address' => $profile ? $profile->street_address : null,
            // Prefer the actual saved address; fall back to business_search if needed
            'business_address' => $profile ? ($profile->business_address ?? $profile->business_search) : null,
            // Expose EIN if available in profile
            'employee_identification_number' => $profile ? $profile->employee_identification_number : null,
            'gbp_connected' => $user->gbp_connected,
            'gbp_automate' => $user->gmb_automate,
            'psychometric_completed' => $user->psychometric_completed,
            'keywords' => [
                'local_keywords'    => $trageted_local_keywords,
                'website_keywords' => $trageted_website_keywords
            ],
            'last_step' => $user->last_step,
        ]);
    }
}
