<?php

namespace App\Events;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InvoicePaid
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Order $order;
    public ?Invoice $invoice;

    public function __construct(Order $order, ?Invoice $invoice = null)
    {
        $this->order = $order;
        $this->invoice = $invoice;
    }
}
