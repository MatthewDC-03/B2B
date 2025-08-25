<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\OtpController as ControllersOtpController;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $key = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => 'Too many login attempts.'])->with('retry_after', $seconds);
        }

        if (!Auth::attempt($credentials, $request->filled('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withErrors(['email' => 'Invalid email or password.']);
        }

        $user = Auth::user();

        // Check activation
        if (!$user->is_activated) {
            $remaining = 0; // you could calculate cooldown
            OtpController::sendOtp($user);
            return back()->withErrors([
                'emailNotActivated' => "Your account is not activated. Wait {$remaining} seconds or check your email."
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->route('user.show', $user->id);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
