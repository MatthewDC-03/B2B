<?php

namespace App\Services;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class LoggerService
{
    public static function log(
        string $action,
        string $description = null,
        $userId = null,
        string $actorType = 'user',
        string $source = 'web'
    ) {
        if (!$userId && Auth::check()) {
            $userId = Auth::id();
        }

        $userAgent = request()->header('User-Agent');
        $ip = request()->ip();

        Log::create([
            'user_id' => $userId,
            'actor_type' => $actorType,
            'actor_name' => $userId ? optional(Auth::user())->name : null,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'source' => $source,
        ]);
    }
}
