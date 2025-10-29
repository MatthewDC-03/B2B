<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'is.admin']);
    }

    // GET /dashboard/admin/transactions
    public function index(Request $request)
    {
        $filters = $request->only(['type','status','from','to','reference','user_id']);
        $perPage = max(5, min(100, (int) $request->input('per_page', 20)));

        $q = WalletTransaction::query()
            ->with(['user:id,companyname,company_id,email', 'admin:id,email'])
            ->when(!empty($filters['user_id']), fn($qq) => $qq->where('user_id', (int) $filters['user_id']))
            ->filter($filters)
            ->latest();

        $transactions = $q->paginate($perPage);
        
        // Load payment references for top-up transactions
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

        return response()->json([ 'data' => $transactions ]);
    }

    // GET /dashboard/admin/transactions/{id}
    public function show(Request $request, $id)
    {
        $transaction = WalletTransaction::with([
            'user:id,companyname,company_id,email,role',
            'wallet:id,user_id,balance,currency',
            'order:id,order_number,total_amount,status',
            'admin:id,email,user,role',
            'receipts' => function($query) {
                $query->latest('uploaded_at');
            }
        ])->findOrFail($id);

        // Get related top-up request if this is a top-up transaction
        $topup = null;
        $topupSignedUrl = null;
        if ($transaction->type === WalletTransaction::TYPE_TOPUP && $transaction->reference) {
            $topup = \App\Models\WalletTopup::where('reference', $transaction->reference)
                ->with('user:id,companyname,company_id,email')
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

        return view('admin.transactions.show', compact('transaction', 'topup', 'topupSignedUrl', 'receiptSignedUrl'));
    }
}
