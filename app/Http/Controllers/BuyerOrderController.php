<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

/**
 * DEPRECATED: This controller has been replaced by Buyer\OrderController
 * Use App\Http\Controllers\Buyer\OrderController instead.
 * This file is kept temporarily for backward compatibility.
 */
class BuyerOrderController extends Controller
{
    public function index()
    {
        \Log::warning('DEPRECATED: BuyerOrderController@index called. Use Buyer\OrderController@index instead.');
        // Get the logged-in buyer's orders
        $orders = Order::with(['items.product', 'seller'])
            ->where('buyer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.user.buyer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        \Log::warning('DEPRECATED: BuyerOrderController@show called. Use Buyer\OrderController@show instead.');
        $order = Order::with(['items.product', 'seller'])
            ->where('buyer_id', Auth::id())
            ->findOrFail($id);

        return view('dashboard.user.buyer.orders.show', compact('order'));
    }
}
