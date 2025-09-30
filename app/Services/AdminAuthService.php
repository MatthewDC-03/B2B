<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminAuthService
{
    /**
     * Handle admin login.
     *
     * @param  array  $data
     * @return array
     */
    public function login(array $data): array
    {
        $key = Str::lower($data['email']) . '|' . request()->ip();

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

         // Attempt login
         if (Auth::guard('admin')->attempt($credentials)) {
            // Regenerate session for security
            // logs::create([
            //     'user_id' => null,
            //     'action' => 'admin_login',
            // ]);
            RateLimiter::clear($key);
            request()->session()->regenerate();

            return [
                'success' => true,
                'redirect' => route('dashboard.admin.page'),
            ];
        }

        // Login failed
        return [
            'success' => false,
            'errors' => ['error' => 'The credentials you entered do not match our records.']
        ];
    }
}
