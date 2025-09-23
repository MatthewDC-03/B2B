<?php

namespace App\Listeners;

use App\Events\MessageSent;
use App\Services\NotificationService;

class SendMessageNotification
{
    public function handle(MessageSent $event): void
    {
        $msg = $event->message;
        $excerpt = mb_strimwidth((string) $msg->message, 0, 100, '…');

        NotificationService::create(
            (int) $msg->receiver_id,
            'message',
            'New Message',
            $excerpt,
            [
                'order_id' => (int) $msg->order_id,
                'sender_id' => (int) $msg->sender_id,
                'message_id' => (int) $msg->id,
            ]
        );
    }
}
