<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Http\Request;
use App\Events\MessageSent;

class OrderMessageController extends Controller
{
    public function index(Request $request, Order $order)
    {
        // Extract buyer and seller IDs from the order
        $buyerId = $order->buyer_id;
        $sellerId = $order->seller_id;
        
        // Check if seller_id is provided via query parameter (for flexibility)
        $querySellerId = $request->query('seller_id');
        if ($querySellerId) {
            $sellerId = (int) $querySellerId;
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

    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $senderId = auth()->id();
        $buyerId = $order->buyer_id;
        $sellerId = $order->seller_id;
        
        // Determine receiver based on who is sending
        $receiverId = ($senderId === $buyerId) ? $sellerId : $buyerId;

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


