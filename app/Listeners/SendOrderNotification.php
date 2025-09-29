<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\NotificationService;

class SendOrderNotification
{
    public function handle(OrderPlaced $event)
    {
        $order = $event->order;

        $buyerCompany = optional($order->buyer)->companyname
            ?? optional($order->buyer)->name
            ?? 'Company';
        $orderNo = $order->order_number ?? $order->id;
        $displayMessage = sprintf('%s has placed PO %s', $buyerCompany, $orderNo);

        NotificationService::create(
            $order->seller_id,
            'order',
            'New Order Received',
            $displayMessage,
            [
                'order_id' => $order->id,
                'order_number' => $orderNo,
                'buyer_id' => $order->buyer_id,
            ]
        );
    }
}
