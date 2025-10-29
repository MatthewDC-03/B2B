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
     * Determine if events and listeners should be automatically discovered.
     *
     * Disabled to prevent double registration of listeners.
     * All listeners must be explicitly registered in the $listen array.
     *
     * @return bool
     */
    public function shouldDiscoverEvents(): bool
    {
        \Log::info('EventServiceProvider::shouldDiscoverEvents() called, returning false');
        return false;
    }
    
    /**
     * Get the events and handlers.
     *
     * @return array
     */
    public function listens()
    {
        \Log::info('EventServiceProvider::listens() called', ['listen' => $this->listen]);
        return $this->listen;
    }

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }
}
