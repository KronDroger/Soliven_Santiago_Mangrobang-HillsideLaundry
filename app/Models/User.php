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
        'otp',
        'otp_expires_at',
        'is_verified',
        'email_verified_at',
        'login_attempt_id',
        'trusted_device_token',
        'device_token_expires_at'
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
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'device_token_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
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
}