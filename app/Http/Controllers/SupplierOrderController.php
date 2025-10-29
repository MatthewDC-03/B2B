<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;

class SupplierOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class); // seller access handled in policy viewAny? We'll filter by auth seller

        $query = Order::with([
                'buyer:id,companyname,email,logo_path',
                'items.product',
                'items.product.images',
                'items.productVariant'
            ])
            ->where('seller_id', auth()->id());

        // Filters
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // Search by order number or buyer company/email
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('buyer', function($b) use ($search){
                      $b->where('companyname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        match($sort){
            'oldest' => $query->oldest(),
            'amount_asc' => $query->orderBy('total_amount', 'asc'),
            'amount_desc' => $query->orderBy('total_amount', 'desc'),
            default => $query->latest(),
        };

        $orders = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return $orders;
        }

        return view('dashboard.user.seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load([
            'buyer:id,companyname,email,logo_path',
            'items.product',
            'items.product.images',
            'items.productVariant',
            'invoice.items'
        ]);

        return view('dashboard.user.seller.orders.show', compact('order'));
    }

    /**
     * Approve a pending order and generate invoice
     * Merged from legacy OrderController
     */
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

        // Notify buyer that the order was accepted
        event(new \App\Events\OrderAccepted($order));

        return back()->with('success', 'Order approved and invoice generated.');
    }

    /**
     * Reject a pending order
     * Merged from legacy OrderController
     */
    public function reject(Order $order)
    {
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

    /**
     * Mark an approved order as shipped
     * Merged from legacy OrderController
     */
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

    /**
     * Mark a shipped order as completed
     * Merged from legacy OrderController
     */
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
