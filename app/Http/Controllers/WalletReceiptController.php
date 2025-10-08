<?php

namespace App\Http\Controllers;

use App\Models\TransactionReceipt;
use App\Models\WalletTransaction;
use App\Services\ReceiptStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Controller for managing wallet transaction receipts.
 * Handles upload, view, delete operations with proper authorization.
 */
class WalletReceiptController extends Controller
{
    protected ReceiptStorageService $receiptService;

    public function __construct(ReceiptStorageService $receiptService)
    {
        $this->middleware('auth');
        $this->receiptService = $receiptService;
    }

    /**
     * Upload a receipt for a wallet transaction.
     * POST /wallet/transactions/{transaction}/receipt
     */
    public function upload(Request $request, $transactionId)
    {
        $user = $request->user();
        
        // Find transaction and authorize
        $transaction = WalletTransaction::findOrFail($transactionId);
        
        // Authorization: Only owner or admin can upload
        if ($transaction->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Unauthorized to upload receipt for this transaction.');
        }

        // Validate request
        $validated = $request->validate([
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'], // 2MB
        ], [
            'receipt.required' => 'Receipt file is required.',
            'receipt.max' => 'Receipt file size must not exceed 2MB.',
            'receipt.mimes' => 'Receipt must be JPG, PNG, or PDF.',
        ]);

        DB::beginTransaction();
        try {
            // Check if receipt already exists (limit 1 per transaction for now)
            $existingReceipt = $transaction->receipts()->first();
            if ($existingReceipt) {
                // Replace existing receipt
                $receiptData = $this->receiptService->replaceReceipt(
                    $existingReceipt->file_path,
                    $request->file('receipt'),
                    'transaction',
                    $transaction->id,
                    $user->id
                );

                // Update existing record
                $existingReceipt->update([
                    'file_path' => $receiptData['path'],
                    'file_name' => $receiptData['name'],
                    'mime_type' => $receiptData['mime'],
                    'size' => $receiptData['size'],
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);

                $receipt = $existingReceipt;
                $action = 'replaced';
            } else {
                // Upload new receipt
                $receiptData = $this->receiptService->uploadReceipt(
                    $request->file('receipt'),
                    'transaction',
                    $transaction->id,
                    $user->id
                );

                // Create receipt record
                $receipt = TransactionReceipt::create([
                    'transaction_id' => $transaction->id,
                    'file_path' => $receiptData['path'],
                    'file_name' => $receiptData['name'],
                    'mime_type' => $receiptData['mime'],
                    'size' => $receiptData['size'],
                    'uploaded_by' => $user->id,
                    'uploaded_at' => now(),
                ]);

                $action = 'uploaded';
            }

            DB::commit();

            Log::info("Transaction receipt {$action}", [
                'transaction_id' => $transaction->id,
                'receipt_id' => $receipt->id,
                'user_id' => $user->id,
                'file_size' => $receiptData['size'],
            ]);

            return response()->json([
                'message' => "Receipt {$action} successfully.",
                'data' => $receipt,
            ], $action === 'uploaded' ? 201 : 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Receipt upload failed', [
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to upload receipt: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get signed URL for viewing a receipt.
     * GET /wallet/transactions/{transaction}/receipt
     */
    public function view(Request $request, $transactionId)
    {
        $user = $request->user();
        
        // Find transaction and authorize
        $transaction = WalletTransaction::findOrFail($transactionId);
        
        // Authorization: Only owner or admin can view
        if ($transaction->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Unauthorized to view receipt for this transaction.');
        }

        // Get receipt
        $receipt = $transaction->receipts()->first();
        if (!$receipt) {
            return response()->json([
                'message' => 'No receipt found for this transaction.',
            ], 404);
        }

        // Generate signed URL
        $signedUrl = $this->receiptService->getSignedUrl($receipt->file_path, 3600);
        
        if (!$signedUrl) {
            return response()->json([
                'message' => 'Failed to generate signed URL.',
            ], 500);
        }

        return response()->json([
            'data' => [
                'receipt' => $receipt,
                'signed_url' => $signedUrl,
                'expires_in' => 3600,
            ],
        ]);
    }

    /**
     * Delete a receipt.
     * DELETE /wallet/transactions/{transaction}/receipt
     */
    public function delete(Request $request, $transactionId)
    {
        $user = $request->user();
        
        // Find transaction and authorize
        $transaction = WalletTransaction::findOrFail($transactionId);
        
        // Authorization: Only owner or admin can delete
        if ($transaction->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Unauthorized to delete receipt for this transaction.');
        }

        // Get receipt
        $receipt = $transaction->receipts()->first();
        if (!$receipt) {
            return response()->json([
                'message' => 'No receipt found for this transaction.',
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Delete from Supabase
            $deleted = $this->receiptService->deleteReceipt($receipt->file_path);
            
            // Delete database record
            $receipt->delete();
            
            DB::commit();

            Log::info('Transaction receipt deleted', [
                'transaction_id' => $transaction->id,
                'receipt_id' => $receipt->id,
                'user_id' => $user->id,
                'deleted_from_storage' => $deleted,
            ]);

            return response()->json([
                'message' => 'Receipt deleted successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Receipt deletion failed', [
                'transaction_id' => $transaction->id,
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to delete receipt: ' . $e->getMessage(),
            ], 500);
        }
    }
}
