<?php

namespace App\Listeners;

use App\Events\ProductListed;
use App\Models\Admin;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyAdminOfNewProduct implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(ProductListed $event): void
    {
        // Only notify if product approval is required
        $requiresApproval = \App\Models\SystemSetting::get('product_approval_required', false);

        if (!$requiresApproval) {
            return;
        }

        // Create notification for all super admins
        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // Send notification about new product pending approval
            // Implementation depends on your notification system
        }
    }
}
