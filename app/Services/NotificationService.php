<?php

namespace App\Services;

use App\Models\UserNotification;

class NotificationService
{
    public static function create(
        int $userId,
        string $type,
        string $title,
        string $message,
        array $data = []
    ) {
        // Idempotency guard: prevent accidental duplicates within a short window
        try {
            $recent = UserNotification::where('user_id', $userId)
                ->where('type', $type)
                ->where('message', $message)
                ->where('created_at', '>=', now()->subSeconds(5))
                ->latest('created_at')
                ->first();
            if ($recent) {
                return $recent;
            }
        } catch (\Throwable $e) {
            // fail open; still create the notification
        }

        return UserNotification::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => $data,
        ]);
    }

    public static function markAsRead(string $id): bool
    {
        $notification = UserNotification::find($id);

        if ($notification) {
            $notification->is_read = true;
            return $notification->save();
        }

        return false;
    }

    public static function getUnread(int $userId, int $limit = 10)
    {
        return UserNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function getAll(int $userId, int $limit = 20)
    {
        return UserNotification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
