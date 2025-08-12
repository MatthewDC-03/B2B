<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
        'companyname' => 'required|string|max:255',
        'role' => 'required|in:buyer,supplier,both',
        'phone' => 'required|string|min:10|max:20|unique:users,phone',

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

        public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // both correct
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        // Check if the email exists
        $user = User::where('email', $credentials['email'])->first();

        if (!$user){
            // Email not found or wrong email
            return back()->withErrors(['email' => 'Invalid email or password']);
        }
        // Check if the password is correct
        if (!Hash::check($credentials['password'], $user->password)){
            return back()->withErrors(['password' => 'Invalid email or password']);
        }
        return redirect('/');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
