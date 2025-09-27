<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Schema;
use App\Models\User as AppUser;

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
        if ($event->user instanceof AppUser) {
            // Only update if columns exist on users table
            if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
                $event->user->forceFill([
                    'is_online' => true,
                    'last_seen_at' => now(),
                ])->save();
            }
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
