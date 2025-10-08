<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $query = Invoice::with([
            'order.buyer:id,companyname,email',
            'order.seller:id,companyname,email',
        ])->orderByDesc('created_at');

        // Filter by status
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        // Date range filter
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Search by invoice number or order number
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($qo) use ($search) {
                        $qo->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->paginate($perPage)->appends($request->query());

        // Get statistics
        $stats = [
            'total' => Invoice::count(),
            'unpaid' => Invoice::where('status', 'unpaid')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'void' => Invoice::where('status', 'void')->count(),
            'overdue' => Invoice::where('status', 'unpaid')
                ->whereHas('order', function ($q) {
                    $q->where('created_at', '<', now()->subDays(30));
                })
                ->count(),
            'unpaid_amount' => Invoice::where('status', 'unpaid')->sum('total_amount'),
            'paid_amount' => Invoice::where('status', 'paid')->sum('total_amount'),
        ];

        return view('dashboard.admin.invoices.index', compact('invoices', 'stats', 'perPage'));
    }

    /**
     * Show invoice details
     */
    public function show($id)
    {
        $invoice = Invoice::with([
            'order.buyer',
            'order.seller',
            'items',
        ])->findOrFail($id);

        return view('dashboard.admin.invoices.show', compact('invoice'));
    }

    /**
     * Mark invoice as paid
     */
    public function markAsPaid($id)
    {
        $invoice = Invoice::findOrFail($id);

        DB::beginTransaction();
        try {
            $oldStatus = $invoice->status;

            $invoice->status = 'paid';
            $invoice->save();

            // Logging handled by InvoiceObserver

            DB::commit();

            return response()->json([
                'success' => true,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark invoice as paid: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Void an invoice
     */
    public function void($id)
    {
        $invoice = Invoice::findOrFail($id);

        DB::beginTransaction();
        try {
            $oldStatus = $invoice->status;

            $invoice->status = 'void';
            $invoice->save();

            // Logging handled by InvoiceObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice voided successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to void invoice: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Regenerate invoice
     */
    public function regenerate($id)
    {
        $invoice = Invoice::with('order.items')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Recalculate total from order items
            $invoice->recalculateTotal();

            // Logging handled by InvoiceObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice regenerated successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to regenerate invoice: ' . $e->getMessage(),
            ], 500);
        }
    }
}
