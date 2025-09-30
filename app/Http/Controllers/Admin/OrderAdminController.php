<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10,25,50,100]) ? $perPage : 10;

        $query = Order::with([
            'buyer:id,companyname,email',
            'seller:id,companyname,email',
            'items'
        ])->orderByDesc('created_at');

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search){
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('buyer', function($qb) use ($search){
                      $qb->where('companyname', 'like', "%{$search}%");
                  })
                  ->orWhereHas('seller', function($qs) use ($search){
                      $qs->where('companyname', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate($perPage)->appends($request->query());

        return view('dashboard.admin.orders.index', compact('orders', 'perPage', 'search'));
    }
}
