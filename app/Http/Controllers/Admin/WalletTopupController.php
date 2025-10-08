<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Models\WalletTransaction;
use App\Services\ReceiptStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletTopupController extends Controller
{
    public function __construct()
    {
        // Use the admin guard to ensure the authenticated session matches admin dashboard
        $this->middleware(['auth:admin', 'is.admin']);
    }

    // GET /admin/wallet-topups/pending
    public function pending(Request $request)
    {
        $query = WalletTopup::query()
            ->pending()
            ->with(['user' => function ($q) {
                $q->select('id', 'companyname', 'company_id', 'email');
            }]);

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
        if ($request->filled('mode')) {
            $query->where('mode', $request->input('mode'));
        }

        // Quick search by reference or company fields
        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('reference', 'like', "%$q%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('companyname', 'like', "%$q%")
                          ->orWhere('company_id', 'like', "%$q%")
                          ->orWhere('email', 'like', "%$q%");
                    });
            });
        }

        $perPage = max(5, min(100, (int) $request->input('per_page', 20)));
        $topups = $query->latest('requested_at')->paginate($perPage);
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

            // Apply credit with audit of balances
            $oldBalance = (float) ($wallet->balance ?? 0);
            $wallet->balance = round($oldBalance + (float) $topup->amount, 2);
            $wallet->save();

            // Create transaction record
            $txn = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $topup->user_id,
                'amount' => $topup->amount,
                'old_balance' => $oldBalance,
                'new_balance' => $wallet->balance,
                'type' => WalletTransaction::TYPE_TOPUP,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => null,
                'reference' => $topup->reference,
                'action_by_admin_id' => $adminId,
                'meta' => [
                    'topup_id' => $topup->id,
                    'approved_by' => $adminId,
                    'mode' => $topup->mode ?? null,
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
                'old_balance' => $wallet?->balance,
                'new_balance' => $wallet?->balance,
                'type' => WalletTransaction::TYPE_TOPUP,
                'status' => WalletTransaction::STATUS_FAILED,
                'order_id' => null,
                'reference' => $topup->reference,
                'remarks' => $request->input('notes'),
                'action_by_admin_id' => $adminId,
                'meta' => [
                    'topup_id' => $topup->id,
                    'rejected_by' => $adminId,
                    'notes' => $request->input('notes'),
                    'mode' => $topup->mode ?? null,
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

    // GET /admin/wallet-topups/{id}/receipt - Get signed URL for top-up receipt (admin access)
    public function viewReceipt(Request $request, $id, ReceiptStorageService $receiptService)
    {
        // Find top-up (admin can view any)
        $topup = WalletTopup::findOrFail($id);
        
        if (!$topup->receipt_path) {
            return response()->json([
                'message' => 'No receipt found for this top-up.',
            ], 404);
        }

        // Generate signed URL
        $signedUrl = $receiptService->getSignedUrl($topup->receipt_path, 3600);
        
        if (!$signedUrl) {
            return response()->json([
                'message' => 'Failed to generate signed URL.',
            ], 500);
        }

        // Redirect to signed URL
        return redirect($signedUrl);
    }
}
