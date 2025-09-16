<?php

namespace App\Observers;


use App\Models\Products;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Auth;
class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Products $product): void
    {
           LoggerService::log(
            'product_created',
            'Product '.$product->name.' (ID '.$product->id.') was created',
            Auth::id(),
            Auth::check() ? 'user' : 'system',
            'web'
        );
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Products $product): void
    {
         LoggerService::log(
            'product_updated',
            'Product '.$product->name.' (ID '.$product->id.') was updated',
            Auth::id(),
            Auth::check() ? 'user' : 'system',
            'web'
        );
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Products $product): void
    {
         LoggerService::log(
            'product_deleted',
            'Product '.$product->name.' (ID '.$product->id.') was deleted',
            Auth::id(),
            Auth::check() ? 'user' : 'system',
            'web'
        );
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Products $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Products $product): void
    {
        //
    }
}
