<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\User as AppUser;
use App\Models\Admin;

class LogSuccessfulLogin
{
    private static $processedLogins = [];
    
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
        // Prevent duplicate execution for the same login event
        $userId = $event->user->id ?? null;
        $userType = get_class($event->user);
        $key = $userType . '_' . $userId . '_' . time();
        
        if (isset(self::$processedLogins[$key])) {
            \Log::warning('LogSuccessfulLogin: Duplicate call detected and prevented', [
                'user_type' => $userType,
                'user_id' => $userId,
                'key' => $key
            ]);
            return; // Skip duplicate
        }
        
        self::$processedLogins[$key] = true;
        
        // Debug: Log that this listener is being called
        \Log::info('LogSuccessfulLogin listener called', [
            'user_type' => $userType,
            'user_id' => $userId,
            'key' => $key
        ]);
        
        // Check if this is an admin login
        if ($event->user instanceof Admin) {
            // Admin login
            LoggerService::log(
                'admin.login',
                'Admin logged in via web.',
                $event->user->id,
                'admin',
                'web'
            );
            return;
        }

        // Regular user login
        if ($event->user instanceof AppUser) {
            // Mark user online immediately upon login
            if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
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
}
