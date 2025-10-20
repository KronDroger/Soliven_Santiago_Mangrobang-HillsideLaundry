<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'service_type', 'load_capacity_kg', 'per_load', 'services', 
        'price_per_load', 'available', 'archived'
    ];

    protected $attributes = [
        'archived' => false,
    ];

    // Scope for active services
    public function scopeActive($query)
    {
        return $query->where('archived', false);
    }

    // Scope for archived services
    public function scopeArchived($query)
    {
        return $query->where('archived', true);
    }

    // Archive the service
    public function archive()
    {
        $this->update(['archived' => true, 'available' => false]);
    }

    // Restore the service
    public function restore()
    {
        $this->update(['archived' => false]);
    }
}