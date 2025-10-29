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
        'old_balance',
        'new_balance',
        'type',
        'status',
        'order_id',
        'reference',
        'remarks',
        'action_by_admin_id',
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
    
    protected $with = ['receipts'];
    // --- [End Additions] ---

    public function admin(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'action_by_admin_id');
    }

    // --- [Receipt Upload] Added relationship to transaction receipts ---
    public function receipts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TransactionReceipt::class, 'transaction_id');
    }

    // Helper to get the first/primary receipt
    public function receipt(): ?\Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(TransactionReceipt::class, 'transaction_id')->latestOfMany('uploaded_at');
    }
    // --- [End Additions] ---

    // Simple filter scopes
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when(!empty($filters['type']), fn($q) => $q->where('type', $filters['type']))
            ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['from']), fn($q) => $q->whereDate('created_at', '>=', $filters['from']))
            ->when(!empty($filters['to']), fn($q) => $q->whereDate('created_at', '<=', $filters['to']))
            ->when(!empty($filters['reference']), fn($q) => $q->where('reference', 'like', '%'.$filters['reference'].'%'));
    }
}
