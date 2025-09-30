<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Auth events (optional)
        Login::class => [ \App\Listeners\LogSuccessfulLogin::class ],
        Logout::class => [ \App\Listeners\LogLogout::class ],
        Failed::class => [ \App\Listeners\LogFailedLogin::class ],

        // Domain events
        \App\Events\OrderPlaced::class   => [ \App\Listeners\SendOrderNotification::class ],
        \App\Events\OrderAccepted::class => [ \App\Listeners\SendOrderAcceptedNotification::class ],
        \App\Events\OrderRejected::class => [ \App\Listeners\SendOrderRejectedNotification::class ],
        \App\Events\OrderCancelled::class => [ \App\Listeners\SendOrderCancelledNotification::class ],
        \App\Events\MessageSent::class   => [ \App\Listeners\SendMessageNotification::class ],
        \App\Events\InvoicePaid::class   => [ \App\Listeners\SendInvoicePaidNotification::class ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }
}
