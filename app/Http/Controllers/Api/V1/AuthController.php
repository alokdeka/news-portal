<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Helpers\JWTHelper;
use App\Helpers\ApiResponse;
use App\Mail\PasswordResetMail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $tenant = DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();

        $exists = DB::table('users')
            ->where('tenant_id', $tenant->id)
            ->where('email', $request->email)
            ->exists();

        if ($exists) {
            return ApiResponse::error('Email already registered', 422);
        }

        $userId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenant->id,
            'name'          => $request->name,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
            'role'          => 'subscriber',
            'status'        => 'active',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $user = DB::table('users')->where('id', $userId)->first();
        $token = JWTHelper::generateToken($user);

        return ApiResponse::success([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ], 'Registration successful', 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return ApiResponse::error('Invalid credentials', 401);
        }

        if ($user->status !== 'active') {
            return ApiResponse::error('Account is inactive', 403);
        }

        $token = JWTHelper::generateToken($user);

        return ApiResponse::success([
            'token' => $token,
            'user'  => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'role'   => $user->role,
                'avatar' => $user->avatar,
            ],
        ], 'Login successful');
    }

    public function logout(Request $request)
    {
        // Stateless JWT — just signal the client to clear the token
        return ApiResponse::success(null, 'Logged out successfully');
    }

    public function refresh(Request $request)
    {
        $user = $request->attributes->get('user');
        $token = JWTHelper::generateToken($user);

        return ApiResponse::success(['token' => $token], 'Token refreshed');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = DB::table('users')->where('email', $request->email)->first();

        // Always return success to avoid email enumeration
        if ($user) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            // Build the reset URL pointing to the frontend
            $frontendUrl = rtrim(env('APP_FRONTEND_URL', env('APP_URL')), '/');
            $resetUrl = $frontendUrl . '/reset-password?token=' . $token . '&email=' . urlencode($request->email);

            // Queue the reset email (non-blocking)
            Mail::to($request->email)->queue(
                new PasswordResetMail(
                    recipientName: $user->name,
                    resetUrl: $resetUrl,
                )
            );
        }

        return ApiResponse::success(null, 'If that email is registered, a reset link has been sent.');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'token'    => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return ApiResponse::error('Invalid or expired reset token', 422);
        }

        // Token expires after 60 minutes
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return ApiResponse::error('Reset token has expired. Please request a new one.', 422);
        }

        DB::table('users')->where('email', $request->email)->update([
            'password_hash' => Hash::make($request->password),
            'updated_at'    => now(),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return ApiResponse::success(null, 'Password reset successfully');
    }

    public function me(Request $request)
    {
        $user = $request->attributes->get('user');
        $data = (array) $user;
        unset($data['password_hash']);

        return ApiResponse::success($data);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->attributes->get('user');

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'nullable|min:8|confirmed',
            'bio'      => 'nullable|string|max:1000',
        ]);

        // Check if email is already taken by another user
        $exists = DB::table('users')
            ->where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($exists) {
            return ApiResponse::error('Email is already taken by another account', 422);
        }

        $updateData = [
            'name'       => $request->name,
            'email'      => $request->email,
            'bio'        => $request->bio,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $updateData['password_hash'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $user->id)->update($updateData);

        // Fetch updated user
        $updatedUser = DB::table('users')->where('id', $user->id)->first();
        $data = (array) $updatedUser;
        unset($data['password_hash']);

        return ApiResponse::success($data, 'Profile updated successfully');
    }
}
