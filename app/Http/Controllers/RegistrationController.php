<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerifyMail;
use App\Models\User;
use App\Models\VerifyToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;


// class RegistrationController extends Controller
// {
//     public function showSignup()
//     {
//         return view('auth.signup');
//     }
//             //user registration
//     public function handleSignup(Request $request)
//     {       //validate user input
//         $request->validate([
//             'email' => 'required|email|max:255|Unique:users,email',
//             'password' => [
//                 'required',
//                 'confirmed',
//                 Password::min(8)->letters()->mixedCase()->numbers()->uncompromised(),
//             ],
//             'industry' => 'required|in:Manufacturing,Technology,Retail,Wholesale,Construction,Healthcare,Agriculture,Food and Beverage,Energy,Other',
//             'companyname' => 'required|string|max:255|min:2',
//             'role' => 'required|in:buyer,supplier,both',
//             'phone' => 'required|string|min:10|max:20',

//         ]);

//         Log::info('Email input: ', ['email' => $request->email]);
//             //create new user
//         $user = user::create([
//             'email' => $request->email,
//             'password' => hash::make($request->password),
//             'companyname' => $request->companyname,
//             'industry' => $request->industry,
//             'role' => $request->role,
//             'phone' => $request->phone,
//         ]);
//             //send verification OTP
//         $otp = rand(100000, 999999);
//         VerifyToken::create([
//             'token' => $otp,
//             'email' => $user->email,
//             'expires_at' => now()->addMinutes(5)
//         ]);
//             //send verification mail with attached OTP
//         Mail::to($user->email)->send(new VerifyMail($user->email, $otp));

//         session([
//             'getEmail' => $user->email,
//             'last_otp_sent' => time(),
//         ]);

//         return redirect('/verify-account')->with('success','You have succesfully registered!');
//     }
// }
