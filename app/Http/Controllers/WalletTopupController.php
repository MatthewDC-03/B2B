<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTopup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WalletTopupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // GET /wallet/topups
    public function index(Request $request)
    {
        $user = $request->user();
        $topups = WalletTopup::where('user_id', $user->id)
            ->latest('requested_at')
            ->paginate(20);

        return response()->json([
            'data' => $topups,
        ]);
    }

    // GET /wallet/topups/{id}
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $topup = WalletTopup::where('user_id', $user->id)->findOrFail($id);
        return response()->json(['data' => $topup]);
    }

    // POST /wallet/topups
    public function store(Request $request)
    {
        $maxAmount = (int) config('wallet.topup.max_amount', 100000);
        $modes = (array) config('wallet.topup.modes', ['bank_transfer','online_payment','other']);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:'.$maxAmount],
            'mode' => ['required', Rule::in($modes)],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], // 5MB
        ]);

        $user = $request->user();

        // Generate a unique reference for idempotency
        $reference = strtoupper(uniqid('WTU-'));

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }

        // Do not modify wallet balance here. Only create a pending top-up request.
        $topup = WalletTopup::create([
            'user_id' => $user->id,
            'wallet_id' => optional($user->wallet)->id,
            'amount' => $validated['amount'],
            'currency' => 'PHP',
            'mode' => $validated['mode'],
            'status' => WalletTopup::STATUS_PENDING,
            'reference' => $reference,
            'receipt_path' => $receiptPath,
            'requested_at' => now(),
        ]);

        Log::info('Wallet top-up requested', [
            'user_id' => $user->id,
            'topup_id' => $topup->id,
            'reference' => $reference,
            'amount' => $validated['amount']
        ]);

        return response()->json([
            'message' => 'Top-up request created and pending admin approval.',
            'data' => $topup,
        ], 201);
    }
}
