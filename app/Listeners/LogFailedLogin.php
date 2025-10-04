<?php

namespace App\Listeners;


use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Failed;
use App\Services\LoggerService;
class LogFailedLogin
{
    private static $processedFailures = [];
    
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
    public function handle(Failed $event)
    {
        // Prevent duplicate execution
        $email = $event->credentials['email'] ?? 'unknown';
        $key = 'failed_' . $email . '_' . time();
        
        if (isset(self::$processedFailures[$key])) {
            \Log::warning('LogFailedLogin: Duplicate call detected and prevented', ['email' => $email]);
            return;
        }
        
        self::$processedFailures[$key] = true;
        
        LoggerService::log(
            'failed_login',
            'Failed login attempt for email: '.$event->credentials['email'],
            null,
            'user',
            'web'
        );
    }
}
