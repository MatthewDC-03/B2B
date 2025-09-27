<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        // --- [B2B Wallet Top-Up] Added fields below (non-destructive) ---
        'wallet_id',
        'amount',
        'type',
        'status',
        'order_id',
        'reference',
        'meta',
        // --- [End Additions] ---
    ];

    public const TYPE_TOPUP = 'topup';
    public const TYPE_PAYMENT = 'payment';
    public const TYPE_REFUND = 'refund';

    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    // --- [B2B Wallet Top-Up] Added pending status for idempotent flows ---
    public const STATUS_PENDING = 'pending';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // --- [B2B Wallet Top-Up] Added relationships and casts ---
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    protected $casts = [
        'meta' => 'array',
    ];
    // --- [End Additions] ---
}
