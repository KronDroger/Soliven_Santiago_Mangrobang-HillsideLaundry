<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosOrder extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_number',
        'customer_id',
        'service_id',
        'service_mode',
        'number_of_loads',
        'unit_price',
        'subtotal',
        'tax',
        'total',
        'status',
        'payment_status',
        'paid_at',
        'claimed_at',
    ];

    protected $casts = [
        'paid_at'   => 'datetime',
        'claimed_at'=> 'datetime',
    ];

    public function customer() 
    { 
        return $this->belongsTo(Customer::class); 
    }
    
    public function service() 
    { 
        return $this->belongsTo(Service::class); 
    }
    
    public function items() 
    { 
        return $this->hasMany(PosOrderItem::class); 
    }
    
    public function addons() 
    { 
        return $this->hasMany(PosOrderAddon::class); 
    }
    
    public function orderDetails() 
    { 
        return $this->hasMany(OrderDetail::class); 
    }

    /**
     * Update order status directly
     */
    public function updateStatus($status)
    {
        $allowedStatuses = ['pending', 'in_progress', 'completed', 'claimed', 'cancelled'];
        
        if (!in_array($status, $allowedStatuses)) {
            throw new \Exception('Invalid status: ' . $status);
        }

        $updates = ['status' => $status];

        // Automatically update payment_status when claimed
        if ($status === 'claimed') {
            $updates['payment_status'] = 'claimed';
            $updates['claimed_at'] = now();
        }

        // If status is completed and not already claimed, mark as paid
        if ($status === 'completed' && $this->payment_status !== 'claimed') {
            $updates['payment_status'] = 'paid';
        }

        $this->update($updates);

        return $this;
    }

    /**
     * Check if order can be claimed
     */
    public function canBeClaimed()
    {
        return in_array($this->status, ['pending', 'in_progress', 'completed']);
    }
}
