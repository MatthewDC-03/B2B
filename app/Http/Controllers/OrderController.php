<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $perPage = (int) $request->get('per_page', 20);
    $allowed = [10, 20, 30, 50, 100];
    if (!in_array($perPage, $allowed, true)) {
        $perPage = 20;
    }

    $query = Order::with(['buyer:id,companyname']) // 👈 load companyname
        ->where('seller_id', auth()->id())
        ->latest();

    // Search filter (works for SSR + JSON)
    if ($request->filled('q')) {
        $q = $request->q;
        $query->where(function ($qb) use ($q) {
            $qb->where('id', 'like', "%{$q}%")
               ->orWhereHas('buyer', fn($sub) => 
                   $sub->where('companyname', 'like', "%{$q}%")
               );
        });
    }

    $orders = $query->paginate($perPage)->withQueryString();

    // JSON response for AJAX
    if ($request->wantsJson()) {
        return response()->json([
            'data' => $orders->map(fn($o) => [
                'id' => $o->id,
                'companyname' => $o->buyer->companyname ?? 'N/A',
                'status' => $o->status,
                'created_at' => $o->created_at->format('Y-m-d H:i'),
            ]),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'from' => $orders->firstItem(),
                'to' => $orders->lastItem(),
                'total' => $orders->total(),
            ],
            'links' => [
                'prev' => $orders->previousPageUrl(),
                'next' => $orders->nextPageUrl(),
            ],
        ]);
    }

    return view('dashboard.user.seller.order', [
        'orders' => $orders,
        'perPage' => $perPage,
        'allowedPerPage' => $allowed,
    ]);
}




    public function show(Order $order)
    {
        abort_unless($order->seller_id === auth()->id(), 403);

        return view('dashboard.user.seller.order-show', [
            'order' => $order->load(['buyer', 'items'])
        ]);
    }
}


