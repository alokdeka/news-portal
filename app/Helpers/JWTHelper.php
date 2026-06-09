<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JWTHelper
{
    /**
     * Generate a new JWT token for a user.
     */
    public static function generateToken($user)
    {
        $payload = [
            'iss' => config('app.url'),
            'aud' => config('app.url'),
            'iat' => time(),
            'nbf' => time(),
            'exp' => time() + config('jwt.ttl', 86400), // Default 1 day
            'sub' => $user->id,
            'role' => $user->role,
            'tenant_id' => $user->tenant_id
        ];

        return JWT::encode($payload, self::getSecret(), 'HS256');
    }

    /**
     * Decode and verify a JWT token.
     */
    public static function decodeToken($token)
    {
        try {
            return JWT::decode($token, new Key(self::getSecret(), 'HS256'));
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Extract token from authorization header.
     */
    public static function extractToken($request)
    {
        $header = $request->header('Authorization');
        
        if ($header && preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            return $matches[1];
        }
        
        return null;
    }

    /**
     * Get the JWT secret from config/env.
     */
    private static function getSecret()
    {
        return env('JWT_SECRET', config('app.key'));
    }
}
