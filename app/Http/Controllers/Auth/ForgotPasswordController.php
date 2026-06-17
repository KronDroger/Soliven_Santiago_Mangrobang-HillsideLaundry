<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\SendPasswordResetToken;
use App\Rules\StrongPassword;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // Show forgot password form
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Send password reset link
    public function sendResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                // For security, don't reveal if email exists
                return response()->json([
                    'message' => 'If an account exists with this email, you will receive a password reset link.'
                ], 200);
            }

            // Generate reset token
            $resetToken = Str::random(60);
            
            // Store token in database (hashed for security)
            $user->forceFill([
                'password_reset_token' => hash('sha256', $resetToken),
                'password_reset_expires_at' => now()->addMinutes(60),
            ])->save();

            // Send email with reset link
            $user->notify(new SendPasswordResetToken($resetToken, $user->name));

            return response()->json([
                'message' => 'If an account exists with this email, you will receive a password reset link.'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Password reset error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to send reset link. Please try again.'
            ], 500);
        }
    }

    // Show password reset form
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => [
                'required',
                'string',
                'confirmed',
                new StrongPassword(8, true, true, true, true) // Enforce strong password
            ],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'error' => 'Invalid email or password reset link.'
                ], 404);
            }

            // Verify token
            if (!hash_equals($user->password_reset_token ?? '', hash('sha256', $request->token))) {
                return response()->json([
                    'error' => 'Invalid password reset link.'
                ], 400);
            }

            // Check if token has expired
            if ($user->password_reset_expires_at && now()->isAfter($user->password_reset_expires_at)) {
                return response()->json([
                    'error' => 'Password reset link has expired. Please request a new one.'
                ], 400);
            }

            // Check if new password exists in password history
            if (SecurityService::passwordExistsInHistory($user, $request->password)) {
                return response()->json([
                    'error' => 'You cannot reuse one of your last 5 passwords. Please choose a different password.'
                ], 422);
            }

            // Update password using security service for proper history tracking
            $user->updatePassword($request->password);
            
            // Clear reset token
            $user->forceFill([
                'password_reset_token' => null,
                'password_reset_expires_at' => null,
            ])->save();

            return response()->json([
                'message' => 'Password reset successfully! You can now login with your new password.',
                'redirect_url' => route('login')
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Password reset error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to reset password. Please try again.'
            ], 500);
        }
    }
}
