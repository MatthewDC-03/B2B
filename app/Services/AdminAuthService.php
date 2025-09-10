<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

         // Attempt login
         if (Auth::guard('admin')->attempt($credentials)) {
            // Regenerate session for security
            session()->regenerate();

            return [
                'success' => true,
                'redirect' => route('admin.page'),
            ];
        }

        // Login failed
        return [
            'success' => false,
            'errors' => ['error' => 'The credentials you entered do not match our records.']
        ];
    }
}
