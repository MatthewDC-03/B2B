<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Services\ReceiptStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    // GET /wallet/topups/{id}/receipt - Get signed URL for top-up receipt
    public function viewReceipt(Request $request, $id, ReceiptStorageService $receiptService)
    {
        $user = $request->user();
        
        // Find top-up and authorize
        $topup = WalletTopup::where('user_id', $user->id)->findOrFail($id);
        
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

    // POST /wallet/topups
    public function store(Request $request, ReceiptStorageService $receiptService)
    {
        $maxAmount = (int) config('wallet.topup.max_amount', 100000);
        $modes = (array) config('wallet.topup.modes', ['bank_transfer','online_payment','other']);

        $validated = $request->validate([
            'reference_number' => ['required', 'string', 'max:100', 'unique:wallet_topups,reference_number'],
            'amount' => ['required', 'numeric', 'min:1', 'max:'.$maxAmount],
            'mode' => ['required', Rule::in($modes)],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'], // 2MB (reduced from 5MB)
        ], [
            'reference_number.required' => 'The reference number field is required.',
            'reference_number.unique' => 'This reference number has already been used. Please check your previous submissions or use a different reference number.',
            'receipt.max' => 'Receipt file size must not exceed 2MB.',
        ]);

        $user = $request->user();

        // Generate a unique reference for idempotency
        $reference = strtoupper(uniqid('WTU-'));

        DB::beginTransaction();
        try {
            // Create top-up request first
            $topup = WalletTopup::create([
                'user_id' => $user->id,
                'wallet_id' => optional($user->wallet)->id,
                'reference_number' => $validated['reference_number'],
                'amount' => $validated['amount'],
                'currency' => 'PHP',
                'mode' => $validated['mode'],
                'status' => WalletTopup::STATUS_PENDING,
                'reference' => $reference,
                'receipt_path' => null, // Will be updated if file uploaded
                'requested_at' => now(),
            ]);

            // Upload receipt to Supabase if provided
            if ($request->hasFile('receipt')) {
                $receiptData = $receiptService->uploadReceipt(
                    $request->file('receipt'),
                    'topup',
                    $topup->id,
                    $user->id
                );

                // Update topup with Supabase path
                $topup->update(['receipt_path' => $receiptData['path']]);
            }

            DB::commit();

            Log::info('Wallet top-up requested', [
                'user_id' => $user->id,
                'topup_id' => $topup->id,
                'reference' => $reference,
                'reference_number' => $validated['reference_number'],
                'amount' => $validated['amount'],
                'has_receipt' => $topup->receipt_path !== null,
            ]);

            return response()->json([
                'message' => 'Top-up request created and pending admin approval.',
                'data' => $topup,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Top-up request failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to create top-up request: ' . $e->getMessage(),
            ], 500);
        }
    }
}
