<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        $query = Invoice::with(['order.buyer'])
            ->whereHas('order', function($q){
                $q->where('seller_id', auth()->id());
            });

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

        // Search by invoice number, order number, buyer company/email
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search){
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('order', function($oq) use ($search){
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhereHas('buyer', function($bq) use ($search){
                             $bq->where('companyname', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                         });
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

        $invoices = $query->paginate(15)->withQueryString();

        return view('dashboard.user.seller.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['items.product', 'items.product.images', 'order.buyer']);
        return view('dashboard.user.seller.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['items', 'order.buyer', 'order.seller']);
        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'role' => 'seller',
        ])->setPaper('a4');

        $filename = 'Invoice-' . $invoice->invoice_number . '.pdf';
        return $pdf->download($filename);
    }
}
