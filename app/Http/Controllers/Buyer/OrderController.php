<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Products;
use App\Models\CartItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders of the authenticated buyer
     */
    public function index($id)
    {
        $user = auth()->user();
    }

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

public function confirm($orderId, $user, $id)
{
    $order = Order::findOrFail($orderId);
        // Authorization check
        if ($user->id != $id) {
            abort(403, 'Unauthorized access');
        }

        $orders = Order::where('buyer_id', $user->id)
            ->with('orderItems.product.seller')
            ->latest()
            ->paginate(10);

        return view('dashboard.user.buyer.orders.index', compact('orders'));
    }

    /**
     * Display a single order
     */
    public function show($id, Order $order)
    {
        $user = auth()->user();

        // Authorization check
        if ($user->id != $id || $order->buyer_id != $user->id) {
            abort(403, 'Unauthorized access');
        }

        $order->load('orderItems.product.seller');

        return view('orders.show', compact('order'));
    }

    /**
     * Checkout selected cart items and create orders
     */
    public function checkout(Request $request, $id)
    {
        $user = auth()->user();

        // Authorization check
        if ($user->id != $id) {
            abort(403, 'Unauthorized access');
        }

        $selectedIds = json_decode($request->selected_items, true);

        if (empty($selectedIds)) {
            return back()->with('error', 'No items selected for checkout.');
        }

        // Get cart items for this user
        $cartItems = CartItem::whereIn('id', $selectedIds)
            ->whereHas('cart', fn($q) => $q->where('user_id', $user->id))
            ->with('product', 'productVariant')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'No valid items found.');
        }

        // Group by seller
        $grouped = $cartItems->groupBy(fn($item) => $item->product->seller_id);

        foreach ($grouped as $sellerId => $items) {
            $order = Order::create([
                'buyer_id' => $user->id,
                'seller_id' => $sellerId,
                'total_amount' => $items->sum(function($i) {
                    $unitPrice = $i->productVariant && !is_null($i->productVariant->price_adjustment)
                        ? $i->productVariant->price_adjustment
                        : $i->product->price;
                    return $unitPrice * $i->quantity;
                }),
                'status' => 'pending',
                'order_number' => 'ORD-' . strtoupper(uniqid()),
            ]);

            foreach ($items as $item) {
                $unitPrice = $item->productVariant && !is_null($item->productVariant->price_adjustment)
                    ? $item->productVariant->price_adjustment
                    : $item->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $unitPrice * $item->quantity,
                ]);

                // Delete from cart
                $item->delete();
            }
        }

        return redirect()->route('buyer.orders.index', ['id' => $user->id])
                         ->with('success', 'Order(s) placed successfully!');
    }
}
