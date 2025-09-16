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
