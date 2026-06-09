<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\JWTHelper;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\DB;

class JwtAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = JWTHelper::extractToken($request);

        if (!$token) {
            return ApiResponse::error('Token not provided', 401);
        }

        $decoded = JWTHelper::decodeToken($token);

        if (!$decoded) {
            return ApiResponse::error('Invalid or expired token', 401);
        }

        $user = DB::table('users')->where('id', $decoded->sub)->first();

        if (!$user || $user->status !== 'active') {
            return ApiResponse::error('User not found or inactive', 401);
        }

        // Add user to request
        $request->attributes->add(['user' => $user]);

        return $next($request);
    }
}
