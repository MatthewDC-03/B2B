<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Http\Request;

class OrderMessageController extends Controller
{
    public function index(Request $request, $id, Order $order)
    {
        // Fetch ALL messages between this buyer and seller across all orders
        $buyerId = $order->buyer_id;
        $sellerId = $order->seller_id;

        $messages = OrderMessage::select(['id', 'order_id', 'sender_id', 'receiver_id', 'message', 'created_at'])
            ->where(function ($q) use ($buyerId, $sellerId) {
                $q->where('sender_id', $buyerId)
                  ->where('receiver_id', $sellerId);
            })
            ->orWhere(function ($q) use ($buyerId, $sellerId) {
                $q->where('sender_id', $sellerId)
                  ->where('receiver_id', $buyerId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function store(Request $request, $id, Order $order)
    {
        // If order is not bound (when using POST /user/{id}/orders/messages), resolve by seller_id
        if (!$order) {
            $sellerId = $request->input('seller_id') ?? $request->query('seller_id');
            if (!$sellerId) {
                return response()->json(['message' => 'seller_id is required'], 422);
            }
            $order = Order::where('buyer_id', $id)
                ->where('seller_id', (int) $sellerId)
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
        $receiverId = $order->buyer_id === $senderId ? $order->seller_id : $order->buyer_id;

        $message = OrderMessage::create([
            'order_id' => $order->id,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $validated['message'],
        ]);

        return response()->json([
            'id' => $message->id,
            'order_id' => $message->order_id,
            'sender_id' => $message->sender_id,
            'receiver_id' => $message->receiver_id,
            'message' => $message->message,
            'created_at' => $message->created_at,
        ], 201);
    }
}


