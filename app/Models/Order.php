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
        'total_amount',
        'status',
        'notes',
        'confirmed_at',
    ];

    // Status constants
    public const STATUS_PENDING   = 'pending';
    public const STATUS_APPROVED  = 'approved';
    // Legacy alias kept for backward compatibility
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED  = 'rejected';
    public const STATUS_SHIPPED   = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    // Helpers
    public function isPending(): bool { return $this->status === self::STATUS_PENDING; }
    public function isApproved(): bool { return in_array($this->status, [self::STATUS_APPROVED, self::STATUS_CONFIRMED], true); }
    public function isRejected(): bool { return $this->status === self::STATUS_REJECTED; }
    public function isShipped(): bool { return $this->status === self::STATUS_SHIPPED; }
    public function isCompleted(): bool { return $this->status === self::STATUS_COMPLETED; }
    public function isCancelled(): bool { return $this->status === self::STATUS_CANCELLED; }

    // Normalize legacy 'confirmed' to 'approved' on the fly when reading (optional)
    public function getStatusAttribute($value)
    {
        return $value === self::STATUS_CONFIRMED ? self::STATUS_APPROVED : $value;
    }

    /**
     * Auto-generate order number before create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = self::generateOrderNumber($order->seller_id);
            }
        });
    }

    /**
     * Generate order number
     * Format: ORD-S{sellerId}-YYYYMMDD-XXXXXX
     */
    public static function generateOrderNumber($sellerId)
    {
        $date = date('Ymd'); // e.g., 20250922
        $uniqueCode = strtoupper(substr(uniqid(), -6)); // 6-char unique code
        return "ORD-S{$sellerId}-{$date}-{$uniqueCode}";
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
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function messages()
    {
        return $this->hasMany(OrderMessage::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
