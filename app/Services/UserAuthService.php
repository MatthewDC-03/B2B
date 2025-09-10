<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Http\Controllers\OtpController;
use App\Models\logs;

class UserAuthService
{
    /**
     * Handle admin login.
     *
     * @param  array  $data
     * @return array
     */
    public function login(array $data): array
    {

        // Generate key for rate limiting
        $key = Str::lower($data['email']) . '|' . request()->ip();


        // Check for too many login attempts first
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return [
                'success' => false,
                'errors' => ['error' => 'Too many login attempts.'],
                'retry_after' => $seconds,
            ];
        }

        // Attempt login
        if (!Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'company_id' => $data['company_id'],
        ], $data['remember'] ?? false)) {
            RateLimiter::hit($key, 60);
            return [
                'success' => false,
                'errors' => ['error' => 'The email or password you entered is incorrect.'],
            ];
        }

        $user = Auth::user();

         // Check if user is activated
    if (!$user->is_activated) {
        OtpController::sendOtp($user);
        return [
            'success' => false,
            'errors' => ['error' => 'Your account is not activated. Check your email.'],
        ];
    }

        // Clear rate limiter and regenerate session
        logs::create([
            'user_id' => $user->id,
            'action' => 'user_login',
        ]);
        RateLimiter::clear($key);
        request()->session()->regenerate();

        // Return success with redirect
        return [
            'success' => true,
            'redirect' => route('user.show', $user->id),
        ];
    }
}
