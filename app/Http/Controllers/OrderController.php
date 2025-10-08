<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Models\Products;

class OrderController extends Controller
{
    /**
     * DEPRECATED: This controller has been consolidated into SupplierOrderController
     * All methods have been moved. This file is kept temporarily for backward compatibility.
     */
    public function index(Request $request)
{
    \Log::warning('DEPRECATED: OrderController@index called. Use SupplierOrderController@index instead.');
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
        \Log::warning('DEPRECATED: OrderController@show called. Use SupplierOrderController@show instead.');
        abort_unless($order->seller_id === auth()->id(), 403);

        return view('dashboard.user.seller.order-show', [
            'order' => $order->load(['buyer', 'items'])
        ]);
    }

    // Approve a pending order, generate invoice
    public function approve(Order $order)
    {
        \Log::warning('DEPRECATED: OrderController@approve called. Use SupplierOrderController@approve instead.');
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('approve', $order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be approved.');
        }

        \DB::transaction(function () use ($order) {
            $order->update(['status' => \App\Models\Order::STATUS_APPROVED, 'confirmed_at' => now()]);

            // Create invoice if not exists
            if (!$order->invoice) {
                $invoice = Invoice::create([
                    'order_id' => $order->id,
                    'invoice_number' => Invoice::generateInvoiceNumber($order->seller_id),
                    'status' => 'unpaid',
                    'total_amount' => 0,
                ]);

                foreach ($order->items as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'product_id' => $item->product_id,
                        'description' => $item->product_name,
                        'unit_price' => $item->unit_price,
                        'quantity' => $item->quantity,
                        'total_price' => $item->total_price,
                    ]);
                }

                // Ensure invoice total is accurate
                $invoice->recalculateTotal();
            }
        });

        // Notify buyer that the order was accepted
        event(new \App\Events\OrderAccepted($order));

        return back()->with('success', 'Order approved and invoice generated.');
    }

    // Reject a pending order
    public function reject(Order $order)
    {
        \Log::warning('DEPRECATED: OrderController@reject called. Use SupplierOrderController@reject instead.');
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('approve', $order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be rejected.');
        }

        // Supplier rejection should mark order as REJECTED, not CANCELLED
        $order->update(['status' => \App\Models\Order::STATUS_REJECTED]);
        // Notify buyer that the order was rejected
        event(new \App\Events\OrderRejected($order));
        return back()->with('success', 'Order rejected.');
    }

    // Mark an approved order as shipped
    public function ship(Order $order)
    {
        \Log::warning('DEPRECATED: OrderController@ship called. Use SupplierOrderController@ship instead.');
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('ship', $order);

        if (!$order->isApproved()) {
            return back()->with('error', 'Only approved orders can be marked as shipped.');
        }

        $order->update(['status' => \App\Models\Order::STATUS_SHIPPED]);
        return back()->with('success', 'Order marked as shipped.');
    }

    // Mark a shipped order as completed
    public function complete(Order $order)
    {
        \Log::warning('DEPRECATED: OrderController@complete called. Use SupplierOrderController@complete instead.');
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('complete', $order);

        if (!$order->isShipped()) {
            return back()->with('error', 'Only shipped orders can be completed.');
        }

        $order->update(['status' => \App\Models\Order::STATUS_COMPLETED]);
        return back()->with('success', 'Order marked as completed.');
    }
}


