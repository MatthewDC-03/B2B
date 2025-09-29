<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    /**
     * Credit a user's wallet and record a transaction.
     */
    public function credit(User $user, float $amount, array $meta = [], ?int $orderId = null, string $type = WalletTransaction::TYPE_REFUND, ?int $adminId = null, ?string $reference = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $meta, $orderId, $type, $adminId, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0, 'currency' => 'PHP']);
            }

            $old = (float) ($wallet->balance ?? 0);
            $wallet->balance = round($old + $amount, 2);
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'old_balance' => $old,
                'new_balance' => $wallet->balance,
                'type' => $type,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $orderId,
                'reference' => $reference ?: Str::upper(uniqid('WTX-')),
                'action_by_admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }

    /**
     * Debit a user's wallet and record a transaction.
     * Throws an exception on insufficient funds.
     */
    public function debit(User $user, float $amount, array $meta = [], ?int $orderId = null, string $type = WalletTransaction::TYPE_PAYMENT, ?int $adminId = null, ?string $reference = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $meta, $orderId, $type, $adminId, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0, 'currency' => 'PHP']);
            }

            $old = (float) ($wallet->balance ?? 0);
            if ($old < $amount) {
                abort(422, 'Insufficient Balance');
            }
            $wallet->balance = round($old - $amount, 2);
            if ($wallet->balance < 0) {
                abort(422, 'Insufficient Balance');
            }
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'old_balance' => $old,
                'new_balance' => $wallet->balance,
                'type' => $type,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $orderId,
                'reference' => $reference ?: Str::upper(uniqid('WTX-')),
                'action_by_admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }
}
