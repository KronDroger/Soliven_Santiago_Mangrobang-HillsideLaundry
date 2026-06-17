<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'approval_status',
        'is_active',
        'approved_by',
        'approved_at',
        'deactivated_by',
        'deactivated_at',
        'deactivation_reason',
        'otp',
        'otp_expires_at',
        'is_verified',
        'email_verified_at',
        'login_attempt_id',
        'trusted_device_token',
        'device_token_expires_at',
        'account_locked',
        'failed_login_attempts',
        'locked_until',
        'password_last_changed',
        'password_must_change_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'login_attempt_id',
        'trusted_device_token'
    ];

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'device_token_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'account_locked' => 'boolean',
            'is_active' => 'boolean',
            'approved_at' => 'datetime',
            'deactivated_at' => 'datetime',
            'deactivation_reason' => 'encrypted',
            'otp' => 'encrypted',
            'login_attempt_id' => 'encrypted',
            'trusted_device_token' => 'encrypted',
            'password_last_changed' => 'datetime',
            'password_must_change_at' => 'datetime',
            'locked_until' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function isAccountBlocked(): bool
    {
        // Admin and superadmin can always login; only staff are subject to approval/deactivation gates
        if ($this->isAdmin() || $this->isSuperAdmin()) {
            return false;
        }

        return !$this->isApproved() || !$this->is_active;
    }

    public function canManageUser(User $target): bool
    {
        if ($this->id === $target->id) {
            return false;
        }

        if ($target->isSuperAdmin()) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return in_array($target->role, ['admin', 'staff'], true);
        }

        if ($this->isAdmin()) {
            return $target->isStaff();
        }

        return false;
    }

    public function approveAccount(?int $approvedBy = null): void
    {
        $this->update([
            'approval_status' => 'approved',
            'is_active' => true,
            'approved_by' => $approvedBy,
            'approved_at' => Carbon::now(),
            'deactivated_by' => null,
            'deactivated_at' => null,
            'deactivation_reason' => null,
        ]);
    }

    public function activateAccount(?int $activatedBy = null): void
    {
        $this->update([
            'approval_status' => 'approved',
            'is_active' => true,
            'approved_by' => $this->approved_by ?? $activatedBy,
            'approved_at' => $this->approved_at ?? Carbon::now(),
            'deactivated_by' => null,
            'deactivated_at' => null,
            'deactivation_reason' => null,
        ]);
    }

    public function deactivateAccount(?int $deactivatedBy = null, ?string $reason = null): void
    {
        $this->update([
            'is_active' => false,
            'deactivated_by' => $deactivatedBy,
            'deactivated_at' => Carbon::now(),
            'deactivation_reason' => $reason,
        ]);
    }

    /**
     * Check if user email is verified
     */
    public function isVerified()
    {
        return $this->is_verified && !is_null($this->email_verified_at);
    }

    /**
     * Check if OTP is valid and not expired
     */
    public function hasValidOtp()
    {
        return !is_null($this->otp) && 
               !is_null($this->otp_expires_at) && 
               Carbon::now()->lt($this->otp_expires_at);
    }

    /**
     * Generate and save OTP
     */
    public function generateOtp($length = 6)
    {
        $otp = rand(pow(10, $length-1), pow(10, $length)-1);
        
        $this->update([
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10)
        ]);

        return $otp;
    }

    /**
     * Verify OTP
     */
    public function verifyOtp($otp)
    {
        if (!$this->hasValidOtp()) {
            return false;
        }

        $isValid = $this->otp == $otp;

        if ($isValid) {
            $this->clearOtp();
        }

        return $isValid;
    }

    /**
     * Clear OTP fields
     */
    public function clearOtp()
    {
        $this->update([
            'otp' => null,
            'otp_expires_at' => null
        ]);
    }

    /**
     * Mark email as verified
     */
    public function markEmailAsVerified()
    {
        $this->update([
            'is_verified' => true,
            'email_verified_at' => Carbon::now()
        ]);
    }

    /**
     * Generate login attempt ID
     */
    public function generateLoginAttempt()
    {
        $loginAttemptId = uniqid('login_', true);
        
        $this->update([
            'login_attempt_id' => $loginAttemptId
        ]);

        return $loginAttemptId;
    }

    /**
     * Verify login attempt ID
     */
    public function verifyLoginAttempt($loginAttemptId)
    {
        return $this->login_attempt_id === $loginAttemptId;
    }

    /**
     * Clear login attempt
     */
    public function clearLoginAttempt()
    {
        $this->update([
            'login_attempt_id' => null
        ]);
    }

    /**
     * Set trusted device
     */
    public function setTrustedDevice($deviceToken)
    {
        $this->update([
            'trusted_device_token' => $deviceToken,
            'device_token_expires_at' => Carbon::now()->addDays(30)
        ]);
    }

    /**
     * Clear trusted device
     */
    public function clearTrustedDevice()
    {
        $this->update([
            'trusted_device_token' => null,
            'device_token_expires_at' => null
        ]);
    }

    /**
     * ==================== SECURITY POLICIES ====================
     */

    /**
     * Get login attempts relationship
     */
    public function loginAttempts()
    {
        return $this->hasMany(LoginAttempt::class);
    }

    /**
     * Get password history relationship
     */
    public function passwordHistories()
    {
        return $this->hasMany(PasswordHistory::class);
    }

    /**
     * Check if account is locked
     */
    public function isLocked(): bool
    {
        if (!$this->account_locked) {
            return false;
        }

        // Check if lock period has expired
        if ($this->locked_until && Carbon::now()->isAfter($this->locked_until)) {
            $this->unlock();
            return false;
        }

        return true;
    }

    /**
     * Increment failed login attempts
     * Locks account after MAX_LOGIN_ATTEMPTS (default: 5)
     */
    public function incrementFailedAttempts(int $lockDurationMinutes = 30, int $maxAttempts = 5): void
    {
        $attempts = $this->failed_login_attempts + 1;

        if ($attempts >= $maxAttempts) {
            $this->update([
                'failed_login_attempts' => $attempts,
                'account_locked' => true,
                'locked_until' => Carbon::now()->addMinutes($lockDurationMinutes)
            ]);
        } else {
            $this->update([
                'failed_login_attempts' => $attempts
            ]);
        }
    }

    /**
     * Reset failed login attempts
     */
    public function resetFailedAttempts(): void
    {
        $this->update([
            'failed_login_attempts' => 0
        ]);
    }

    /**
     * Lock the account manually
     */
    public function lock(int $durationMinutes = 30): void
    {
        $this->update([
            'account_locked' => true,
            'locked_until' => Carbon::now()->addMinutes($durationMinutes),
            'failed_login_attempts' => 5
        ]);
    }

    /**
     * Unlock the account
     */
    public function unlock(): void
    {
        $this->update([
            'account_locked' => false,
            'locked_until' => null,
            'failed_login_attempts' => 0
        ]);
    }

    /**
     * Check if password change is required
     */
    public function mustChangePassword(): bool
    {
        return $this->password_must_change_at && 
               Carbon::now()->isAfter($this->password_must_change_at);
    }

    /**
     * Update password and enforce security policies
     */
    public function updatePassword(string $newPassword, bool $recordHistory = true): void
    {
        // Record old password in history
        if ($recordHistory) {
            PasswordHistory::recordPasswordChange($this->id, $this->password);
            PasswordHistory::cleanupOldHistory($this->id, 10);
        }

        // Update password and reset the change requirement
        $this->update([
            'password' => $newPassword,
            'password_last_changed' => Carbon::now(),
            'password_must_change_at' => null,
            'failed_login_attempts' => 0
        ]);
    }

    /**
     * Force password change requirement
     * $daysUntilRequired: days until password must be changed (default: 90)
     */
    public function requirePasswordChange(int $daysUntilRequired = 90): void
    {
        $this->update([
            'password_must_change_at' => Carbon::now()->addDays($daysUntilRequired)
        ]);
    }

    /**
     * Check if password has expired based on policy
     * $maxDaysBeforeExpiry: number of days before password expires (default: 90)
     */
    public function isPasswordExpired(int $maxDaysBeforeExpiry = 90): bool
    {
        if (!$this->password_last_changed) {
            return false;
        }

        return Carbon::now()->diffInDays($this->password_last_changed) > $maxDaysBeforeExpiry;
    }

    /**
     * Get days until password expires
     */
    public function getDaysUntilPasswordExpiry(int $maxDaysBeforeExpiry = 90): int
    {
        if (!$this->password_last_changed) {
            return $maxDaysBeforeExpiry;
        }

        $daysRemaining = $maxDaysBeforeExpiry - Carbon::now()->diffInDays($this->password_last_changed);
        return max(0, $daysRemaining);
    }
}