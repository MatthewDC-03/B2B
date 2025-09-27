<?php

namespace App\Listeners;


use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Logout;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Schema;
use App\Models\User as AppUser;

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
        // Mark user offline immediately upon logout
        if ($event->user instanceof AppUser) {
            if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
                $event->user->forceFill([
                    'is_online' => false,
                    'last_seen_at' => now(),
                ])->save();
            }
        }

        LoggerService::log(
            'logout',
            'User logged out.',
            $event->user instanceof AppUser ? $event->user->id : null,
            'user',
            'web'
        );
    }
}
