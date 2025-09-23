<?php

namespace App\Listeners;

use App\Events\OrderRejected;
use App\Services\NotificationService;

class SendOrderRejectedNotification
{
    public function handle(OrderRejected $event)
    {
        $order = $event->order;

        NotificationService::create(
            $order->buyer_id,
            'order',
            'Order Rejected',
            "Your order #{$order->id} has been rejected.",
            ['order_id' => $order->id]
        );
    }
}
