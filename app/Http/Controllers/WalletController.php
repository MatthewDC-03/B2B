<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);
        $transactions = WalletTransaction::where('user_id', $user->id)
            ->latest()->paginate(20);

        return view('wallet.index', compact('wallet', 'transactions'));
    }

    // GET /wallet/transactions
    public function transactions(Request $request)
    {
        $userId = $request->user()->id;
        $transactions = WalletTransaction::where('user_id', $userId)
            ->latest()->paginate(50);
        return response()->json([
            'transactions' => $transactions,
        ]);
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

        DB::transaction(function () use ($user, $order) {
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);
            }

            $total = (float) $order->total_amount;
            if ($total <= 0) {
                abort(422, 'Order amount must be greater than zero.');
            }

            if ($wallet->balance < $total) {
                abort(422, 'Insufficient Balance');
            }

            // Deduct
            $wallet->balance = round($wallet->balance - $total, 2);
            if ($wallet->balance < 0) {
                abort(422, 'Insufficient Balance');
            }
            $wallet->save();

            // Log transaction
            WalletTransaction::create([
                'user_id' => $user->id,
                'amount' => $total,
                'type' => WalletTransaction::TYPE_PAYMENT,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $order->id,
            ]);
        });

        $wallet = Wallet::where('user_id', $user->id)->first();
        return response()->json([
            'message' => 'Payment successful',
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

        DB::transaction(function () use ($user, $order, $refundAmount) {
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);
            }

            // Credit back
            $wallet->balance = round($wallet->balance + $refundAmount, 2);
            $wallet->save();

            WalletTransaction::create([
                'user_id' => $user->id,
                'amount' => $refundAmount,
                'type' => WalletTransaction::TYPE_REFUND,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $order->id,
            ]);
        });

        $wallet = Wallet::where('user_id', $user->id)->first();
        return response()->json([
            'message' => 'Refund successful',
            'balance' => $wallet?->balance ?? 0,
        ]);
    }
}
