<?php

namespace App\Http\Controllers\test\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\orders;

class SupplierDashboardController extends Controller
{
     public function index()
    {
        $user = auth()->user();

        // $totalProducts = Products::where('seller_id', $user->id)->count();
        // $pendingOrders = orders::where('seller_id', $user->id)->where('status', 'pending')->count();
        // $unitsSold = Products::where('seller_id', $user->id)->sum('units_sold');

        return view('dashboard.user.seller.test', compact('totalProducts', 'pendingOrders', 'unitsSold'));
    }
}
