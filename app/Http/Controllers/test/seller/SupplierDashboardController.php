<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Order;

class SupplierDashboardController extends Controller
{
    /**
     * Show seller dashboard stats for a given seller ID.
     */
    public function index(int $seller_id)
    {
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
}
