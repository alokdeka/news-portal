<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Short-circuit all OPTIONS preflight requests before routing
        if ($request->getMethod() === 'OPTIONS') {
            return response('', 200, $this->corsHeaders($request));
        }

        $response = $next($request);

        foreach ($this->corsHeaders($request) as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }

    private function corsHeaders(Request $request): array
    {
        $allowedOrigins = explode(',', env('CORS_ALLOWED_ORIGINS', '*'));
        $origin = $request->headers->get('Origin', '*');

        $allowOrigin = in_array('*', $allowedOrigins) ? '*' : (in_array($origin, $allowedOrigins) ? $origin : '');

        return [
            'Access-Control-Allow-Origin'      => $allowOrigin ?: '*',
            'Access-Control-Allow-Methods'     => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
            'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, Accept, X-CSRF-TOKEN',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Max-Age'           => '86400',
        ];
    }
}
