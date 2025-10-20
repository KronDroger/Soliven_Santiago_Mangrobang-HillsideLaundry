<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'brand', 'unit', 'quantity', 'buy_price', 'price', 
        'critical_quantity', 'available', 'archived'
    ];

    protected $attributes = [
        'buy_price' => 0,
        'archived' => false,
    ];

    // Scope for active products
    public function scopeActive($query)
    {
        return $query->where('archived', false);
    }

    // Scope for archived products
    public function scopeArchived($query)
    {
        return $query->where('archived', true);
    }

    // Archive the product
    public function archive()
    {
        $this->update(['archived' => true, 'available' => false]);
    }

    // Restore the product
    public function restore()
    {
        $this->update(['archived' => false]);
    }
}