<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $query = Order::with([
            'buyer:id,companyname,email',
            'seller:id,companyname,email',
            'items',
            'invoice'
        ])->orderByDesc('created_at');

        // Filter by status
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        // Filter by buyer
        if ($buyerId = $request->query('buyer_id')) {
            $query->where('buyer_id', $buyerId);
        }

        // Filter by seller
        if ($sellerId = $request->query('seller_id')) {
            $query->where('seller_id', $sellerId);
        }

        // Date range filter
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Search by order number or company name
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($qb) use ($search) {
                        $qb->where('companyname', 'ilike', "%{$search}%");
                    })
                    ->orWhereHas('seller', function ($qs) use ($search) {
                        $qs->where('companyname', 'ilike', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate($perPage)->appends($request->query());

        // Get statistics
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'approved' => Order::where('status', Order::STATUS_APPROVED)->count(),
            'shipped' => Order::where('status', Order::STATUS_SHIPPED)->count(),
            'completed' => Order::where('status', Order::STATUS_COMPLETED)->count(),
            'cancelled' => Order::where('status', Order::STATUS_CANCELLED)->count(),
            'total_value' => Order::whereIn('status', [Order::STATUS_APPROVED, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED])->sum('total_amount'),
        ];

        return view('dashboard.admin.orders.index', compact('orders', 'stats', 'perPage'));
    }

    /**
     * Show order details
     */
    public function show($id)
    {
        $order = Order::with([
            'buyer',
            'seller',
            'items.product',
            'items.variant',
            'invoice.items',
            'messages',
        ])->findOrFail($id);

        return view('dashboard.admin.orders.show', compact('order'));
    }
}
