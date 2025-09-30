<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Carts;
use App\Models\Products;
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
        $cart = Carts::firstOrCreate(['user_id'=> $userId]);
    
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
     * Get the cart and its items for a specific user.
     */
    public function getCartWithItems($userId)
    {
        // Find the cart for the user
        $cart = Carts::where('user_id', $userId)->first();
        $products = Products::all();

        if (!$cart) {
            // Return null for the cart and an empty collection for items
            return [
                'cart' => null,
                'items' => collect(),
            ];
        }

        // Get the cart items and load product and seller details
        $cartItems = CartItem::where('cart_id', $cart->id)
            ->with([
                'product.seller' => function ($query) {
                    $query->select('id', 'companyname', 'logo_path'); // Include logo_path for signed URL accessor
                },
                'productVariant.attributes.attribute',
                'productVariant.attributes.value',
            ])
            ->get();

        return [
            'cart' => $cart,
            'items' => $cartItems,
            'products' => $products
        ];
    }
    
    /**
     * Delete a specific cart item by its ID ensuring it belongs to the given user's cart.
     */
    public function deleteItemById(int $userId, int $cartItemId): bool
    {
        $cart = Carts::where('user_id', $userId)->first();
        if (!$cart) {
            return false;
        }
        $item = CartItem::where('id', $cartItemId)
            ->where('cart_id', $cart->id)
            ->first();
        if (!$item) {
            return false;
        }
        return (bool) $item->delete();
    }

    /**
     * Delete a cart item by product id for the given user's cart.
     */
    public function deleteItemByProduct(int $userId, int $productId): bool
    {
        $cart = Carts::where('user_id', $userId)->first();
        if (!$cart) {
            return false;
        }
        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->first();
        if (!$item) {
            return false;
        }
        return (bool) $item->delete();
    }
    
}
