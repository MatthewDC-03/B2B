<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Products;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with statistics
     */
    public function index()
    {
        // Cache dashboard stats for 5 minutes to improve performance
        $stats = Cache::remember('admin_dashboard_stats', 300, function () {
            return [
                'users' => $this->getUserStats(),
                'products' => $this->getProductStats(),
                'orders' => $this->getOrderStats(),
                'invoices' => $this->getInvoiceStats(),
                'recent_activity' => $this->getRecentActivity(),
            ];
        });

        return view('dashboard.admin.dashboard', compact('stats'));
    }

    /**
     * Get user statistics
     */
    private function getUserStats(): array
    {
        return [
            'total' => User::count(),
            'pending_approval' => User::where('is_approved', false)
                ->where('is_activated', true)
                ->count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'suppliers' => User::where('role', 'supplier')->count(),
            'active' => User::where('status', 'active')->count(),
            'new_this_month' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    /**
     * Get product statistics
     */
    private function getProductStats(): array
    {
        return [
            'total' => Products::count(),
            'approved' => Products::where('is_approved', true)->count(),
            'pending_approval' => Products::where('is_approved', false)->count(),
            'in_stock' => Products::where('stock', '>', 0)->count(),
            'out_of_stock' => Products::where('stock', '<=', 0)->count(),
            'new_this_month' => Products::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    /**
     * Get order statistics
     */
    private function getOrderStats(): array
    {
        $totalValue = Order::whereIn('status', [
            Order::STATUS_APPROVED,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED
        ])->sum('total_amount');

        $monthlyValue = Order::whereIn('status', [
            Order::STATUS_APPROVED,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED
        ])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        return [
            'total' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'approved' => Order::where('status', Order::STATUS_APPROVED)->count(),
            'shipped' => Order::where('status', Order::STATUS_SHIPPED)->count(),
            'completed' => Order::where('status', Order::STATUS_COMPLETED)->count(),
            'cancelled' => Order::where('status', Order::STATUS_CANCELLED)->count(),
            'total_value' => $totalValue,
            'monthly_value' => $monthlyValue,
            'new_this_month' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    /**
     * Get invoice statistics
     */
    private function getInvoiceStats(): array
    {
        return [
            'total' => Invoice::count(),
            'unpaid' => Invoice::where('status', 'unpaid')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'void' => Invoice::where('status', 'void')->count(),
            'unpaid_amount' => Invoice::where('status', 'unpaid')->sum('total_amount'),
            'paid_amount' => Invoice::where('status', 'paid')->sum('total_amount'),
            'overdue' => Invoice::where('status', 'unpaid')
                ->whereHas('order', function ($q) {
                    $q->where('created_at', '<', now()->subDays(30));
                })
                ->count(),
        ];
    }

    /**
     * Get recent admin activity
     */
    private function getRecentActivity(): array
    {
        return [
            'recent_users' => User::with(['country', 'state'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
            'recent_orders' => Order::with(['buyer:id,companyname', 'seller:id,companyname'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
            'recent_products' => Products::with(['seller:id,companyname', 'category:id,name'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
            'recent_audit_logs' => AdminAuditLog::with('admin:id,email')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get(),
        ];
    }

    /**
     * Get chart data for dashboard
     */
    public function getChartData()
    {
        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Users by role
        $usersByRole = User::select('role', DB::raw('count(*) as count'))
            ->groupBy('role')
            ->get()
            ->pluck('count', 'role');

        // Monthly revenue (last 6 months)
        $monthlyRevenue = Order::select(
            DB::raw('DATE_TRUNC(\'month\', created_at) as month'),
            DB::raw('SUM(total_amount) as revenue')
        )
            ->whereIn('status', [Order::STATUS_APPROVED, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED])
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'orders_by_status' => $ordersByStatus,
            'users_by_role' => $usersByRole,
            'monthly_revenue' => $monthlyRevenue,
        ]);
    }

    /**
     * Clear dashboard cache
     */
    public function clearCache()
    {
        Cache::forget('admin_dashboard_stats');

        return response()->json([
            'success' => true,
            'message' => 'Dashboard cache cleared successfully.',
        ]);
    }
}
