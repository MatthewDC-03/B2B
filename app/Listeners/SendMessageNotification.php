<?php

namespace App\Listeners;

use App\Events\MessageSent;
use App\Services\NotificationService;

class SendMessageNotification
{
    public function handle(MessageSent $event): void
    {
        $msg = $event->message;
        $senderCompany = optional($msg->sender)->companyname
            ?? optional($msg->sender)->name
            ?? 'Company';
        $displayMessage = sprintf('%s has messaged you', $senderCompany);

        NotificationService::create(
            (int) $msg->receiver_id,
            'message',
            'New Message',
            $displayMessage,
            [
                'order_id' => (int) $msg->order_id,
                'sender_id' => (int) $msg->sender_id,
                'message_id' => (int) $msg->id,
                'excerpt' => mb_strimwidth((string) $msg->message, 0, 100, '…'),
            ]
        );
    }
}
