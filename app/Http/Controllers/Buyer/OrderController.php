<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Carts;

use App\Events\OrderAccepted;
use App\Events\OrderRejected;
use App\Events\OrderPlaced;
use App\Events\OrderCancelled;


class OrderController extends Controller
{
    /**
     * Display all orders for the authenticated buyer
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class);

        $query = auth()->user()->buyerOrders()
            ->with([
                'items.product.seller' => function ($q) {
                    $q->select('id', 'companyname', 'logo_path');
                },
                'seller:id,companyname,logo_path',
                'invoice'
            ]);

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

        // Search by order number or seller company/email
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('seller', function($s) use ($search) {
                      $s->where('companyname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        match($sort) {
            'oldest' => $query->oldest(),
            'amount_asc' => $query->orderBy('total_amount', 'asc'),
            'amount_desc' => $query->orderBy('total_amount', 'desc'),
            default => $query->latest(),
        };

        $orders = $query->paginate(10)->withQueryString();

        return view('dashboard.user.buyer.orders.index', compact('orders'));
    }

    /**
     * Display a single order
     */
    public function show(Order $order)
    {
         $this->authorize('view', $order);

        $order->load([
            'items.product.seller' => function ($q) { $q->select('id', 'companyname', 'logo_path'); },
            'items.product.images',
            'items.productVariant.attributes.attribute',
            'items.productVariant.attributes.value',
            'buyer:id,companyname,logo_path',
            'seller:id,companyname,logo_path'
        ]);

        return view('dashboard.user.buyer.orders.show', compact('order'));
    }

