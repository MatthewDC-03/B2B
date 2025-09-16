<?php

namespace App\Events;

use App\Models\orders;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced
{
    use Dispatchable, SerializesModels;

    public $order;

    public function __construct(orders $order)
    {
        $this->order = $order;
    }
}
