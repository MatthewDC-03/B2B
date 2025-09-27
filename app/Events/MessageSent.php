<?php

namespace App\Events;

use App\Models\OrderMessage;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent
{
    use Dispatchable, SerializesModels;

    public OrderMessage $message;

    public function __construct(OrderMessage $message)
    {
        $this->message = $message;
    }
}
