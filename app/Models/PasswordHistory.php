<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class PasswordHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'password_hash',
        'changed_at'
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    /**
     * Get the user associated with this password history
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if password matches any recent history
     * $historyCount: number of previous passwords to check (default: 5)
     */
    public static function passwordExistsInHistory(int $userId, string $plainPassword, int $historyCount = 5): bool
    {
        $recentPasswords = self::where('user_id', $userId)
            ->latest('changed_at')
            ->limit($historyCount)
            ->get();

        foreach ($recentPasswords as $history) {
            if (Hash::check($plainPassword, $history->password_hash)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Record a password change
     */
    public static function recordPasswordChange(int $userId, string $hashedPassword): void
    {
        self::create([
            'user_id' => $userId,
            'password_hash' => $hashedPassword,
            'changed_at' => now()
        ]);
    }

    /**
     * Clean up old password history (keep only last N records)
     */
    public static function cleanupOldHistory(int $userId, int $keepCount = 10): void
    {
        $count = self::where('user_id', $userId)->count();
        
        if ($count > $keepCount) {
            $toDelete = $count - $keepCount;
            self::where('user_id', $userId)
                ->oldest('changed_at')
                ->limit($toDelete)
                ->delete();
        }
    }
}
