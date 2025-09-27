<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletTopupController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is.admin']);
    }

    // GET /admin/wallet-topups/pending
    public function pending(Request $request)
    {
        $query = WalletTopup::query()->pending()->with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('from')) {
            $query->whereDate('requested_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('requested_at', '<=', $request->date('to'));
        }
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float) $request->input('min_amount'));
        }
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float) $request->input('max_amount'));
        }

        $topups = $query->latest('requested_at')->paginate(20);
        return response()->json(['data' => $topups]);
    }

    // POST /admin/wallet-topups/{id}/approve
    public function approve(Request $request, $id)
    {
        $adminId = Auth::id();
        // --- [B2B Wallet Top-Up] Ensure entire flow is atomic and row-locked ---
        $result = DB::transaction(function () use ($id, $adminId) {
            $topup = WalletTopup::where('id', $id)->lockForUpdate()->firstOrFail();

            // Idempotent: if already processed, return current state
            if ($topup->status !== WalletTopup::STATUS_PENDING) {
                return ['wallet' => null, 'transaction' => null, 'topup' => $topup, 'alreadyProcessed' => true];
            }
            // Reload and lock the wallet row
            $wallet = Wallet::where('user_id', $topup->user_id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = Wallet::create([
                    'user_id' => $topup->user_id,
                    'balance' => 0,
                    'currency' => $topup->currency ?? 'PHP',
                ]);
            }

            // Ensure not approved by duplicate processing (idempotency by reference)
            $existing = WalletTransaction::where('reference', $topup->reference)->first();
            if ($existing) {
                // Mark as approved if transaction already exists
                if ($topup->status === WalletTopup::STATUS_PENDING) {
                    $topup->status = WalletTopup::STATUS_APPROVED;
                    $topup->processed_by = $adminId;
                    $topup->processed_at = now();
                    $topup->wallet_id = $wallet->id;
                    $topup->save();
                }
                return ['wallet' => $wallet->fresh(), 'transaction' => $existing, 'topup' => $topup, 'alreadyProcessed' => false];
            }

            // Apply credit
            $wallet->balance = round(((float) $wallet->balance) + (float) $topup->amount, 2);
            $wallet->save();

            // Create transaction record
            $txn = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $topup->user_id,
                'amount' => $topup->amount,
                'type' => WalletTransaction::TYPE_TOPUP,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => null,
                'reference' => $topup->reference,
                'meta' => [
                    'topup_id' => $topup->id,
                    'approved_by' => $adminId,
                ],
            ]);

            // Update topup status
            $topup->status = WalletTopup::STATUS_APPROVED;
            $topup->processed_by = $adminId;
            $topup->processed_at = now();
            $topup->wallet_id = $wallet->id;
            $topup->save();

            Log::info('Wallet top-up approved', [
                'topup_id' => $topup->id,
                'reference' => $topup->reference,
                'wallet_id' => $wallet->id,
                'admin_id' => $adminId,
            ]);

            return ['wallet' => $wallet, 'transaction' => $txn, 'topup' => $topup, 'alreadyProcessed' => false];
        });

        if (!empty($result['alreadyProcessed'])) {
            return response()->json([
                'message' => 'Top-up already processed',
                'data' => $result['topup'],
            ], 200);
        }

        return response()->json([
            'message' => 'Top-up approved',
            'balance' => $result['wallet']->balance,
            'transaction_id' => $result['transaction']->id,
            'data' => $result['topup'],
        ]);
    }

    // POST /admin/wallet-topups/{id}/reject
    public function reject(Request $request, $id)
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $adminId = Auth::id();
        // --- [B2B Wallet Top-Up] Ensure entire flow is atomic and row-locked ---
        $result = DB::transaction(function () use ($id, $adminId, $request) {
            $topup = WalletTopup::where('id', $id)->lockForUpdate()->firstOrFail();

            // Idempotent: if already processed, return current state
            if ($topup->status !== WalletTopup::STATUS_PENDING) {
                return ['wallet' => null, 'transaction' => null, 'topup' => $topup, 'alreadyProcessed' => true];
            }
            $wallet = Wallet::where('user_id', $topup->user_id)->lockForUpdate()->first();

            // Create a failed transaction record (audit)
            $txn = WalletTransaction::create([
                'wallet_id' => $wallet?->id,
                'user_id' => $topup->user_id,
                'amount' => $topup->amount,
                'type' => WalletTransaction::TYPE_TOPUP,
                'status' => WalletTransaction::STATUS_FAILED,
                'order_id' => null,
                'reference' => $topup->reference,
                'meta' => [
                    'topup_id' => $topup->id,
                    'rejected_by' => $adminId,
                    'notes' => $request->input('notes'),
                ],
            ]);

            // Update topup status
            $topup->status = WalletTopup::STATUS_REJECTED;
            $topup->processed_by = $adminId;
            $topup->processed_at = now();
            $topup->notes = $request->input('notes');
            $topup->wallet_id = $wallet?->id;
            $topup->save();

            Log::info('Wallet top-up rejected', [
                'topup_id' => $topup->id,
                'reference' => $topup->reference,
                'wallet_id' => $wallet?->id,
                'admin_id' => $adminId,
            ]);

            return ['wallet' => $wallet, 'transaction' => $txn, 'topup' => $topup, 'alreadyProcessed' => false];
        });

        if (!empty($result['alreadyProcessed'])) {
            return response()->json([
                'message' => 'Top-up already processed',
                'data' => $result['topup'],
            ], 200);
        }

        return response()->json([
            'message' => 'Top-up rejected',
            'transaction_id' => $result['transaction']->id,
            'data' => $result['topup'],
        ]);
    }
}
