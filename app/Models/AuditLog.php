<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_id',
        'subject_user_id',
        'action',
        'description',
        'meta',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function subject()
    {
        return $this->belongsTo(User::class, 'subject_user_id');
    }

    public static function record(string $action, ?User $actor = null, ?User $subject = null, string $description = '', array $meta = []): self
    {
        return static::create([
            'actor_id' => $actor?->id,
            'subject_user_id' => $subject?->id,
            'action' => $action,
            'description' => $description ?: $action,
            'meta' => $meta ?: null,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}