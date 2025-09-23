<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Http\Request;
use App\Events\MessageSent;

class OrderMessageController extends Controller
{
    public function index(Request $request, $id, Order $order)
    {
        // Fetch ALL messages between this buyer and seller across all orders
        // If a seller_id is provided via query, use it with the route buyer id; otherwise fallback to the bound order
        $querySellerId = $request->query('seller_id');
        if ($querySellerId) {
            $buyerId = (int) $id;
            $sellerId = (int) $querySellerId;
        } else {
            $buyerId = $order->buyer_id;
            $sellerId = $order->seller_id;
        }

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

        // Mark all unread messages from seller to buyer as read now
        // Note: Even on incremental fetch, we still mark anything unread as read
        OrderMessage::where('sender_id', $sellerId)
            ->where('receiver_id', $buyerId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function store(Request $request, $id, Order $order)
    {
        // If order is not bound (when using POST /user/{id}/orders/messages), resolve by seller_id
        $requestedSellerId = $request->input('seller_id') ?? $request->query('seller_id');
        if (!$order) {
            if (!$requestedSellerId) {
                return response()->json(['message' => 'seller_id is required'], 422);
            }
            $order = Order::where('buyer_id', $id)
                ->where('seller_id', (int) $requestedSellerId)
                ->latest('id')
                ->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found for the specified buyer and seller.'], 404);
            }
        }

        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $senderId = auth()->id();
        // Prefer explicit seller_id if provided; fall back to order's counterpart
        if ($requestedSellerId) {
            $receiverId = (int) $requestedSellerId;
            if ($receiverId === $senderId) {
                // If the sender is the seller, then receiver should be the buyer
                $receiverId = (int) $id; // route buyer id
            }
        } else {
            $receiverId = $order->buyer_id === $senderId ? $order->seller_id : $order->buyer_id;
        }

        $message = OrderMessage::create([
            'order_id' => $order->id,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $validated['message'],
        ]);

        // Fire event to trigger a notification to the receiver
        event(new MessageSent($message));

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


