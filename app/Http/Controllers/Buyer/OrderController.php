<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
class OrderController extends Controller
{
    //

    public function store(Request $request)
{
    $request->validate([
        'seller_id' => 'required|exists:users,id',
        'total_amount' => 'required|numeric',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price' => 'required|numeric|min:0',
    ]);

    $order = Order::create([
        'buyer_id' => auth()->id(),
        'seller_id' => $request->seller_id,
        'total_amount' => $request->total_amount,
        'status' => 'pending',
    ]);

    foreach ($request->items as $item) {
        $order->items()->create($item);
    }

    // Notify supplier
    $seller = User::find($request->seller_id);
    // $seller->notify(new \App\Notifications\NewOrderNotification($order));

    return response()->json([
        'message' => 'Purchase Order sent successfully',
        'order_number' => $order->order_number,
        'order' => $order->load('items'),
    ]);
}

public function confirm($orderId)
{
    $order = Order::findOrFail($orderId);

    if ($order->seller_id !== auth()->id()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $order->update(['status' => 'confirmed']);

    // Notify buyer
    $buyer = User::find($order->buyer_id);
    // $buyer->notify(new \App\Notifications\OrderConfirmedNotification($order));

    return response()->json([
        'message' => 'Order confirmed successfully',
        'order' => $order,
    ]);
}
}
