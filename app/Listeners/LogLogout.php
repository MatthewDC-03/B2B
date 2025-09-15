<?php

namespace App\Listeners;


use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Logout;
use App\Services\LoggerService;

class LogLogout
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
     public function handle(Logout $event)
    {
        LoggerService::log(
            'logout',
            'User logged out.',
            $event->user->id ?? null,
            'user',
            'web'
        );
    }
}
