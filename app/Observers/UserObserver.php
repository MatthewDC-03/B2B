<?php

namespace App\Observers;

use App\Models\User;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
         LoggerService::log(
            'create',
            'User '.$user->email.' (ID '.$user->id.') registered',
            $user->id,
            'user',
            'web'
        );
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
         LoggerService::log(
            'update',
            'User '.$user->email.' (ID '.$user->id.') updated',
            Auth::id() ?? $user->id,
            Auth::check() ? 'user' : 'system',
            'web'
        );
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        LoggerService::log(
            'delete',
            'User '.$user->email.' (ID '.$user->id.') deleted',
            Auth::id() ?? $user->id,
            Auth::check() ? 'user' : 'system',
            'web'
        );
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
