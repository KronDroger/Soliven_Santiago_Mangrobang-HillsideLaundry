<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OTP extends Model
{
    use HasFactory;

    protected $table = 'otps';
    protected $fillable = ['email', 'otp', 'expires_at', 'is_used', 'purpose'];

    public function isValid()
    {
        return !$this->is_used && Carbon::now()->lt($this->expires_at);
    }

    public function markAsUsed()
    {
        $this->update(['is_used' => true]);
    }
}