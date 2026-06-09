<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use App\Helpers\ApiResponse;

class RateLimitMiddleware
{
    public function handle(Request $request, Closure $next, int $maxAttempts = 10, int $decaySeconds = 60): Response
    {
        $key = 'rate_limit:' . $request->ip() . ':' . $request->path();
        $attempts = (int) Cache::get($key, 0);

        if ($attempts >= $maxAttempts) {
            return ApiResponse::error('Too many requests. Please try again later.', 429);
        }

        Cache::put($key, $attempts + 1, $decaySeconds);

        $response = $next($request);
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', max(0, $maxAttempts - $attempts - 1));

        return $response;
    }
}
