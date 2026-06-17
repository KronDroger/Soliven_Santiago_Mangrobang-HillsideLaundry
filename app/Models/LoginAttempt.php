<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email',
        'ip_address',
        'user_agent',
        'successful',
        'reason',
        'logout_at'
    ];

    protected $casts = [
        'successful' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    /**
     * Get the user associated with this login attempt
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get recent failed attempts for an email
     */
    public static function getRecentFailedAttempts(string $email, int $minutes = 15): int
    {
        return self::where('email', $email)
            ->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    /**
     * Get recent failed attempts for a user
     */
    public static function getRecentFailedAttemptsForUser(int $userId, int $minutes = 15): int
    {
        return self::where('user_id', $userId)
            ->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    /**
     * Get failed attempts from an IP address
     */
    public static function getRecentFailedAttemptsFromIp(string $ipAddress, int $minutes = 15): int
    {
        return self::where('ip_address', $ipAddress)
            ->where('successful', false)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }
}
