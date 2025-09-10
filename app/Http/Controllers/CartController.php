<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Models\Carts;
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
        ]);

        // Find or create the cart for the user
        $cart = Carts::firstOrCreate(['user_id' => $id]);

        // Add the product to the cart
        $cartItem = $cart->items()->create([
            'product_id' => $product_id,
            'quantity' => $validated['quantity'],
        ]);

        // Flash success message and redirect back
        return redirect()->back()->withCookie(Cookie::make('success', 'Product added to cart successfully.', 1));
    }

    public function showCart($id)
    {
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
        return view('dashboard.user.buyer.cart', [
            'cart' => $cart,
            'groupedItems' => $groupedItems,
            'products' => $cartData['products']
        ]);
    }
}
