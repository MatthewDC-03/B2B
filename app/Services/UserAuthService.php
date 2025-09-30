<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Http\Controllers\OtpController;
use App\Models\Log;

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

        RateLimiter::clear($key);
        request()->session()->regenerate();

        // Return success with redirect, based on role
        // We try to be resilient to different field names, e.g., role/user_type/type
        $role = null;
        if (isset($user->role)) { $role = $user->role; }

        $roleNorm = is_string($role) ? strtolower($role) : null;
        // Treat only 'buyer' as buyer; 'supplier' (and legacy 'seller') go to seller dashboard
        $isBuyer = ($roleNorm === 'buyer');

        $redirect = $isBuyer
            ? route('user.show', $user->id)
            : route('seller.dashboard', ['seller_id' => $user->id]);

        return [
            'success' => true,
            'redirect' => $redirect,
        ];
    }
}
