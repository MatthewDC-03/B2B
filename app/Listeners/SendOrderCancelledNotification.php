<?php

namespace App\Listeners;

use App\Events\OrderCancelled;
use App\Services\NotificationService;

class SendOrderCancelledNotification
{
    public function handle(OrderCancelled $event): void
    {
        $order = $event->order;
        $buyerCompany = optional($order->buyer)->companyname
            ?? optional($order->buyer)->name
            ?? 'Company';
        $orderNo = $order->order_number ?? $order->id;
        $displayMessage = sprintf('%s has cancelled PO %s', $buyerCompany, $orderNo);

        NotificationService::create(
            (int) $order->seller_id,
            'order',
            'Order Cancelled',
            $displayMessage,
            [
                'order_id' => (int) $order->id,
                'order_number' => $orderNo,
                'buyer_id' => (int) $order->buyer_id,
            ]
        );
    }
}
