<?php

namespace App\Listeners;


use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Logout;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Schema;
use App\Models\User as AppUser;
use App\Models\Admin;

class LogLogout
{
    private static $processedLogouts = [];
    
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
        // Prevent duplicate execution
        $userId = $event->user->id ?? null;
        $userType = get_class($event->user);
        $key = $userType . '_' . $userId . '_' . time();
        
        if (isset(self::$processedLogouts[$key])) {
            \Log::warning('LogLogout: Duplicate call detected and prevented', [
                'user_type' => $userType,
                'user_id' => $userId
            ]);
            return;
        }
        
        self::$processedLogouts[$key] = true;
        
        // Check if this is an admin logout
        if ($event->user instanceof Admin) {
            // Admin logout
            LoggerService::log(
                'admin.logout',
                'Admin logged out.',
                $event->user->id,
                'admin',
                'web'
            );
            return;
        }

        // Regular user logout
        if ($event->user instanceof AppUser) {
            // Mark user offline immediately upon logout
            if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
                $event->user->forceFill([
                    'is_online' => false,
                    'last_seen_at' => now(),
                ])->save();
            }

            LoggerService::log(
                'logout',
                'User logged out.',
                $event->user->id,
                'user',
                'web'
            );
        }
    }
}
