<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\StrongPassword;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChangePasswordController extends Controller
{
    /**
     * Show change password form
     */
    public function show()
    {
        return view('auth.change-password');
    }

    /**
     * Handle password change request
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => [
                'required',
                'string',
                'confirmed',
                new StrongPassword(8, true, true, true, true), // Enforce strong password
                function ($attribute, $value, $fail) {
                    // Don't allow password same as current
                    if ($value === $request->current_password) {
                        $fail('New password cannot be the same as current password.');
                    }
                }
            ],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user = auth()->user();

            // Verify current password
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Current password is incorrect.'
                ], 422);
            }

            // Use SecurityService to update password with validation and history
            $result = SecurityService::updateUserPassword($user, $request->new_password);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'errors' => $result['errors']
                ], 422);
            }

            // Log the password change
            \Illuminate\Support\Facades\Log::info("User password changed: " . $user->email);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password changed successfully!',
                ]);
            }

            return redirect()->back()->with('alert', [
                'type' => 'success',
                'message' => 'Password changed successfully!'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Password change error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to change password. Please try again.'
            ], 500);
        }
    }

    /**
     * Get password policy information
     */
    public function getPolicyInfo()
    {
        return response()->json([
            'success' => true,
            'policy' => [
                'min_length' => SecurityService::PASSWORD_MIN_LENGTH,
                'require_uppercase' => true,
                'require_lowercase' => true,
                'require_numbers' => true,
                'require_symbols' => true,
                'expiry_days' => SecurityService::PASSWORD_EXPIRY_DAYS,
                'history_count' => SecurityService::PASSWORD_HISTORY_COUNT,
                'requirements' => [
                    "Minimum " . SecurityService::PASSWORD_MIN_LENGTH . " characters",
                    "At least one uppercase letter (A-Z)",
                    "At least one lowercase letter (a-z)",
                    "At least one number (0-9)",
                    "At least one special character (!@#$%^&*()_+-=[]{};\':\"\\|,.<>/?)"
                ]
            ],
            'user' => [
                'password_expires_in' => auth()->user()->getDaysUntilPasswordExpiry(SecurityService::PASSWORD_EXPIRY_DAYS),
                'password_expired' => auth()->user()->isPasswordExpired(SecurityService::PASSWORD_EXPIRY_DAYS),
                'must_change_password' => auth()->user()->mustChangePassword(),
            ]
        ]);
    }
}
