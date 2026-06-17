<?php

namespace App\Models;

use App\Casts\LegacyEncrypted;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'first_name', 'middle_name', 'last_name', 
        'contact', 'customer_type', 'available'
    ];

    protected function casts(): array
    {
        return [
            'first_name' => LegacyEncrypted::class,
            'middle_name' => LegacyEncrypted::class,
            'last_name' => LegacyEncrypted::class,
            'contact' => LegacyEncrypted::class,
            'available' => 'boolean',
        ];
    }

    public function orders()
    {
        return $this->hasMany(PosOrder::class);
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . 
               ($this->middle_name ? $this->middle_name . ' ' : '') . 
               $this->last_name);
    }
}   