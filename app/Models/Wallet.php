<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        // Allow setting currency when creating/updating wallet
        'currency',
    ];

    public $timestamps = true;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Wallet has many transactions via user_id
    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'user_id', 'user_id');
    }

    // --- [B2B Wallet Top-Up] Added non-destructive relationships below ---
    // Prefer linking transactions by wallet_id when available
    public function transactionsByWallet(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }

    // Wallet has many top-up requests
    public function topups(): HasMany
    {
        return $this->hasMany(WalletTopup::class);
    }
    // --- [End Additions] ---
}