    /**
     * Store a new order (from cart)
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to place an order.');
        }

        $validated = $request->validate([
            // Make these optional to support multi-seller carts
            'seller_id' => 'nullable|exists:users,id',
            'total_amount' => 'nullable|numeric',

            'items' => 'nullable|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.total_price' => 'nullable|numeric|min:0',
            'items.*.product_name' => 'nullable|string',
            'items.*.product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'items.*.cart_item_id' => 'nullable|integer',
        ]);

        // Require at least one selected item from the client
        $incomingItems = collect($validated['items'] ?? []);
        if ($incomingItems->isEmpty()) {
            return back()->with('error', 'Please select at least one item to request an order.');
        }

        // Lookup products to determine sellers and names
        $productIds = $incomingItems->pluck('product_id')->unique()->values();
        $products = \App\Models\Products::whereIn('id', $productIds)->get()->keyBy('id');

        DB::beginTransaction();
        try {
            // Enrich items with product and seller info
            $items = $incomingItems->map(function ($item) use ($products) {
                $product = $products->get($item['product_id']);
                $qty = (int)$item['quantity'];

                // Server-side authoritative price computation
                // unit_price = base product price + variant price_adjustment (if provided),
                // else variant absolute price (fallback), else base product price
                $computedUnit = (float) optional($product)->price;
                $variantId = $item['product_variant_id'] ?? null;
                if (!empty($variantId)) {
                    $variant = \App\Models\ProductVariant::where('id', $variantId)
                        ->where('product_id', optional($product)->id)
                        ->first();
                    if ($variant) {
                        if (!is_null($variant->price_adjustment)) {
                            $computedUnit = ((float) optional($product)->price) + ((float) $variant->price_adjustment);
                        } elseif (!is_null($variant->price)) {
                            $computedUnit = (float) $variant->price;
                        } else {
                            $computedUnit = (float) optional($product)->price;
                        }
                    }
                }

                $unit = $computedUnit;
                $total = $qty * $unit;

                return [
                    'product_id' => $item['product_id'],
                    'seller_id' => optional($product)->seller_id,
                    'product_name' => $item['product_name'] ?? optional($product)->name,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'total_price' => $total,
                    'product_variant_id' => $variantId ?? null,
                    'cart_item_id' => $item['cart_item_id'] ?? null,
                ];
            })->filter(fn($it) => !is_null($it['seller_id']));

            if ($items->isEmpty()) {
                return back()->with('error', 'Invalid products in order items.');
            }

            // If a seller_id was provided, ensure all items belong to that seller
            if (!empty($validated['seller_id'])) {
                $allSameSeller = $items->every(fn($it) => (int)$it['seller_id'] === (int)$validated['seller_id']);
                if (!$allSameSeller) {
                    return back()->with('error', 'Items include multiple sellers but a single seller_id was provided.');
                }
            }

            // Group items by seller
            $itemsBySeller = $items->groupBy('seller_id');

            $createdOrders = [];

            foreach ($itemsBySeller as $sellerId => $sellerItems) {
                $totalAmount = $sellerItems->sum('total_price');

                $order = Order::create([
                    'buyer_id' => auth()->id(),
                    'seller_id' => $sellerId,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                ]);

                // Re-validate and deduct stock per item
                foreach ($sellerItems as $si) {
                    $product = $products->get($si['product_id']);
                    if (!$product) {
                        throw new \RuntimeException('Product not found during checkout.');
                    }
                    // Determine if product has variants
                    $hasVariants = $product->variants()->count() > 0;

                    // Variant requirement enforcement
                    if ($hasVariants && empty($si['product_variant_id'])) {
                        throw new \RuntimeException('Variant selection is required for one or more items.');
                    }

                    $qty = (int)$si['quantity'];

                    if (!empty($si['product_variant_id'])) {
                        $variant = \App\Models\ProductVariant::where('id', $si['product_variant_id'])
                            ->where('product_id', $product->id)
                            ->lockForUpdate()
                            ->first();
                        if (!$variant) {
                            throw new \RuntimeException('Selected variant does not exist.');
                        }
                        $variantMoq = (int) max(1, (int) ($variant->moq ?? 1));
                        if ($qty < $variantMoq) {
                            throw new \RuntimeException("Minimum order quantity for a variant was not met (MOQ {$variantMoq}).");
                        }
                        if ($variant->stock < $qty) {
                            throw new \RuntimeException('Insufficient stock for a selected variant.');
                        }
                        // Deduct stock
                        $variant->decrement('stock', $qty);
                    } else {
                        $productMoq = (int) max(1, (int) ($product->moq ?? 1));
                        if ($qty < $productMoq) {
                            throw new \RuntimeException("Minimum order quantity for a product was not met (MOQ {$productMoq}).");
                        }
                        // Non-variant product: ensure stock is present and sufficient
                        $pLocked = \App\Models\Products::where('id', $product->id)->lockForUpdate()->first();
                        if (is_null($pLocked->stock) || $pLocked->stock < $qty) {
                            throw new \RuntimeException('Insufficient stock for a product.');
                        }
                        $pLocked->decrement('stock', $qty);
                    }

                    $order->items()->create([
                        'product_id' => $si['product_id'],
                        'product_variant_id' => $si['product_variant_id'] ?? null,
                        'product_name' => $si['product_name'],
                        'quantity' => $si['quantity'],
                        'unit_price' => $si['unit_price'],
                        'total_price' => $si['total_price'],
                    ]);
                }

                $createdOrders[] = $order;
            }

            // Remove purchased cart items
            try {
                $cart = \App\Models\Carts::where('user_id', auth()->id())->first();
                if ($cart) {
                    $cartItemIds = $items->pluck('cart_item_id')->filter()->map(fn($v) => (int)$v)->unique()->values();
                    if ($cartItemIds->isNotEmpty()) {
                        \App\Models\CartItem::where('cart_id', $cart->id)
                            ->whereIn('id', $cartItemIds)
                            ->delete();
                    }
                    // If cart now empty, delete it to keep DB tidy
                    $cart->refresh();
                    if ($cart->items()->count() === 0) {
                        $cart->delete();
                    }
                }
            } catch (\Throwable $e) {
                // Ignore cart cleanup failure
            }

            DB::commit();

            // Fire events after commit so notifications are persisted
            foreach ($createdOrders as $o) {
                event(new OrderPlaced($o));
            }

            // Always redirect to Orders index as requested
            return redirect()
                ->route('buyer.orders.index')
                ->with('success', count($createdOrders) > 1 ? 'Orders created successfully for each seller.' : 'Order created successfully!')
                ->with('new_orders', collect($createdOrders)->pluck('id')->all());
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Order creation failed: ' . $e->getMessage());
        }
    }

    /**
     * Checkout selected cart items and create orders grouped by seller
     */
   public function checkout(Request $request)
{
      $user = auth()->user();

    // Retrieve the user's cart with items, products, and sellers
    $cart = Carts::with(['items.product.seller', 'items.productVariant'])
        ->where('user_id', $user->id)
        ->first();

    if (!$cart || $cart->items->isEmpty()) {
        return redirect()->back()->with('error', 'Your cart is empty.');
    }

    DB::beginTransaction();

    try {
        // Group cart items by the product's seller_id
        $itemsBySeller = $cart->items->groupBy(function ($item) {
            return optional($item->product)->seller_id;
        })->filter(); // remove any null seller groups just in case


        $createdOrderIds = [];

        foreach ($itemsBySeller as $sellerId => $items) {
            // Calculate total amount for this seller; prefer stored cart item price, fallback to product price
            $totalAmount = $items->sum(function ($item) {
                $unit = $item->price ?? optional($item->product)->price ?? 0;
                return ((int)$item->quantity) * ((float)$unit);
            });

            // Create a new order for this seller (order_number auto-generated in model)
            $order = Order::create([
                'buyer_id' => $user->id,
                'seller_id' => $sellerId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // Re-validate and create order items + deduct stock
            foreach ($items as $item) {
                $unit = $item->price ?? optional($item->product)->price ?? 0;
                $qty = (int)$item->quantity;
                $product = $item->product;
                $variant = $item->productVariant;

                // Variant requirement for products with variants
                $hasVariants = $product ? ($product->variants()->count() > 0) : false;
                if ($hasVariants && !$variant) {
                    throw new \RuntimeException('Please select variants for all variant products.');
                }

                if ($variant) {
                    // Lock variant row and validate
                    $locked = \App\Models\ProductVariant::where('id', $variant->id)->lockForUpdate()->first();
                    $variantMoq = (int) max(1, (int) ($locked->moq ?? 1));
                    if ($qty < $variantMoq) {
                        throw new \RuntimeException("Minimum order quantity for a variant was not met (MOQ {$variantMoq}).");
                    }
                    if ($locked->stock < $qty) {
                        throw new \RuntimeException('Insufficient stock for a selected variant.');
                    }
                    $locked->decrement('stock', $qty);
                } else {
                    // Non-variant product
                    $pLocked = \App\Models\Products::where('id', $product->id)->lockForUpdate()->first();
                    $productMoq = (int) max(1, (int) ($pLocked->moq ?? 1));
                    if ($qty < $productMoq) {
                        throw new \RuntimeException("Minimum order quantity for a product was not met (MOQ {$productMoq}).");
                    }
                    if (is_null($pLocked->stock) || $pLocked->stock < $qty) {
                        throw new \RuntimeException('Insufficient stock for a product.');
                    }
                    $pLocked->decrement('stock', $qty);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => optional($item->product)->name,
                    'unit_price' => (float)$unit,
                    'quantity' => $qty,
                    'total_price' => $qty * (float)$unit,
                ]);
            }

            // Track for post-commit dispatch
            $createdOrders[] = $order;

            // Remove only the purchased items for this seller from the cart
            $itemIds = $items->pluck('id')->all();
            if (!empty($itemIds)) {
                CartItem::where('cart_id', $cart->id)
                    ->whereIn('id', $itemIds)
                    ->delete();
            }

            $createdOrderIds[] = $order->id;
        }

        // Optionally, delete empty cart row if no items remain
        $cart->refresh();
        if ($cart->items()->count() === 0) {
            $cart->delete();
        }

        DB::commit();


        if (count($createdOrderIds) === 1) {
            return redirect()
                ->route('buyer.orders.show', ['order' => $createdOrderIds[0]])
                ->with('success', 'Checkout successful! Order placed.')
                ->with('new_orders', $createdOrderIds);
        }

        return redirect()
            ->route('buyer.orders.index')
            ->with('success', 'Checkout successful! Orders have been placed per seller.')
            ->with('new_orders', $createdOrderIds);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Checkout failed: ' . $e->getMessage());
    }

}
    public function cancel(Order $order)
{
    // Authorization: only the buyer can cancel their own order
    if ($order->buyer_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // Business rule: allow cancel only if still pending
    if ($order->status !== 'pending') {
        return redirect()
            ->route('buyer.orders.show', $order->id)
            ->with('error', 'Only pending orders can be cancelled.');
    }

    $order->update([
        'status' => 'cancelled',
    ]);

    // Notify the seller that the buyer cancelled this pending order
    event(new OrderCancelled($order));

    return redirect()
        ->route('buyer.orders.index')
        ->with('success', 'Order cancelled successfully.');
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

    public function reject($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->seller_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $order->update(['status' => 'rejected']);


        return response()->json([
            'message' => 'Order rejected successfully',
            'order' => $order,
        ]);
    }

}
