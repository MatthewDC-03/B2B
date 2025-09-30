<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class SupplierOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class); // seller access handled in policy viewAny? We'll filter by auth seller

        $query = Order::with([
                'buyer:id,companyname,email,logo_path',
                'items.product',
                'items.product.images',
                'items.productVariant'
            ])
            ->where('seller_id', auth()->id());

        // Filters
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // Search by order number or buyer company/email
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('buyer', function($b) use ($search){
                      $b->where('companyname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        match($sort){
            'oldest' => $query->oldest(),
            'amount_asc' => $query->orderBy('total_amount', 'asc'),
            'amount_desc' => $query->orderBy('total_amount', 'desc'),
            default => $query->latest(),
        };

        $orders = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return $orders;
        }

        return view('dashboard.user.seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load([
            'buyer:id,companyname,email,logo_path',
            'items.product',
            'items.product.images',
            'items.productVariant',
            'invoice.items'
        ]);

        return view('dashboard.user.seller.orders.show', compact('order'));
    }
}
