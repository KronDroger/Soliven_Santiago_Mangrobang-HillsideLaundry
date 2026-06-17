<?php

namespace App\Services;

use App\Models\User;
use App\Models\LoginAttempt;
use App\Models\PasswordHistory;
use Illuminate\Support\Facades\Hash;

class SecurityService
{
    // Configuration constants
    const MAX_LOGIN_ATTEMPTS = 5;
    const LOCKOUT_DURATION_MINUTES = 30;
    const PASSWORD_EXPIRY_DAYS = 90;
    const PASSWORD_HISTORY_COUNT = 5;
    const PASSWORD_MIN_LENGTH = 8;
    const FAILED_ATTEMPT_WINDOW_MINUTES = 15;

    /**
     * Record a login attempt
     */
    public static function recordLoginAttempt(
        ?User $user,
        string $email,
        bool $successful = false,
        ?string $reason = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): LoginAttempt {
        return LoginAttempt::create([
            'user_id' => $user?->id,
            'email' => $email,
            'ip_address' => $ipAddress ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->userAgent(),
            'successful' => $successful,
            'reason' => $reason
        ]);
    }

    /**
     * Handle failed login attempt
     * Returns true if account should be locked, false otherwise
     */
    public static function handleFailedLogin(User $user, string $reason = 'invalid_password'): bool
    {
        // Record failed attempt
        self::recordLoginAttempt($user, $user->email, false, $reason);

        // Increment failed attempts
        $user->incrementFailedAttempts(
            self::LOCKOUT_DURATION_MINUTES,
            self::MAX_LOGIN_ATTEMPTS
        );

        return $user->isLocked();
    }

    /**
     * Handle successful login
     */
    public static function handleSuccessfulLogin(User $user): void
    {
        // Record successful attempt
        self::recordLoginAttempt($user, $user->email, true, null);

        // Reset failed attempts
        $user->resetFailedAttempts();
    }

    /**
     * Get failed attempts count for email (brute force detection)
     */
    public static function getFailedAttemptsForEmail(string $email): int
    {
        return LoginAttempt::where('email', $email)
            ->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes(self::FAILED_ATTEMPT_WINDOW_MINUTES))
            ->count();
    }

    /**
     * Get failed attempts count for IP address
     */
    public static function getFailedAttemptsForIp(string $ipAddress): int
    {
        return LoginAttempt::where('ip_address', $ipAddress)
            ->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes(self::FAILED_ATTEMPT_WINDOW_MINUTES))
            ->count();
    }

    /**
     * Check if IP address is suspicious (multiple failed attempts)
     */
    public static function isSuspiciousIp(string $ipAddress, int $threshold = 20): bool
    {
        return self::getFailedAttemptsForIp($ipAddress) >= $threshold;
    }

    /**
     * Validate password strength
     * Returns array with 'valid' => bool and 'errors' => array
     */
    public static function validatePasswordStrength(string $password): array
    {
        $errors = [];

        if (strlen($password) < self::PASSWORD_MIN_LENGTH) {
            $errors[] = "Password must be at least " . self::PASSWORD_MIN_LENGTH . " characters long";
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter";
        }

        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter";
        }

        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number";
        }

        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            $errors[] = "Password must contain at least one special character (!@#$%^&*()_+-=[]{};\':\"\\|,.<>/?";
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Check if password exists in user's password history
     */
    public static function passwordExistsInHistory(User $user, string $plainPassword): bool
    {
        return PasswordHistory::passwordExistsInHistory(
            $user->id,
            $plainPassword,
            self::PASSWORD_HISTORY_COUNT
        );
    }

    /**
     * Update user password with security checks
     */
    public static function updateUserPassword(User $user, string $newPassword): array
    {
        // Validate password strength
        $validation = self::validatePasswordStrength($newPassword);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'errors' => $validation['errors']
            ];
        }

        // Check password history
        if (self::passwordExistsInHistory($user, $newPassword)) {
            return [
                'success' => false,
                'errors' => ["You cannot reuse one of your last " . self::PASSWORD_HISTORY_COUNT . " passwords"]
            ];
        }

        // Update password
        $user->updatePassword($newPassword);

        return [
            'success' => true,
            'message' => 'Password updated successfully'
        ];
    }

    /**
     * Check password expiry status
     */
    public static function getPasswordExpiryStatus(User $user): array
    {
        $daysUntilExpiry = $user->getDaysUntilPasswordExpiry(self::PASSWORD_EXPIRY_DAYS);
        $isExpired = $user->isPasswordExpired(self::PASSWORD_EXPIRY_DAYS);

        return [
            'expired' => $isExpired,
            'days_remaining' => $daysUntilExpiry,
            'must_change' => $user->mustChangePassword(),
            'message' => $isExpired 
                ? 'Your password has expired. Please update it immediately.'
                : ($daysUntilExpiry <= 7 
                    ? "Your password will expire in $daysUntilExpiry days"
                    : null
                )
        ];
    }

    /**
     * Get login history for a user
     */
    public static function getUserLoginHistory(User $user, int $limit = 10)
    {
        return $user->loginAttempts()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get suspicious activity for a user
     */
    public static function getSuspiciousActivity(User $user, int $hoursBack = 24)
    {
        return $user->loginAttempts()
            ->where('successful', false)
            ->where('created_at', '>=', now()->subHours($hoursBack))
            ->get();
    }

    /**
     * Cleanup old login attempts (keep last 90 days)
     */
    public static function cleanupOldLoginAttempts(int $daysToKeep = 90): int
    {
        return LoginAttempt::where('created_at', '<', now()->subDays($daysToKeep))->delete();
    }
}
