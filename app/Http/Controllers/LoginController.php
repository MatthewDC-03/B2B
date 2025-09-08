<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\OtpController as ControllersOtpController;
use App\Models\logs;

class LoginController extends Controller
{
    public function showLogin()
{
    // If admin is logged in, redirect to admin dashboard
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.page');
    }

    // If user is logged in, redirect to user dashboard
    if (Auth::guard('web')->check()) {
        $user = Auth::guard('web')->user();
        return redirect()->route('user.show', $user->id);
    }

    // Prevent browser from caching the login page
    return response()
        ->view('auth.login')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

}

public function login(Request $request)
{
    $loginType = $request->input('login-type'); // "administrator" or "user"

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $key = Str::lower($request->input('email')) . '|' . $request->ip();

    if (RateLimiter::tooManyAttempts($key, 3)) {
        $seconds = RateLimiter::availableIn($key);
        return back()->withErrors(['email' => 'Too many login attempts.'])->with('retry_after', $seconds);
    }

    if ($loginType === 'administrator') {
        if (!Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withErrors(['email' => 'Invalid email or password.']);
        }
        logs::create([
            'user_id' => null,
            'action' => 'admin_login',
        ]);
        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->route('admin.page');
    } else {
        if (!Auth::attempt($credentials, $request->filled('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withErrors(['email' => 'Invalid email or password.']);
        }
        $user = Auth::user();
        if (!$user->is_activated) {
            $remaining = 0;
            OtpController::sendOtp($user);
            return back()->withErrors([
                'emailNotActivated' => "Your account is not activated. Wait {$remaining} seconds or check your email."
            ]);
        }
        logs::create([
            'user_id' => $user->id,
            'action' => 'user_login',
        ]);
        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->route('user.show', $user->id);
    }
}

    public function logout(Request $request)
    {
        // For user logout
        if (Auth::guard('web')->check()) {
            logs::create([
                'user_id' => Auth::id(),
                'action' => 'user_logout',
            ]);
        }

        // For admin logout
        if (Auth::guard('admin')->check()) {
            logs::create([
                'user_id' => null,
                'action' => 'admin_logout',
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
