<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use App\Services\LoggerService;

class LogSuccessfulLogin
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
     public function handle(Login $event)
    {
        // Mark user online immediately upon login
        if ($event->user) {
            $event->user->forceFill([
                'is_online' => true,
                'last_seen_at' => now(),
            ])->save();
        }

        LoggerService::log(
            'login',
            'User logged in via web.',
            $event->user->id,
            'user',
            'web'
        );
    }
}
