<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithAuthService
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->timeout(3)
                ->post(
                    config('services.auth.url') . '/api/validate-token'
                );
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'message' => 'Authentication service unavailable.',
            ], 503);
        }

        if (!$response->successful() ||
            !$response->json('valid')) {
            return response()->json([
                'message' => 'Invalid or expired token.',
            ], 401);
        }

        $request->attributes->set(
            'authenticated_user',
            $response->json('user')
        );

        return $next($request);
    }
}