<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;


class RegisterController extends Controller
{
    public function register(Request $request)
    {

        $request->validate([
            // 'username'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:8|confirmed',
            // 'username'   => 'sometimes|nullable|string|max:255|unique:users,username',
            'last_step'  => 'required|integer'
        ]);

        DB::beginTransaction();

        try {
            // 1. Create User
            $user = User::create([
                'username'    => $request->username,
                'email'       => $request->email,
                'password'    => Hash::make($request->password),
                'full_name'   => $request->full_name,
                'phone'       => $request->contact_number,
                'last_step'   => $request->last_step ?? 0,
            ]);
            $defaultRoleName = 'user';

            $user->assignRole($defaultRoleName);

            DB::commit();

            $otpCode = 123456;
            Mail::to($request->email)->send(new OtpMail($otpCode, $user->full_name));

            $user->email_otp = $otpCode;
            $user->save();

            return response()->json([
                "success" => true,
                'message' => 'OTP sent to your email',
                'userId' => $user->id,
                'last_step' => $user->last_step,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Registration failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function check_otp(Request $request)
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

            $user->email_verified = true;
            $user->save();

            // Generate JWT
            $token = auth()->login($user);

            return response()->json([
                'token'        => $token,
                'token_type'   => 'bearer',
                'expires_in'   => auth()->factory()->getTTL() * 60,
                'user'         => $user,
                // 'profile'      => $profileData,
                // 'roles'        => method_exists($user, 'getRoleNames') ? $user->getRoleNames() : [],
                'permissions'  => method_exists($user, 'getAllPermissions') ? $user->getAllPermissions()->pluck('name') : [],
            ], 201);
        }

        return response()->json(['message' => 'Incorrect Otp'], 401);
    }
}
