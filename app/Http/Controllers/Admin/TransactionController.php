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

        return response()->json([ 'data' => $q->paginate($perPage) ]);
    }
}
