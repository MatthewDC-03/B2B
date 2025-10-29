<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use App\Models\User;
use App\Models\orders;
use App\Models\OrderMessage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
                'created_at' => optional($o->created_at)->toIso8601String(),
                'last_message' => $last?->message ?? '',
                'last_message_at' => optional($last?->created_at)->toIso8601String(),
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

    /**
     * Redirect /settings to the authenticated user's settings page.
     */
    public function settingsRedirect()
    {
        if (!Auth::check()) {
            return redirect('/')->withErrors(['login' => 'You must login first.']);
        }
        return redirect()->route('user.settings.show', ['id' => Auth::id()]);
    }

    /**
     * Show Settings page with dropdown sections.
     */
    public function settings(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        // Provide products for navbar search
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        return view('dashboard.user.settings', compact('user','products'));
    }

    /**
     * Seller Settings page (renders seller view with supplier navbar)
     */
    public function sellerSettings(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();
        return view('dashboard.seller.settings', compact('user','products'));
    }

    /**
     * Show Change Password form.
     */
    public function changePasswordForm(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        return view('dashboard.user.settings_change_password', compact('user','products'));
    }

    /**
     * Seller Change Password form page
     */
    public function sellerChangePasswordForm(int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }
        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();
        return view('dashboard.seller.settings_change_password', compact('user','products'));
    }

    /**
     * Handle Change Password POST.
     */
    public function changePassword(Request $request, int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/', // at least one uppercase
                'regex:/[a-z]/', // at least one lowercase
            ],
        ], [
            'password.min' => 'New password must be at least 8 characters.',
            'password.regex' => 'New password must contain at least one uppercase and one lowercase letter.',
            'password.confirmed' => 'New password and confirmation do not match.',
        ]);

        /** @var User $user */
        $user = User::findOrFail($id);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect.',
                    'errors' => ['current_password' => ['Current password is incorrect.']]
                ], 422);
            }
            return redirect()
                ->route('user.settings.password.form', ['id' => $id])
                ->withErrors(['current_password' => 'Current password is incorrect.'])
                ->withInput();
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
        }
        return redirect()->route('user.settings.show', ['id' => $id])
            ->with('status', 'Password changed successfully.');
    }

    /**
     * Show a dedicated policy page with breadcrumb and back button.
     */
    public function policyPage(int $id, string $policy)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        $titleMap = [
            'terms' => 'Terms & Conditions',
            'privacy' => 'Privacy Policy',
            'shipping' => 'Shipping Policy',
            'payment' => 'Payment Policy',
            'security' => 'Data Security & Compliance',
        ];
        $title = $titleMap[$policy] ?? 'Policy';

        // Dummy content per policy
        $content = match ($policy) {
            'terms' => 'Dummy: This section outlines the platform usage, responsibilities of buyers and sellers, acceptable use, order process, dispute resolution, and termination clauses.',
            'privacy' => 'Dummy: We describe how customer/company data is collected, stored, processed, shared, and retained, including purposes, lawful bases, and user rights.',
            'shipping' => 'Dummy: Details shipping timelines, carriers, international shipping rules, tracking, and liability for delays or lost packages.',
            'payment' => 'Dummy: Accepted payment methods (bank transfer, invoice terms, credit card), due dates, late payment handling, and refund procedures.',
            'security' => 'Dummy: Brief note on security controls, data encryption, access policies, incident response, and compliance (e.g., GDPR, local data laws).',
            default => 'Dummy: Policy information placeholder.',
        };

        return view('dashboard.user.policy', compact('user','products','title','content','policy'));
    }

    /**
     * Render static policy pages from resources/views/dashboard/user/policies/{policy}.blade.php
     */
    public function policyStatic(int $id, string $policy)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $allowed = ['terms','privacy','shipping','payment','security'];
        if (!in_array($policy, $allowed, true)) {
            abort(404);
        }

        $titleMap = [
            'terms' => 'Terms & Conditions',
            'privacy' => 'Privacy Policy',
            'shipping' => 'Shipping Policy',
            'payment' => 'Payment Policy',
            'security' => 'Data Security & Compliance',
        ];
        $title = $titleMap[$policy] ?? 'Policy';

        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();

        return view('dashboard.user.policies.' . $policy, compact('user','products','title'));
    }

    /**
     * Seller policy static pages
     */
    public function policyStaticSeller(int $id, string $policy)
    {
        if (!Auth::check() || Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $allowed = ['terms','privacy','shipping','payment','security'];
        if (!in_array($policy, $allowed, true)) {
            abort(404);
        }

        $titleMap = [
            'terms' => 'Terms & Conditions',
            'privacy' => 'Privacy Policy',
            'shipping' => 'Shipping Policy',
            'payment' => 'Payment Policy',
            'security' => 'Data Security & Compliance',
        ];
        $title = $titleMap[$policy] ?? 'Policy';

        $user = User::findOrFail($id);
        $products = Products::select(['id','name','price'])->orderBy('name')->get();
        return view('dashboard.seller.policies.' . $policy, compact('user','products','title'));
    }

    /**
     * AJAX: Check if provided current_password matches the authenticated user's password.
     */
    public function checkCurrentPassword(Request $request, int $id)
    {
        if (!Auth::check() || Auth::id() != $id) {
            return response()->json(['valid' => false], 401);
        }

        $request->validate([
            'current_password' => ['required','string']
        ]);

        /** @var User $user */
        $user = User::findOrFail($id);
        $ok = Hash::check($request->input('current_password'), $user->password);

        return response()->json(['valid' => $ok]);
    }
}
