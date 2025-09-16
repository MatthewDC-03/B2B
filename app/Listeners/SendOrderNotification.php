<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\NotificationService;

class SendOrderNotification
{
    public function handle(OrderPlaced $event)
    {
        $order = $event->order;

        NotificationService::create(
            $order->seller_id,
            'order',
            'New Order Received',
            "Order #{$order->id} was placed by {$order->buyer->company_name}.",
            ['order_id' => $order->id]
        );
    }
}
