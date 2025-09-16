<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserNotification;

class NotificationController extends Controller
{
    // Get all notifications for a given user
    public function index(Request $request, $id)
    {
        // Ensure user can only access their own notifications
        if ($request->user()->id != $id && !$request->user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $notifications = UserNotification::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($notifications);
    }

    // Mark a notification as read for a given user
    public function markAsRead(Request $request, $id, $notificationId)
    {
        // Ensure user can only access their own notifications
        if ($request->user()->id != $id && !$request->user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $notification = UserNotification::where('user_id', $id)
            ->where('id', $notificationId)
            ->firstOrFail();

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
