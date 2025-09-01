<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OtpController as ControllersOtpController;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\UserLoginRequest;
use App\Services\AdminAuthService;
use App\Services\UserAuthService;

class LoginController extends Controller
{

     // Protected properties for services
     protected AdminAuthService $adminAuthService;
     protected UserAuthService $userAuthService;

     // Inject services via constructor
    public function __construct(AdminAuthService $adminAuthService, UserAuthService $userAuthService)
    {
        $this->adminAuthService = $adminAuthService;
        $this->userAuthService = $userAuthService;
    }

    public function showLogin(Request $request)
    {
    // Check if user is logged in as admin
    if (Auth::guard('admin')->check()) {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    // Check if user is logged in as regular user
    if (Auth::guard('web')->check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return view('auth.login');
    }

    public function login(Request $request)
    {

        $request->validate([
            'login-type' => 'required|in:administrator,user',
        ]);

        $loginType = $request->input('login-type');

        if ($loginType === 'administrator') {
            // Admin login via service
            $validated = app(AdminLoginRequest::class)->validated();
            $response = $this->adminAuthService->login($validated);
        } else {
            // User login via service
            $validated = app(UserLoginRequest::class)->validated();
            $response = $this->userAuthService->login($validated);
        }
        
        // Handle response
    if ($response['success']) {
        return redirect($response['redirect']);
    } else {
        // Keep errors visible to frontend
        return back()
            ->withErrors($response['errors'])
            ->with('retry_after', $response['retry_after'] ?? null)
            ->withInput();
    }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
