<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

   protected $fillable = [
        'order_number',
        'buyer_id',
        'seller_id',
        'buyer_id',
        'seller_id',
        'total_amount',
        'status',
        'notes',
        'confirmed_at',
    ];

      public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Auto-generate order number before create
 protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = self::generateOrderNumber($order->buyer_id);
            }
        });
    }

    private static function generateOrderNumber($buyerId)
    {
        $buyer = \App\Models\User::find($buyerId);

        if (!$buyer || !$buyer->company_id) {
            throw new \Exception("Buyer must have a valid company_id");
        }

        $companyId = $buyer->company_id;
        $year = date('Y');

        // Get the latest order from this company for this year
        $latestOrder = self::where('buyer_id', $buyerId)
            ->whereYear('created_at', $year)
            ->latest('id')
            ->first();

        $lastNumber = 0;
        if ($latestOrder) {
            $lastNumber = intval(substr($latestOrder->order_number, -4));
        }

        $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        // Format: C{companyId}-YYYY-XXXX
        return 'C' . $companyId . '-' . $year . '-' . $nextNumber;
    }
    // Relationships
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function messages()
    {
        return $this->hasMany(OrderMessage::class);
    }
}
