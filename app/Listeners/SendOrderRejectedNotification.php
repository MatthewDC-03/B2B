<?php

namespace App\Listeners;

use App\Events\OrderRejected;
use App\Services\NotificationService;

class SendOrderRejectedNotification
{
    public function handle(OrderRejected $event)
    {
        $order = $event->order;
        $sellerCompany = optional($order->seller)->companyname
            ?? optional($order->seller)->name
            ?? 'Company';
        $orderNo = $order->order_number ?? $order->id;
        $displayMessage = sprintf('%s has rejected your PO %s', $sellerCompany, $orderNo);

        NotificationService::create(
            $order->buyer_id,
            'order',
            'Order Rejected',
            $displayMessage,
            [
                'order_id' => $order->id,
                'order_number' => $orderNo,
                'seller_id' => $order->seller_id,
            ]
        );
    }
}
