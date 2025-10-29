<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Mail;

class AdminNotificationService
{
    /**
     * Notify all super admins about a new user registration
     */
    public static function notifyNewUserRegistration($user): void
    {
        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // Send email notification
            // Mail::to($admin->email)->send(new NewUserRegistrationMail($user));
            
            // Or create in-app notification
            // This would require an admin_notifications table
        }
    }

    /**
     * Notify all super admins about a new product listing
     */
    public static function notifyNewProductListing($product): void
    {
        $requiresApproval = \App\Models\SystemSetting::get('product_approval_required', false);

        if (!$requiresApproval) {
            return;
        }

        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // Send email notification
            // Mail::to($admin->email)->send(new NewProductListingMail($product));
        }
    }

    /**
     * Notify all super admins about a high-value order
     */
    public static function notifyHighValueOrder($order, $threshold = 10000): void
    {
        if ($order->total_amount < $threshold) {
            return;
        }

        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // Send email notification
            // Mail::to($admin->email)->send(new HighValueOrderMail($order));
        }
    }

    /**
     * Notify all super admins about overdue invoices
     */
    public static function notifyOverdueInvoices(): void
    {
        $overdueInvoices = \App\Models\Invoice::where('status', 'unpaid')
            ->whereHas('order', function ($q) {
                $q->where('created_at', '<', now()->subDays(30));
            })
            ->with('order.buyer')
            ->get();

        if ($overdueInvoices->isEmpty()) {
            return;
        }

        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // Send email notification with overdue invoices summary
            // Mail::to($admin->email)->send(new OverdueInvoicesMail($overdueInvoices));
        }
    }
}
