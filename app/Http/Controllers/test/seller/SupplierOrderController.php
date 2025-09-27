<?php

namespace App\Http\Controllers\test\seller\SupplierOrderController;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Http\Controllers\Controller;

class SupplierOrderController extends Controller
{
    /**
     * Display all orders for the authenticated supplier.
     */
    public function index()
    {
        $orders = Order::where('seller_id', auth()->id())
            ->with('buyer') // optional: load buyer info
            ->latest()
            ->paginate(10);


        return view('supplier.orders.index', compact('orders', ));
    }

    /**
     * Display a single order in detail.
     */
    public function show(Order $order)
    {
        // Security: only supplier who owns this order can see
        if ($order->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        // Load related models
        $order->load('orderItems.product', 'buyer');

        return view('supplier.orders.show', compact('order'));
    }

    /**
     * Confirm the order.
     */
    public function confirm(Order $order)
    {
        if ($order->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        $order->update(['status' => 'confirmed']);
        return back()->with('success', 'Order confirmed.');
    }

    /**
     * Reject the order.
     */
    public function reject(Order $order)
    {
        if ($order->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        $order->update(['status' => 'rejected']);
        return back()->with('success', 'Order rejected.');
    }
}
