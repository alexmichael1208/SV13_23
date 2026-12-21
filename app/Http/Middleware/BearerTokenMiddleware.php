<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BearerTokenMiddleware
{
    /**
     * Verify the stateless HMAC-signed Bearer token from the Authorization header.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token || !str_contains($token, '.')) {
            return $this->unauthorized();
        }

        [$encodedPayload, $signature] = explode('.', $token, 2);
        $expectedSignature = hash_hmac('sha256', $encodedPayload, (string) config('app.api_secret_key'));

        if (!hash_equals($expectedSignature, $signature)) {
            return $this->unauthorized();
        }

        $decoded = base64_decode(strtr($encodedPayload, '-_', '+/'), true);
        if ($decoded === false) {
            return $this->unauthorized();
        }

        $payload = json_decode($decoded, true);
        if (!is_array($payload) || !isset($payload['exp']) || $payload['exp'] < time()) {
            return $this->unauthorized('Token has expired');
        }

        return $next($request);
    }

    private function unauthorized(string $message = 'Unauthorized: invalid or missing token'): Response
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }
}
