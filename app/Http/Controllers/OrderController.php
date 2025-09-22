<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $perPage = (int) $request->get('per_page', 10);
    $allowed = [1, 10, 20, 30, 50, 100];
    if (!in_array($perPage, $allowed, true)) {
        $perPage = 10;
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
            // Rendered HTML (optional) — convenient if you want the server's pagination HTML
            'links' => $orders->links()->render(),
            // Useful pagination meta for client-side construction
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'from' => $orders->firstItem(),
                'to' => $orders->lastItem(),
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


