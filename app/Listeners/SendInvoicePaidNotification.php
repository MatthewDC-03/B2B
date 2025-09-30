<?php

namespace App\Listeners;

use App\Events\InvoicePaid;
use App\Services\NotificationService;

class SendInvoicePaidNotification
{
    public function handle(InvoicePaid $event): void
    {
        $order = $event->order;
        $invoice = $event->invoice;

        $buyer = $order->buyer;
        $seller = $order->seller;

        if (!$buyer || !$seller) {
            return; // Not enough context to notify
        }

        $orderNo = $order->order_number ?? $order->id;
        $invoiceId = $invoice?->id;
        $invoiceNo = $invoice?->invoice_number;

        // Buyer notification
        NotificationService::create(
            $buyer->id,
            'order',
            'Invoice Paid',
            sprintf('Your payment for PO %s has been completed', $orderNo),
            [
                'order_id' => $order->id,
                'order_number' => $orderNo,
                'invoice_id' => $invoiceId,
                'invoice_number' => $invoiceNo,
                'seller_id' => $seller->id,
            ]
        );

        // Seller notification
        $buyerCompany = optional($buyer)->companyname
            ?? optional($buyer)->name
            ?? 'Company';

        NotificationService::create(
            $seller->id,
            'order',
            'Invoice Payment Received',
            sprintf('%s has paid PO %s', $buyerCompany, $orderNo),
            [
                'order_id' => $order->id,
                'order_number' => $orderNo,
                'invoice_id' => $invoiceId,
                'invoice_number' => $invoiceNo,
                'buyer_id' => $buyer->id,
            ]
        );
    }
}
