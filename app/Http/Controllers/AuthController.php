<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;


class AuthController extends Controller
{
    //SHOW REGISTER FORM
    public function showSignup(){
        return view('auth.signup');
    }
    //REGISTER USER
public function handleSignup(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|min:5',
        'email' => 'required|email|max:255|unique:users,email',
          'password' => [
        'required',
        'confirmed',
        Password::min(8)
            ->letters()     // must have letters
            ->mixedCase()   // must have upper + lowercase
            ->numbers()     // must have a number
            ->uncompromised(), // not in known breached pw list
    ],
        'companyname' => 'required|string|max:255|min:2',
        'role' => 'required|in:buyer,supplier,both',
        'phone' => 'required|string|min:10|max:20',

    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'companyname' => $request->companyname,
        'role' => $request->role,
        'phone' => $request->phone,
    ]);
    return redirect('/') -> with('success', 'You have successfully registered!');
}


    //SHOW LOGIN FORM
    public function showLogin(){
        return view('auth.login');
    }

        public function login(Request $request) {
    // Validate input
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $key = Str::lower($request->input('email')) . '|' . $request->ip();

    // Check rate limit
    if (RateLimiter::tooManyAttempts($key, 3)) {
        $seconds = RateLimiter::availableIn($key);
        return back()->withErrors([
            'email' => ""
        ])->with('retry_after', $seconds);
    }

    // Check if the email exists
    $user = User::where('email', $credentials['email'])->first();
    if (!$user) {
        RateLimiter::hit($key, 60);
        return back()->withErrors(['email' => 'The email is not registered.']);
    }

    // Check if the password is correct
    if (!Hash::check($credentials['password'], $user->password)) {
        RateLimiter::hit($key, 60);
        return back()->withErrors(['password' => 'The password is incorrect.']);
    }


    // Try to authenticate
    if (!Auth::attempt($credentials, $request->filled('remember'))) {
        RateLimiter::hit($key, 60);
        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    // Successful login
    RateLimiter::clear($key);
    $request->session()->regenerate();

    return redirect('/dashboard');
}



    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
