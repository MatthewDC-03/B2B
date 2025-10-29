<?php

namespace App\Events;

use App\Models\Products;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductListed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Products $product;

    /**
     * Create a new event instance.
     */
    public function __construct(Products $product)
    {
        $this->product = $product;
    }
}
