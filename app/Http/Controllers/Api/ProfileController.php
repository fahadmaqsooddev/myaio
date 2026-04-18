<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Helpers\HS256Hasher;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class ProfileController extends Controller
{

    /**
     * Update user profile information
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();

            $validator = Validator::make($request->all(), [
                'full_name' => 'sometimes|required|string|max:255',
                'email' => [
                    'sometimes',
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($user->id)
                ],
                'phone' => 'sometimes|required|string|max:20|regex:/^([0-9\s\-\+\(\)]*)$/',
                'industry' => 'sometimes|required|string|max:255',
                'country' => 'sometimes|required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $userUpdateData = [];

            if ($request->has('full_name')) {
                $userUpdateData['full_name'] = $request->full_name;
            }

            if ($request->has('email')) {
                $userUpdateData['email'] = $request->email;
            }

            if ($request->has('phone')) {
                $userUpdateData['phone'] = $request->phone;
            }

            if (!empty($userUpdateData)) {
                DB::table('users')->where('id', $user->id)->update($userUpdateData);
            }

            $profileData = [];
            if ($request->has('industry')) {
                $profileData['business_industry'] = $request->industry;
            }

            if ($request->has('country')) {
                $profileData['country'] = $request->country;
            }

            if (!empty($profileData)) {
                $existingProfile = DB::table('profile')->where('user_id', $user->id)->first();

                if ($existingProfile) {
                    DB::table('profile')->where('user_id', $user->id)->update($profileData);
                } else {
                    $profileData['user_id'] = $user->id;
                    DB::table('profile')->insert($profileData);
                }
            } else {
                $existingProfile = DB::table('profile')->where('user_id', $user->id)->first();
                if (!$existingProfile) {
                    DB::table('profile')->insert(['user_id' => $user->id]);
                }
            }

            DB::commit();

            $updatedUser = DB::table('users')->where('id', $user->id)->first();
            $updatedProfile = DB::table('profile')->where('user_id', $user->id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => [
                    'id' => $updatedUser->id,
                    'full_name' => $updatedUser->full_name ?? '',
                    'email' => $updatedUser->email ?? '',
                    'phone' => $updatedUser->phone ?? '',
                    'industry' => $updatedProfile->business_industry ?? '',
                    'country' => $updatedProfile->country ?? '',
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();

            \Log::error('Profile update failed: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating profile',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }


    public function updatePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            ], [
                'current_password.required' => 'Current password is required',
                'new_password.required' => 'New password is required',
                'new_password.min' => 'New password must be at least 8 characters',
                'new_password.regex' => 'New password must contain uppercase, lowercase, number and special character',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = auth()->user();

            if (!HS256Hasher::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect',
                    'errors' => [
                        'current_password' => ['The current password is incorrect']
                    ]
                ], 401);
            }

            if (HS256Hasher::check($request->new_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'New password cannot be the same as current password',
                    'errors' => [
                        'new_password' => ['New password must be different from current password']
                    ]
                ], 422);
            }

            $user->password = HS256Hasher::make($request->new_password);
            $user->password_updated_at = now();
            $user->timestamps = false;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully',
                'data' => [
                    'password_updated_at' => $user->password_updated_at
                ]
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Password update failed: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating password',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function add_google_business(Request $request)
    {
        $user_id = $request->user_id;
        $business_search = trim((string) $request->business_search);
        $place_id = $request->place_id;

        $profile = Profile::where('user_id', $user_id)->first();
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profile not found',
            ], 404);
        }

        // Always persist the last search text
        $profile->business_search = $business_search ?: $profile->business_search;
        $profile->save();

        $placesKey = Config::get('services.google.places_key');
        $resolved = null;

        try {
            if ($placesKey) {
                // If client supplied place_id, prefer details for richer data, else try find place by text
                if (!empty($place_id)) {
                    $detailsUrl = 'https://maps.googleapis.com/maps/api/place/details/json';
                    $detailsResp = Http::timeout(8)->get($detailsUrl, [
                        'place_id' => $place_id,
                        'fields' => 'place_id,name,formatted_address,geometry',
                        'key' => $placesKey,
                    ]);
                    if ($detailsResp->ok() && ($detailsResp['status'] ?? null) === 'OK') {
                        $r = $detailsResp['result'] ?? [];
                        $resolved = [
                            'business_location' => [
                                'place_id' => $r['place_id'] ?? null,
                                'name' => $r['name'] ?? null,
                                'formatted_address' => $r['formatted_address'] ?? null,
                            ],
                            'coordinates' => [
                                'latitude' => $r['geometry']['location']['lat'] ?? null,
                                'longitude' => $r['geometry']['location']['lng'] ?? null,
                            ],
                            'resolved_business_address' => $r['formatted_address'] ?? $business_search,
                        ];
                    }
                }

                if (!$resolved && !empty($business_search)) {
                    // Find place from text (no place_id provided)
                    $findUrl = 'https://maps.googleapis.com/maps/api/place/findplacefromtext/json';
                    $findResp = Http::timeout(8)->get($findUrl, [
                        'input' => $business_search,
                        'inputtype' => 'textquery',
                        'fields' => 'place_id,name,formatted_address,geometry',
                        'key' => $placesKey,
                    ]);

                    if ($findResp->ok() && ($findResp['status'] ?? null) === 'OK') {
                        $candidate = ($findResp['candidates'][0] ?? null);
                        if ($candidate) {
                            $resolved = [
                                'business_location' => [
                                    'place_id' => $candidate['place_id'] ?? null,
                                    'name' => $candidate['name'] ?? null,
                                    'formatted_address' => $candidate['formatted_address'] ?? null,
                                ],
                                'coordinates' => [
                                    'latitude' => $candidate['geometry']['location']['lat'] ?? null,
                                    'longitude' => $candidate['geometry']['location']['lng'] ?? null,
                                ],
                                'resolved_business_address' => $candidate['formatted_address'] ?? $business_search,
                            ];
                        }
                    }
                }
            }

            // Fallback to Geocoding API if Places didn't resolve or key missing
            if (!$resolved && !empty($business_search)) {
                $geocodeKey = Config::get('services.google.geocoding_key');
                if ($geocodeKey) {
                    $geoUrl = 'https://maps.googleapis.com/maps/api/geocode/json';
                    $geoResp = Http::timeout(8)->get($geoUrl, [
                        'address' => $business_search,
                        'key' => $geocodeKey,
                    ]);
                    if ($geoResp->ok() && ($geoResp['status'] ?? null) === 'OK') {
                        $result = $geoResp['results'][0] ?? null;
                        if ($result) {
                            $resolved = [
                                'business_location' => [
                                    'place_id' => $result['place_id'] ?? null,
                                    'name' => $result['formatted_address'] ?? null,
                                    'formatted_address' => $result['formatted_address'] ?? null,
                                ],
                                'coordinates' => [
                                    'latitude' => $result['geometry']['location']['lat'] ?? null,
                                    'longitude' => $result['geometry']['location']['lng'] ?? null,
                                ],
                                'resolved_business_address' => $result['formatted_address'] ?? $business_search,
                            ];
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Non-fatal: just fall back to raw search text
        }

        // Fallback when resolution fails
        if (!$resolved) {
            $resolved = [
                'business_location' => null,
                'coordinates' => null,
                'resolved_business_address' => $business_search,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Business Search updated successfully',
            'data' => [
                'business_search' => $business_search,
            ],
            'business_name' => $request->place_name ?? ($resolved['business_location']['name'] ?? null),
            'business_search_text' => $business_search,
            'business_location' => $resolved['business_location'],
            'coordinates' => $resolved['coordinates'],
            'resolved_business_address' => $resolved['resolved_business_address'],
            'timestamp' => now()->toIso8601String(),
        ], 200);
    }
}
