<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\orders;

class SupplierDashboardController extends Controller
{
    /**
     * Show seller dashboard stats for a given seller ID.
     */
    public function index(int $seller_id)
    {
        // Count all products created by this seller
        $totalProducts = Products::where('seller_id', $seller_id)->count();
        $pendingOrders = orders::where('seller_id', $seller_id)->where('status','pending')->count();
        $unitsSold = Products::where('seller_id', $seller_id)->sum('units_sold');

        // Optional examples if you later want to use them:
        // $pendingOrders = orders::where('seller_id', $seller_id)->where('status', 'pending')->count();

        return view('dashboard.user.seller.test', [
            'totalProducts' => $totalProducts,
            'pendingOrders' => $pendingOrders,
            'unitsSold' => $unitsSold,
        ]);
    }
}
