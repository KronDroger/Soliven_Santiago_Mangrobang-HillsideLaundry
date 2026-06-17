<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (auth()->check()) {
            $user = auth()->user();

            // Check if user must change password
            if ($user->mustChangePassword()) {
                // Allow password change route to proceed
                if ($request->routeIs('change-password', 'password.change', 'password.update')) {
                    return $next($request);
                }

                // Allow logout
                if ($request->routeIs('logout')) {
                    return $next($request);
                }

                // For API requests, return JSON error
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Your password must be updated before accessing this resource.',
                        'must_change_password' => true,
                        'redirect_url' => '/change-password'
                    ], 403);
                }

                // For web requests, redirect to password change page
                return redirect()->route('change-password')->with('alert', [
                    'type' => 'warning',
                    'message' => 'Your password must be updated before you can continue.'
                ]);
            }
        }

        return $next($request);
    }
}
