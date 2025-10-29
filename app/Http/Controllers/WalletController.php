<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // GET /wallet
    public function index(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;

        if (!$wallet) {
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);
        }

        $transactions = WalletTransaction::where('user_id', $user->id)
            ->with('receipts')
            ->latest()
            ->paginate(10);

        // Role-aware view rendering
        $role = strtolower((string) ($user->role ?? 'buyer'));
        if ($role === 'supplier') {
            return view('wallet.seller.index', compact('wallet', 'transactions'));
        }
        
        return view('wallet.buyer.index', compact('wallet', 'transactions'));
    }

    // GET /wallet/transactions
    public function transactions(Request $request)
    {
        $userId = $request->user()->id;
        $perPage = max(5, min(100, (int) $request->input('per_page', 50)));
        $filters = $request->only(['type','status','from','to','reference']);
        $transactions = WalletTransaction::where('user_id', $userId)
            ->with('receipts')
            ->filter($filters)
            ->latest()
            ->paginate($perPage);
        
        // Add payment_reference for top-ups
        $transactions->getCollection()->transform(function ($transaction) {
            if ($transaction->type === WalletTransaction::TYPE_TOPUP && $transaction->reference) {
                $topup = \App\Models\WalletTopup::where('reference', $transaction->reference)
                    ->select('id', 'reference', 'reference_number')
                    ->first();
                $transaction->payment_reference = $topup->reference_number ?? null;
            } else {
                $transaction->payment_reference = null;
            }
            
            return $transaction;
        });
        
        return response()->json(['transactions' => $transactions]);
    }

    // GET /wallet/transactions/{id}
    public function showTransaction(Request $request, $id)
    {
        $user = $request->user();
        
        $transaction = WalletTransaction::with([
            'wallet:id,user_id,balance,currency',
            'order:id,order_number,total_amount,status',
            'admin:id,email,user,role',
            'receipts' => function($query) {
                $query->latest('uploaded_at');
            }
        ])
        ->where('user_id', $user->id)
        ->findOrFail($id);

        // Get related top-up request if this is a top-up transaction
        $topup = null;
        $topupSignedUrl = null;
        if ($transaction->type === WalletTransaction::TYPE_TOPUP && $transaction->reference) {
            $topup = \App\Models\WalletTopup::where('reference', $transaction->reference)
                ->where('user_id', $user->id)
                ->first();
            
            // Generate signed URL for top-up receipt if exists
            if ($topup && $topup->receipt_path) {
                $receiptService = app(\App\Services\ReceiptStorageService::class);
                $topupSignedUrl = $receiptService->getSignedUrl($topup->receipt_path, 3600);
            }
        }

        // Generate signed URL for transaction receipt if exists
        $receiptSignedUrl = null;
        if ($transaction->receipts->isNotEmpty()) {
            $receipt = $transaction->receipts->first();
            $receiptService = app(\App\Services\ReceiptStorageService::class);
            $receiptSignedUrl = $receiptService->getSignedUrl($receipt->file_path, 3600);
        }

        // Role-aware view rendering
        $role = strtolower((string) ($user->role ?? 'buyer'));
        if ($role === 'supplier') {
            return view('wallet.seller.transaction-detail', compact('transaction', 'topup', 'topupSignedUrl', 'receiptSignedUrl'));
        }
        
        return view('wallet.buyer.transaction-detail', compact('transaction', 'topup', 'topupSignedUrl', 'receiptSignedUrl'));
    }

    // POST /wallet/top-up
    public function topUp(Request $request)
    {
        // --- [B2B Wallet Top-Up] DEPRECATED: Immediate top-up is replaced by admin-approved requests ---
        // TODO: Remove this endpoint once all clients use POST /wallet/topups and UI links to /wallet/topups/page
        // Previous implementation (directly incrementing wallet balance) has been removed to enforce admin approval.
        // If API clients still call this endpoint, redirect them to the new flow with an instructional message.

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Deprecated endpoint. Submit a top-up request instead via POST /wallet/topups and await admin approval.'
            ], 410);
        }

        return redirect()->route('wallet.topups.page')
            ->with('status', 'This top-up action is deprecated. Please submit a Top-Up Request for admin approval.');
    }

    // POST /wallet/pay/{order}
    public function payOrder(Request $request, Order $order)
    {
        $user = $request->user();

        // Only the buyer should be able to pay this order
        if ($order->buyer_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        if (!$user || !$user->id) {
            abort(401, 'Unauthenticated');
        }

        // Enhanced payment flow with detailed breakdown (Option A)
        $result = app(\App\Services\WalletService::class)->payInvoice($order);

        $wallet = Wallet::where('user_id', $user->id)->first();
        return response()->json([
            'message' => 'Payment successful',
            'reference' => $result['reference'] ?? null,
            'buyer_payment_tx' => $result['buyer_payment_tx'] ?? null,
            'buyer_fee_tx' => $result['buyer_fee_tx'] ?? null,
            'supplier_credit_tx' => $result['supplier_credit_tx'] ?? null,
            'supplier_fee_tx' => $result['supplier_fee_tx'] ?? null,
            'balance' => $wallet?->balance ?? 0,
        ]);
    }

    // POST /wallet/refund/{order}
    public function refundOrder(Request $request, Order $order)
    {
        $user = $request->user();

        // Only the buyer should receive refund for their order
        if ($order->buyer_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $refundAmount = (float) $order->total_amount;
        if ($refundAmount <= 0) {
            abort(422, 'Refund amount must be greater than zero.');
        }

        if (!$user || !$user->id) {
            abort(401, 'Unauthenticated');
        }

        // Centralize credit with transaction logging
        app(\App\Services\WalletService::class)->credit(
            $user,
            $refundAmount,
            meta: ['order_id' => $order->id],
            orderId: $order->id,
            type: WalletTransaction::TYPE_REFUND
        );

        $wallet = Wallet::where('user_id', $user->id)->first();
        return response()->json([
            'message' => 'Refund successful',
            'balance' => $wallet?->balance ?? 0,
        ]);
    }
}
