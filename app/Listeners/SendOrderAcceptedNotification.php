<?php

namespace App\Listeners;

use App\Events\OrderAccepted;
use App\Services\NotificationService;

class SendOrderAcceptedNotification
{
    public function handle(OrderAccepted $event)
    {
        $order = $event->order;

        NotificationService::create(
            $order->buyer_id,
            'order',
            'Order Accepted',
            "Your order #{$order->id} has been accepted.",
            ['order_id' => $order->id]
        );
    }
}
