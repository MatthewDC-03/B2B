<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    //

    public function store(Request $request)
    {
        $validated = $request->validate([
            'seller_id' => 'required|exists:users,id',
            'total_amount' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'nullable|numeric|min:0',
            'items.*.product_name' => 'nullable|string',
        ]);

        $order = Order::create([
            'buyer_id' => auth()->id(),
            'seller_id' => $validated['seller_id'],
            'total_amount' => $validated['total_amount'],
            'status' => 'pending',
        ]);

        foreach ($validated['items'] as $item) {
            $unit = (float)($item['unit_price'] ?? 0);
            $qty = (int)($item['quantity'] ?? 1);
            $total = isset($item['total_price']) ? (float)$item['total_price'] : $unit * $qty;

            $order->items()->create([
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'] ?? null,
                'quantity' => $qty,
                'unit_price' => $unit,
                'total_price' => $total,
            ]);
        }

        // Remove ordered products from the user's cart
        try {
            $productIds = collect($validated['items'])->pluck('product_id')->unique()->all();
            $cart = \App\Models\Carts::where('user_id', auth()->id())->first();
            if ($cart && $productIds) {
                \App\Models\CartItem::where('cart_id', $cart->id)
                    ->whereIn('product_id', $productIds)
                    ->delete();
            }
        } catch (\Throwable $e) {}

        // $seller = User::find($validated['seller_id']);
        // $seller->notify(new \App\Notifications\NewOrderNotification($order));

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Purchase Order sent successfully',
                'order_number' => $order->order_number,
                'order' => $order->load('items'),
            ]);
        }

        // For normal form submits, redirect back to cart with flash to decorate UI
        $orderedProductIds = collect($validated['items'])->pluck('product_id')->all();
        return redirect()
            ->route('cart.show', ['id' => auth()->id()])
            ->with([
                'last_order_id' => $order->id,
                'order_status' => $order->status,
                'order_number' => $order->order_number,
                'ordered_product_ids' => $orderedProductIds,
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
