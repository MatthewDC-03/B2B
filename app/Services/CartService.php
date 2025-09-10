<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\carts;
use Illuminate\Support\Facades\Log;

class CartService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createCart(int $productId, int $userId, int $quantity = 1){
        // Get or create a cart for the user
        $cart = carts::firstOrCreate(['user_id'=> $userId]);
    
        // Check if product already exists in the cart
        $cartItem = CartItem::where('cart_id', $cart->id)
                      ->where('product_id', $productId)
                      ->first();

    
        // If it exists, increment quantity
        if($cartItem){
            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity,
            ]);
        } 
        else {
            // Otherwise, create a new cart item
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }
        Log::info('Cart ID: '.$cart->id);
        Log::info('Adding product: '.$productId.' Quantity: '.$quantity);

    
        return $cart->load('items.product');
    }

    /**
     * Get the cart and its items for a specific user, including product details.
     */
    public function getCartWithItems($userId)
    {
        // Find the cart for the user
        $cart = Carts::where('user_id', $userId)->first();

        if (!$cart) {
            return null; // Return null if no cart exists for the user
        }

        // Get the cart items and load the related product details
        $cartItems = CartItem::where('cart_id', $cart->id)
            ->with('product') // Eager load the product relationship
            ->get();

        return [
            'cart' => $cart,
            'items' => $cartItems,
        ];
    }
    
}
