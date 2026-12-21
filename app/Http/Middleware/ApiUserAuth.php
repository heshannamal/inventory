<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class ApiUserAuth
{
    /**
     * Handle an incoming request for user API authentication.
     *
     * Validates Bearer token, resolves the user model, checks if active,
     * and sets the user into Laravel's Auth guard to maintain auth() globally.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success'    => false,
                'message'    => 'Authorization Bearer token is required.',
                'error_code' => 'MISSING_BEARER_TOKEN',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken || !$accessToken->tokenable) {
            return response()->json([
                'success'    => false,
                'message'    => 'Invalid or expired Bearer token.',
                'error_code' => 'INVALID_BEARER_TOKEN',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Check if token has expired
        $expiration = config('sanctum.expiration');
        if (
            ($accessToken->expires_at && $accessToken->expires_at->isPast()) ||
            ($expiration && $accessToken->created_at && $accessToken->created_at->addMinutes((int) $expiration)->isPast())
        ) {
            return response()->json([
                'success'    => false,
                'message'    => 'Bearer token has expired. Please log in again.',
                'error_code' => 'TOKEN_EXPIRED',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $user = $accessToken->tokenable;
        $user->withAccessToken($accessToken);

        // Check if user is active (if is_active attribute exists)
        if (isset($user->is_active) && (int) $user->is_active !== 1) {
            return response()->json([
                'success'    => false,
                'message'    => 'Your account is inactive or disabled.',
                'error_code' => 'ACCOUNT_INACTIVE',
            ], Response::HTTP_FORBIDDEN);
        }

        // Direct-login tokens are only valid while the account remains customer-only.
        if (str_starts_with($accessToken->name, 'direct-login:')
            && (!($user instanceof \App\Models\User) || (int) $user->is_customer !== 1
                || (int) $user->is_active !== 1 || !$user->isCustomerOnly()
                || $user->getDirectPermissions()->isNotEmpty())) {
            $accessToken->delete();
            return response()->json([
                'success' => false,
                'message' => 'The customer account is unavailable.',
                'error_code' => 'ACCOUNT_UNAVAILABLE',
            ], Response::HTTP_FORBIDDEN);
        }

        // Update last_used_at on the token
        $accessToken->forceFill(['last_used_at' => now()])->save();

        // ── Maintain global auth() state ──────────────────────────────────────
        Auth::setUser($user);
        if (function_exists('auth')) {
            auth()->setUser($user);
        }
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        return $next($request);
    }
}
