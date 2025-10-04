<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;

class AdminWalletReportController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }

        // Sum only system transaction fees recorded as Platform Fee debits
        $query = WalletTransaction::query()
            ->where('status', WalletTransaction::STATUS_SUCCESS)
            ->where('type', WalletTransaction::TYPE_PAYMENT)
            ->where('meta->source', 'Platform Fee');

        $totalFees = (float) $query->sum('amount');

        $transactions = $query->clone()
            ->orderByDesc('id')
            ->paginate(20);

        return view('dashboard.admin.admin_wallet.index', [
            'totalFees' => number_format($totalFees, 2),
            'transactions' => $transactions,
        ]);
    }
}
