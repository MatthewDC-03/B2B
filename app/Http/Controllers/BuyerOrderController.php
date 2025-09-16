<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\orders;

class BuyerOrderController extends Controller
{
    public function index()
    {
        // Get the logged-in buyer's orders
        $orders = orders::with(['items.product', 'seller'])
            ->where('buyer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.user.buyer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = orders::with(['items.product', 'seller'])
            ->where('buyer_id', Auth::id())
            ->findOrFail($id);

        return view('dashboard.user.buyer.orders.show', compact('order'));
    }
}
