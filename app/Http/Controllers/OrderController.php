<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Models\Products;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['buyer:id'])
            ->where('seller_id', auth()->id())
            ->latest()
            ->paginate(20);



        if ($request->wantsJson()) {
            return $orders;
        }

        return view('dashboard.user.seller.order', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->seller_id === auth()->id(), 403);

        return view('dashboard.user.seller.order-show', [
            'order' => $order->load(['buyer', 'items'])
        ]);
    }

    // Approve a pending order, generate invoice
    public function approve(Order $order)
    {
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

        return back()->with('success', 'Order approved and invoice generated.');
    }

    // Reject a pending order
    public function reject(Order $order)
    {
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('approve', $order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be rejected.');
        }

        $order->update(['status' => 'cancelled']);
        return back()->with('success', 'Order rejected.');
    }

    // Mark an approved order as shipped
    public function ship(Order $order)
    {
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
        abort_unless($order->seller_id === auth()->id(), 403);
        $this->authorize('complete', $order);

        if (!$order->isShipped()) {
            return back()->with('error', 'Only shipped orders can be completed.');
        }

        $order->update(['status' => \App\Models\Order::STATUS_COMPLETED]);
        return back()->with('success', 'Order marked as completed.');
    }
}


