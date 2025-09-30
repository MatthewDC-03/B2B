<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\orders;
use App\Models\OrderMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class SupplierDashboardController extends Controller
{
    /**
     * Show seller dashboard stats for the authenticated seller.
     */
    public function index()
    {
        $seller_id = auth()->id();

        // Count all products created by this seller
        $totalProducts = Products::where('seller_id', $seller_id)->count();
        $pendingOrders = Order::where('seller_id', $seller_id)->where('status','pending')->count();
        $unitsSold = Products::where('seller_id', $seller_id)->sum('units_sold');

        return view('dashboard.user.seller.test', [
            'totalProducts' => $totalProducts,
            'pendingOrders' => $pendingOrders,
            'unitsSold' => $unitsSold,
        ]);
    }

    public function messages(Request $request, int $id)
    {
        try {
            if (!Auth::check() || Auth::id() != $id) {
                abort(403, 'Unauthorized access.');
            }

            $user = User::findOrFail($id);

            // Build threads by deriving buyer_id from orders linked to seller's products
            $raw = orders::query()
                ->join('order_items as oi', 'oi.order_id', '=', 'orders.id')
                ->join('products as p', 'p.id', '=', 'oi.product_id')
                ->leftJoin('users as u', 'u.id', '=', 'orders.buyer_id')
                ->where('p.seller_id', $id) // filter by seller
                ->orderByDesc('orders.created_at')
                ->get([
                    'orders.id as order_id',
                    'orders.created_at',
                    'orders.buyer_id',
                    'u.companyname',
                    'u.logo_path',
                    'u.is_online',
                    'u.last_seen_at',
                ]);

            $sellerId = $id;
            $threads = $raw->groupBy('buyer_id')->map(function ($group) use ($sellerId) {
                $o = $group->first();
                $buyerId = $o->buyer_id;

                // Last message between seller and this buyer
                $last = OrderMessage::select(['message', 'created_at'])
                    ->where(function ($q) use ($buyerId, $sellerId) {
                        $q->where('sender_id', $buyerId)->where('receiver_id', $sellerId);
                    })
                    ->orWhere(function ($q) use ($buyerId, $sellerId) {
                        $q->where('sender_id', $sellerId)->where('receiver_id', $buyerId);
                    })
                    ->orderByDesc('created_at')
                    ->first();

                // Unread count = messages from buyer to seller without read_at
                $unread = OrderMessage::where('sender_id', $buyerId)
                    ->where('receiver_id', $sellerId)
                    ->whereNull('read_at')
                    ->count();

                // Active status: rely on users.is_online, fallback to last_seen_at
                $active = false;
                if (isset($o->is_online)) {
                    $active = (bool) $o->is_online;
                } elseif (isset($o->last_seen_at) && $o->last_seen_at) {
                    $active = $o->last_seen_at >= now()->subMinutes(2);
                }

                // Compute signed logo URL for buyer if available
                $buyerLogoUrl = null;
                try {
                    if (!empty($o->logo_path)) {
                        /** @var \App\Services\ImageService $images */
                        $images = app(\App\Services\ImageService::class);
                        $buyerLogoUrl = $images->getSignedUrlByStoredPath($o->logo_path, 21600);
                    }
                } catch (\Throwable $e) { /* ignore signing failure */ }

                return [
                    'buyer_id' => $buyerId,
                    'buyer_name' => $o->companyname ?? ('Buyer #'.$buyerId),
                    'order_id' => $o->order_id,
                    'created_at' => optional($o->created_at)->toIso8601String(),
                    'last_message' => $last?->message ?? '',
                    'last_message_at' => optional($last?->created_at)->toIso8601String(),
                    'unread_count' => $unread,
                    'active' => $active,
                    'buyer_logo_url' => $buyerLogoUrl,
                ];
            })->values();

            // Provide products for navbar search (seller's own products only)
            $products = Products::where('seller_id', $id)
                ->select(['id','name','price'])
                ->orderBy('name')
                ->get();

            // If JSON request (polling the left pane), return threads
            if ($request->wantsJson()) {
                return response()->json($threads);
            }

            return view('dashboard.user.seller.messages', [
                'user' => $user,
                'threads' => $threads,
                'products' => $products,
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Seller messages error: ' . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Unable to load messages'], 500);
            }
            
            // Return error view or redirect
            return view('dashboard.user.seller.messages', [
                'user' => Auth::user(),
                'threads' => collect([]),
                'products' => collect([]),
                'error' => 'Unable to load messages. Please try again.'
            ]);
        }
    }

    public function getMessages(Request $request, $sellerId, $buyerId)
    {
        // Fetch ALL messages between this seller and a specific buyer
        $sellerId = (int) $sellerId;
        $buyerId = (int) $buyerId;

        $after = $request->query('after');
        $query = OrderMessage::select(['id', 'order_id', 'sender_id', 'receiver_id', 'message', 'created_at'])
            ->where(function ($outer) use ($buyerId, $sellerId) {
                $outer->where(function ($q) use ($buyerId, $sellerId) {
                    $q->where('sender_id', $buyerId)
                      ->where('receiver_id', $sellerId);
                })->orWhere(function ($q) use ($buyerId, $sellerId) {
                    $q->where('sender_id', $sellerId)
                      ->where('receiver_id', $buyerId);
                });
            });

        if ($after) {
            // Only fetch messages newer than the provided timestamp
            $query->where('created_at', '>', $after);
        }

        $messages = $query->orderBy('created_at', 'asc')->get()
            ->map(function ($m) {
                $m->created_at = optional($m->created_at)->toIso8601String();
                return $m;
            });

        // Mark all unread messages from buyer to seller as read now
        OrderMessage::where('sender_id', $buyerId)
            ->where('receiver_id', $sellerId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function storeMessage(Request $request, $sellerId)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'buyer_id' => 'required|integer',
        ]);

        $sellerId = (int) $sellerId;
        $buyerId = (int) $validated['buyer_id'];
        $senderId = auth()->id();

        if ($senderId !== $sellerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Find the latest order between the seller and buyer to associate the message with
        $order = Order::where('seller_id', $sellerId)
            ->where('buyer_id', $buyerId)
            ->latest('id')
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found for the specified seller and buyer.'], 404);
        }

        $message = OrderMessage::create([
            'order_id' => $order->id,
            'sender_id' => $senderId,
            'receiver_id' => $buyerId,
            'message' => $validated['message'],
        ]);

        // Fire event so the receiver (buyer) gets a notification
        event(new \App\Events\MessageSent($message));

        return response()->json([
            'id' => $message->id,
            'order_id' => $message->order_id,
            'sender_id' => $message->sender_id,
            'receiver_id' => $message->receiver_id,
            'message' => $message->message,
            'created_at' => $message->created_at?->toIso8601String(),
        ], 201);
    }



}
