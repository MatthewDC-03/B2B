<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use App\Models\User;
use App\Models\orders;
use App\Models\OrderMessage;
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
    public function messages(Request $request, int $id)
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
            ->get([
                'orders.id as order_id',
                'orders.created_at',
                'p.seller_id',
                'u.companyname',
                'u.is_online',
                'u.last_seen_at',
            ]);

        $buyerId = $id;
        $threads = $raw->groupBy('seller_id')->map(function ($group) use ($buyerId) {
            $o = $group->first();
            $sellerId = $o->seller_id;
            // Last message between buyer and this seller
            $last = OrderMessage::select(['message','created_at'])
                ->where(function ($q) use ($buyerId, $sellerId) {
                    $q->where('sender_id', $buyerId)->where('receiver_id', $sellerId);
                })
                ->orWhere(function ($q) use ($buyerId, $sellerId) {
                    $q->where('sender_id', $sellerId)->where('receiver_id', $buyerId);
                })
                ->orderByDesc('created_at')
                ->first();

            // Unread count = messages from seller to buyer without read_at
            $unread = OrderMessage::where('sender_id', $sellerId)
                ->where('receiver_id', $buyerId)
                ->whereNull('read_at')
                ->count();

            // Active status: rely on users.is_online for real-time accuracy (set on login/logout)
            // Fallback: if is_online is null, consider last_seen_at within 2 minutes as active
            $active = false;
            if (isset($o->is_online)) {
                $active = (bool) $o->is_online;
            } elseif (isset($o->last_seen_at) && $o->last_seen_at) {
                $active = $o->last_seen_at >= now()->subMinutes(2);
            }

            return [
                'seller_id' => $sellerId,
                'seller_name' => $o->companyname ?? ('Seller #'.$sellerId),
                'order_id' => $o->order_id,
                'created_at' => optional($o->created_at)->toDateTimeString(),
                'last_message' => $last?->message ?? '',
                'last_message_at' => optional($last?->created_at)->toDateTimeString(),
                'unread_count' => $unread,
                'active' => $active,
            ];
        })->values();

        // Provide products for navbar search (small list)
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        // If the client expects JSON (e.g., for polling the left pane), return threads as JSON
        if ($request->wantsJson()) {
            return response()->json($threads);
        }

        return view('dashboard.user.buyer.messages', [
            'user' => $user,
            'threads' => $threads,
            'products' => $products,
        ]);
    }

    // Note: Removed messagesThreads() endpoint per latest requirement; route also removed.
}
