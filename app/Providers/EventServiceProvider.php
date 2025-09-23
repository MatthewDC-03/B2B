<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;
class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    protected $listen = [
    Login::class => [ \App\Listeners\LogSuccessfulLogin::class ],
    Logout::class => [ \App\Listeners\LogLogout::class ],
    Failed::class => [ \App\Listeners\LogFailedLogin::class ],
        //  Order Placed Event Listener
     \App\Events\OrderPlaced::class 
     => [\App\Listeners\SendOrderNotification::class,],
     // Order Accepted -> notify buyer
     \App\Events\OrderAccepted::class
     => [\App\Listeners\SendOrderAcceptedNotification::class,],
     // Order Rejected -> notify buyer
     \App\Events\OrderRejected::class
     => [\App\Listeners\SendOrderRejectedNotification::class,],
     // Message Sent -> notify receiver
     \App\Events\MessageSent::class
     => [\App\Listeners\SendMessageNotification::class,],
    ];

    
}
