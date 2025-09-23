<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Events\OrderAccepted;
use App\Events\OrderRejected;
use App\Events\OrderPlaced;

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
            'items.*.product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'items.*.cart_item_id' => 'nullable|integer',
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

        // Fire event so seller receives a notification about the new order
        event(new OrderPlaced($order));

        // Remove only the specific ordered cart items
        try {
            $cart = \App\Models\Carts::where('user_id', auth()->id())->first();
            if ($cart) {
                $items = collect($validated['items']);
                $cartItemIds = $items->pluck('cart_item_id')->filter()->map(fn($v) => (int)$v)->unique()->values();

                if ($cartItemIds->isNotEmpty()) {
                    // Prefer precise deletion by cart_item_id
                    \App\Models\CartItem::where('cart_id', $cart->id)
                        ->whereIn('id', $cartItemIds)
                        ->delete();
                } else {
                    // Fallback: delete by (product_id, product_variant_id nullable) per item
                    foreach ($items as $it) {
                        $query = \App\Models\CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $it['product_id']);
                        if (!empty($it['product_variant_id'])) {
                            $query->where('product_variant_id', $it['product_variant_id']);
                        } else {
                            $query->whereNull('product_variant_id');
                        }
                        $query->limit(1)->delete();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Swallow errors to avoid blocking order creation, but you may log if needed
        }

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

        // Dispatch event so buyers get notified
        event(new OrderAccepted($order));

        // Notify buyer
        $buyer = User::find($order->buyer_id);
        // $buyer->notify(new \App\Notifications\OrderConfirmedNotification($order));

        return response()->json([
            'message' => 'Order confirmed successfully',
            'order' => $order,
        ]);
    }

    public function reject($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->seller_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $order->update(['status' => 'rejected']);

        // Dispatch event so buyers get notified
        event(new OrderRejected($order));

        return response()->json([
            'message' => 'Order rejected successfully',
            'order' => $order,
        ]);
    }
}
