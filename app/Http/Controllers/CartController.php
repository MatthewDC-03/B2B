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

    if (!$cartData) {
        // If no cart exists, redirect back with an error message
        return redirect()->back()->with('error', 'No cart found for this user.');
    }

    // Pass the cart and items to the view
    return view('dashboard.user.buyer.cart', [
        'cart' => $cartData['cart'],
        'items' => $cartData['items'],
    ]);
}
}
