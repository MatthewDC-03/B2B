<?php

namespace App\Listeners;

use App\Events\OrderAccepted;
use App\Services\NotificationService;

class SendOrderAcceptedNotification
{
    public function handle(OrderAccepted $event)
    {
        $order = $event->order;
        $sellerCompany = optional($order->seller)->companyname
            ?? optional($order->seller)->name
            ?? 'Company';
        $orderNo = $order->order_number ?? $order->id;
        $displayMessage = sprintf('%s has accepted your PO %s', $sellerCompany, $orderNo);

        NotificationService::create(
            $order->buyer_id,
            'order',
            'Order Accepted',
            $displayMessage,
            [
                'order_id' => $order->id,
                'order_number' => $orderNo,
                'seller_id' => $order->seller_id,
            ]
        );
    }
}
