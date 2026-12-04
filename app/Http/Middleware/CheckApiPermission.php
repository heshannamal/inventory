<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiPermission
{
    /**
     * Handle an incoming request.
     *
     * Validates that the authenticated user (auth()->user()) possesses
     * the specified permission using the application's existing permission structure.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission  Permission name (e.g. 'manage orders')
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = auth()->user() ?? $request->user();

        if (!$user) {
            return response()->json([
                'success'    => false,
                'message'    => 'Unauthenticated user.',
                'error_code' => 'UNAUTHENTICATED',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Check if user has permission (super_admin bypass is built into User::can())
        if (!$user->can($permission)) {
            return response()->json([
                'success'    => false,
                'message'    => "Access denied. You do not have the required '{$permission}' permission.",
                'error_code' => 'PERMISSION_DENIED',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
