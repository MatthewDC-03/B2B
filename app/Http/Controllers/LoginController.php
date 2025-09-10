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
use App\Models\logs;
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

    public function showLogin()
{
    // If admin is logged in, redirect to admin dashboard
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.page');
    }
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
        logs::create([
            'user_id' => null,
            'action' => 'admin_login',
        ]);
        RateLimiter::clear($key);
        logs::create([
            'user_id' => $user->id,
            'action' => 'user_login',
        ]);
        RateLimiter::clear($key);
        $request->session()->regenerate();
        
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
        
        return redirect('/');
    }
}
