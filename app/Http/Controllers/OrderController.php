<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['buyer:id'])
            ->where('seller_id', auth()->id())
            ->latest()
            ->paginate(20);

        if ($request->wantsJson()) {
            return $orders;
        }

        return view('dashboard.user.seller.order', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->seller_id === auth()->id(), 403);

        return view('dashboard.user.seller.order-show', [
            'order' => $order->load(['buyer', 'items'])
        ]);
    }
}


