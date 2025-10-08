<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\UserNotification;
use App\Models\Admin;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyAdminOfNewUser implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        // Create notification for all super admins
        $admins = Admin::where('role', 'super_admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            // You can create a notification record or send email
            // For now, we'll use the existing user_notifications table
            // In production, you might want a separate admin_notifications table
        }
    }
}
