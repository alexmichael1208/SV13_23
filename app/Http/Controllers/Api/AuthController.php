<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Authenticate with fixed credentials and issue a signed random Bearer token.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (
            !hash_equals((string) config('app.api_username'), $request->username) ||
            !hash_equals((string) config('app.api_password'), $request->password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid username or password',
            ], 401);
        }

        $ttl = 3600;
        $payload = json_encode([
            'sub' => $request->username,
            'jti' => bin2hex(random_bytes(32)),
            'exp' => time() + $ttl,
        ], JSON_THROW_ON_ERROR);

        $encodedPayload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encodedPayload, (string) config('app.api_secret_key'));
        $token = $encodedPayload . '.' . $signature;

        return response()->json([
            'success' => true,
            'token_type' => 'Bearer',
            'access_token' => $token,
            'expires_in' => $ttl,
        ]);
    }
}
