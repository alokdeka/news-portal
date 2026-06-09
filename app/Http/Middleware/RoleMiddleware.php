<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\ApiResponse;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->attributes->get('user');

        if (!$user) {
            return ApiResponse::error('Unauthorized', 401);
        }

        if (!in_array($user->role, $roles)) {
            return ApiResponse::error('Forbidden: insufficient permissions', 403);
        }

        return $next($request);
    }
}
