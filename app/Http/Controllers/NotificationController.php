<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserNotification;

class NotificationController extends Controller
{
    // Show notifications in a Blade view
    public function showAll(Request $request, $id)
    {
        // Ensure user can only access their own notifications
        if ($request->user()->id != $id && !$request->user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $query = UserNotification::where('user_id', $id);
        // Optional type filter, e.g., ?type=message
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }
        $notifications = $query->orderBy('created_at', 'desc')->paginate(10); // ✅ paginated for better UX

        // Optional context to render within seller dashboard layout
        $context = $request->query('context');
        if ($context === 'seller') {
            return view('dashboard.user.seller.notifications', compact('notifications'));
        }

        return view('notifications.index', compact('notifications'));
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

        return back()->with('success', 'Notification marked as read.');
    }

    public function destroy(Request $request, $id, $notificationId)
{
    // Ensure user can only delete their own notifications
    if ($request->user()->id != $id && !$request->user()->is_admin) {
        abort(403, 'Unauthorized');
    }

    $notification = UserNotification::where('user_id', $id)
        ->where('id', $notificationId)
        ->firstOrFail();

    $notification->delete();

    return redirect()->route('notifications.index', ['id' => $id])
        ->with('success', 'Notification deleted successfully.');
}

    public function bulkDelete(Request $request, $id)
{
    // Ensure user can only delete their own notifications
    if ($request->user()->id != $id && !$request->user()->is_admin) {
        abort(403, 'Unauthorized');
    }

    $notificationIds = $request->input('notifications', []);

    if (!empty($notificationIds)) {
        UserNotification::where('user_id', $id)
            ->whereIn('id', $notificationIds)
            ->delete();

        return redirect()->route('notifications.index', ['id' => $id])
            ->with('success', 'Selected notifications deleted successfully.');
    }

    return redirect()->route('notifications.index', ['id' => $id])
        ->with('success', 'No notifications selected.');
}

}
