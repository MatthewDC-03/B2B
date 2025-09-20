<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use App\Models\User;
use App\Models\orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show($id)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect('/')->withErrors(['login' => 'You must login first.']);
        }

        // Make sure the logged-in user is accessing only their own profile
        if (Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $products = Products::with('images')->get();
        // Provide categories for dynamic category component
        $categories = Category::query()->withCount('products')->orderBy('name')->get();

        if($user->role === 'supplier') {
            $products = Products::where('seller_id', $user->id)->get();
            // return view('dashboard.user.seller.main', compact('user', 'products'));
            return view('dashboard.user.seller.test', compact('user', 'products', 'categories'));

        }
            return view('dashboard.user.buyer.main', compact('user', 'products', 'categories'));

    }

    /**
     * Show all categories for the buyer.
     */
    public function categories(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $categories = Category::query()->withCount('products')->orderBy('name')->get();
        // provide products for navbar search
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        return view('dashboard.user.buyer.categories', compact('user', 'categories', 'products'));
    }

    /**
     * Show products filtered by a category for the buyer.
     */
    public function categoryProducts(int $id, Category $category)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $products = Products::with('images')
            ->where('category_id', $category->id)
            ->orderBy('name')
            ->get();

        // also pass a small categories list if needed for navigation
        $categories = Category::query()->withCount('products')->orderBy('name')->get();

        // Reuse the buyer/categories view; it will optionally render products when provided.
        return view('dashboard.user.buyer.categories', [
            'user' => $user,
            'category' => $category,
            'productsForCategory' => $products,
            'products' => Products::select(['id','name','price'])->orderBy('name')->get(), // for navbar search
            'categories' => $categories,
        ]);
    }

    /**
     * Show the buyer's messaging page with conversation starters per seller.
     */
    public function messages(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        // Build threads by deriving seller_id from products linked to the order
        $raw = orders::query()
            ->join('order_items as oi', 'oi.order_id', '=', 'orders.id')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->leftJoin('users as u', 'u.id', '=', 'p.seller_id')
            ->where('orders.buyer_id', $id)
            ->orderByDesc('orders.created_at')
            ->get(['orders.id as order_id', 'orders.created_at', 'p.seller_id', 'u.companyname']);

        $threads = $raw->groupBy('seller_id')->map(function ($group) {
            $o = $group->first();
            return [
                'seller_id' => $o->seller_id,
                'seller_name' => $o->companyname ?? ('Seller #'.$o->seller_id),
                'order_id' => $o->order_id,
                'created_at' => optional($o->created_at)->toDateTimeString(),
            ];
        })->values();

        // Provide products for navbar search (small list)
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        return view('dashboard.user.buyer.messages', [
            'user' => $user,
            'threads' => $threads,
            'products' => $products,
        ]);
    }

    // Note: Removed messagesThreads() endpoint per latest requirement; route also removed.
}
