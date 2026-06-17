<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        if ($user->isAccountBlocked()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $user->is_active
                ? 'Your account is waiting for admin approval.'
                : 'Your account has been deactivated. Please contact an administrator.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $message,
                    'approval_status' => $user->approval_status,
                    'is_active' => $user->is_active,
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => $message,
            ]);
        }

        return $next($request);
    }
}