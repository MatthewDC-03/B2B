<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Models\Carts;
use App\Models\Products;
use App\Models\ProductVariant;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function store(Request $request, $id, $product_id)
    {
        // Validate the request
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'selected_attributes' => 'nullable|string', // JSON encoded { label: value, ... }
        ]);

        // Find or create the cart for the user
        $cart = Carts::firstOrCreate(['user_id' => $id]);

        // If a variant id is provided, ensure it belongs to this product
        $variantId = $validated['product_variant_id'] ?? null;

        // Fallback: derive variant from selected_attributes when variantId is missing
        if (!$variantId && !empty($validated['selected_attributes'])) {
            $attrsJson = $validated['selected_attributes'];
            try {
                $attrs = json_decode($attrsJson, true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable $e) {
                $attrs = null;
            }
            if (is_array($attrs) && !empty($attrs)) {
                // Normalize keys/values
                $norm = fn($v) => strtolower(trim((string) $v));
                $normalized = [];
                foreach ($attrs as $label => $value) {
                    $normalized[$norm($label)] = $norm($value);
                }
                // Map attribute names/values to IDs
                $attrIds = Attribute::all()->keyBy(function($a){ return strtolower(trim($a->name)); });
                $pairs = [];
                foreach ($normalized as $label => $value) {
                    /** @var Attribute|null $attr */
                    $attr = $attrIds->get($label);
                    if (!$attr) { continue; }
                    $val = AttributeValue::where('attribute_id', $attr->id)
                        ->whereRaw('LOWER(TRIM(value)) = ?', [$value])
                        ->first();
                    if ($val) {
                        $pairs[$attr->id] = $val->id;
                    }
                }
                if (!empty($pairs)) {
                    $query = ProductVariant::where('product_id', $product_id);
                    // Each attribute/value pair must exist on the variant
                    foreach ($pairs as $attributeId => $valueId) {
                        $query->whereHas('attributes', function($q) use ($attributeId, $valueId) {
                            $q->where('attribute_id', $attributeId)
                              ->where('attribute_value_id', $valueId);
                        });
                    }
                    // Ensure the variant has at least as many attributes as provided
                    $variant = $query->withCount('attributes')->get()->first(function($v) use ($pairs) {
                        return $v->attributes_count >= count($pairs);
                    });
                    if ($variant) {
                        $variantId = $variant->id;
                    }
                }
            }
        }
        if ($variantId) {
            $belongs = ProductVariant::where('id', $variantId)
                ->where('product_id', $product_id)
                ->exists();
            if (!$belongs) {
                return redirect()->back()->with('error', 'Selected variant does not belong to this product.');
            }
        }

        // Load product and determine if variants exist
        $product = Products::withCount('variants')->findOrFail($product_id);
        $hasVariants = $product->variants_count > 0;

        // If product has variants, variant selection is required
        if ($hasVariants && !$variantId) {
            return redirect()->back()->with('error', 'Please select a variant before adding to cart.');
        }

        // Determine applicable MOQ and stock
        $requestedQty = (int) $validated['quantity'];
        if ($variantId) {
            $variant = ProductVariant::findOrFail($variantId);
            $variantMoq = (int) max(1, (int) ($variant->moq ?? 1));
            if ($requestedQty < $variantMoq) {
                return redirect()->back()->with('error', "Minimum order quantity for this variant is {$variantMoq}.");
            }
            if ((int)$variant->stock < $requestedQty) {
                return redirect()->back()->with('error', 'Insufficient stock for the selected variant.');
            }
        } else {
            // No variant scenario (non-variant product)
            $productMoq = (int) max(1, (int) ($product->moq ?? 1));
            if ($requestedQty < $productMoq) {
                return redirect()->back()->with('error', "Minimum order quantity for this product is {$productMoq}.");
            }
            // Enforce product stock not null and sufficient when there are no variants
            if (is_null($product->stock)) {
                return redirect()->back()->with('error', 'This product requires a variant selection.');
            }
            if ((int)$product->stock < $requestedQty) {
                return redirect()->back()->with('error', 'Insufficient stock for this product.');
            }
        }

        // Merge logic: same product and same variant (nullable) should merge; different variants should not
        $existingItemQuery = $cart->items()->where('product_id', $product_id);
        if ($variantId) {
            $existingItemQuery->where('product_variant_id', $variantId);
        } else {
            $existingItemQuery->whereNull('product_variant_id');
        }
        $existingItem = $existingItemQuery->first();

        if ($existingItem) {
            $newQty = (int)$existingItem->quantity + $requestedQty;
            // Re-validate stock and MOQ for merged quantity
            if ($variantId) {
                $variant = $variant ?? ProductVariant::findOrFail($variantId);
                $variantMoq = (int) max(1, (int) ($variant->moq ?? 1));
                if ($newQty < $variantMoq) {
                    return redirect()->back()->with('error', "Minimum order quantity for this variant is {$variantMoq}.");
                }
                if ((int)$variant->stock < $newQty) {
                    return redirect()->back()->with('error', 'Insufficient stock for the selected variant.');
                }
            } else {
                $productMoq = (int) max(1, (int) ($product->moq ?? 1));
                if ($newQty < $productMoq) {
                    return redirect()->back()->with('error', "Minimum order quantity for this product is {$productMoq}.");
                }
                if ((int)$product->stock < $newQty) {
                    return redirect()->back()->with('error', 'Insufficient stock for this product.');
                }
            }
            $existingItem->update([
                'quantity' => $newQty,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product_id,
                'product_variant_id' => $variantId,
                'quantity'   => $validated['quantity'],
            ]);
        }

        // Set a session flag to show a cart badge (indicates a new add-to-cart occurred)
        session()->put('cart_badge', true);
        $currentBadgeCount = (int) session('cart_badge_count', 0);
        session()->put('cart_badge_count', $currentBadgeCount + 1); // increment per add-to-cart action

        // Flash success message and redirect back
        return redirect()->back()->withCookie(Cookie::make('success', 'Product added to cart successfully.', 1));
    }

    public function showCart($id)
    {
        
        $products = Products::all();
        // Use the CartService to get the cart and its items
        $cartData = $this->cartService->getCartWithItems($id);

        // If no cart exists, create an empty cart and items collection
        $cart = $cartData['cart'] ?? null;
        $items = $cartData['items'] ?? collect(); // Use an empty collection if no items exist

        // Group items by seller_id
        $groupedItems = $items->groupBy(function ($item) {
            return $item->product->seller_id;
        });

        // Pass the cart and grouped items to the view
        // Visiting the cart page clears the cart badge display until next add-to-cart
        session()->forget(['cart_badge', 'cart_badge_count']);

        // Recent sellers the buyer has ordered from (for chat avatars)
        // Eager-load both seller and buyer with required fields
        $recentSellers = \App\Models\Order::with([
                'seller:id,companyname',
                'buyer:id,companyname',
            ])
            ->where('buyer_id', $id)
            ->latest('id')
            ->get()
            ->unique('seller_id')
            ->take(8);

        return view('dashboard.user.buyer.cart', [
            'cart' => $cart,
            'groupedItems' => $groupedItems,
            'products' => $products,
            'recentSellers' => $recentSellers,
        ]);
    }

    /**
     * Delete a cart item by its ID ensuring it belongs to the current user.
     */
    public function destroy(Request $request, int $id, int $itemId)
    {
        // $id is the user id from the route; secure by enforcing it equals Auth user
        if (!Auth::check() || Auth::id() !== $id) {
            abort(403, 'Unauthorized');
        }

        $deleted = $this->cartService->deleteItemById($id, $itemId);

        if ($deleted) {
            return redirect()->back()->with('success', 'Item removed from cart.');
        }

        return redirect()->back()->with('error', 'Unable to remove item.');
    }

    /**
     * Persist quantity changes for a cart item from the cart page (AJAX-safe).
     */
    public function updateQuantity(Request $request, int $id, int $itemId)
    {
        if (!Auth::check() || Auth::id() !== $id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Ensure the item belongs to the user's cart
        $cart = Carts::where('user_id', $id)->first();
        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $item = $cart->items()->with(['product', 'productVariant'])->where('id', $itemId)->first();
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        // Validate MOQ and stock on update
        $newQty = (int)$validated['quantity'];
        $product = $item->product;
        $variant = $item->productVariant;
        if ($variant) {
            $variantMoq = (int) max(1, (int) ($variant->moq ?? 1));
            if ($newQty < $variantMoq) {
                return response()->json(['message' => "Minimum order quantity for this variant is {$variantMoq}."], 422);
            }
            if ((int)$variant->stock < $newQty) {
                return response()->json(['message' => 'Insufficient stock for the selected variant.'], 422);
            }
        } else {
            $productMoq = (int) max(1, (int) ($product->moq ?? 1));
            if ($newQty < $productMoq) {
                return response()->json(['message' => "Minimum order quantity for this product is {$productMoq}."], 422);
            }
            if (is_null($product->stock) || (int)$product->stock < $newQty) {
                return response()->json(['message' => 'Insufficient stock for this product.'], 422);
            }
        }

        $item->update(['quantity' => $newQty]);

        return response()->json([
            'message' => 'Quantity updated',
            'itemId' => $itemId,
            'quantity' => $validated['quantity'],
        ]);
    }

    /**
     * Return cart badge state and counts for the navbar.
     */
    public function badge(Request $request, int $id)
    {
        if (!Auth::check() || Auth::id() !== $id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $cart = Carts::where('user_id', $id)->with('items')->first();
        $totalDistinct = $cart ? $cart->items->count() : 0;
        $totalQuantity = $cart ? $cart->items->sum('quantity') : 0;

        return response()->json([
            'badge' => (bool) session('cart_badge', false),
            'badge_count' => (int) session('cart_badge_count', 0),
            'total_distinct' => $totalDistinct,
            'total_quantity' => $totalQuantity,
        ]);
    }
}
