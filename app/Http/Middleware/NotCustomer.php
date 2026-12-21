<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NotCustomer
{
    /**
     * Handle an incoming request.
     *
     * Blocks access for users whose role is 'customer'.
     * All other authenticated roles (admin, super_admin, staff, etc.) are allowed through.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            $isCustomer = $user->isCustomerOnly();
            $hasNoPermissions = !$user->hasRole('super_admin') && $user->getAllPermissions()->isEmpty();

            if ($isCustomer || $hasNoPermissions) {
                // Prevent infinite redirect loop if already on no_permission route
                if ($request->routeIs('no_permission')) {
                    return $next($request);
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied. You do not have permission to access this area.'
                    ], 403);
                } else {
                    return redirect()->route('no_permission')
                        ->with('error', 'Access denied. You do not have permission to access this area.');
                }
            } else {
                if ($request->routeIs('dashboard')) {
                    if(!auth()->user()->can('manage dashboard')){
                        return redirect()->route('no_permission')
                            ->with('error', 'Access denied. You do not have permission to access this area.');
                    }
                }
            }
            
        }

        return $next($request);
    }
}
