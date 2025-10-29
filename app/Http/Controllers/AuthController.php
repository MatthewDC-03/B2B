<?php

namespace App\Http\Controllers;

use App\Mail\VerifyMail;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VerifyToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;

/**
 * DEPRECATED: This controller is being phased out
 * 
 * - Signup logic → RegistrationController
 * - Login logic → LoginController  
 * - OTP logic → OtpController
 * 
 * Kept temporarily for backward compatibility only
 */
class AuthController extends Controller
{

#region Sign-Up
    //SHOW REGISTER FORM
    public function showSignup(){
        return view('auth.signup');
    }
    //REGISTER USER
public function handleSignup(Request $request)
{
    $request->validate([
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
        'industry' => 'required|string',
        'other_industry'=> 'nullable|string|max:255',
        'phone' => 'required|string|min:10|max:20|unique:users,phone',

    ]);

    $industry = $request->industry === 'Other'
        ? $request->other_industry
        : $request->industry;

    Log::info('Industry selected', ['industry' => $request->industry]);
    User::create([
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'companyname' => $request->companyname,
        'role' => $request->role,
        'industry' => $industry,
        'phone' => $request->phone,
    ]);

    Log::info('Industry value received', [
        'industry' => $request->industry,
    ]);
#endregion

#region Email-Verification
    /* EMAIL VERIFICATION OTP */
    $validToken = rand(100000, 999999); // generate 6 randomize digits
    VerifyToken::create([
        'token' => $validToken,
        'email' => $request->email,
        'expires_at' => now()->addMinutes(5), // OTP expires in 5 minutes
    ]);
    Mail::to($request->email)->send(new VerifyMail($request->email, $request->name, $validToken));
    session([
        'getEmail' => $request->email,
        'last_otp_sent' => time(), // Start 3-min cooldown immediately
    ]);
    return redirect('/verify-account') -> with('success', 'You have successfully registered!');
}

#endregion

#region Login - DEPRECATED
    // DEPRECATED: Use LoginController instead
    // This login method is no longer used - all authentication goes through LoginController
    // which uses AdminAuthService and UserAuthService
#endregion

#region Verify-Account
    public function showVerifyAccount(){
        return view('auth.email-verify');
    }

      public function verifyAccount(Request $request)
    {
        $tokenInput = $request->token;
        $get_token = VerifyToken::where('token', $tokenInput)
            ->where('expires_at', '>=', now())
            ->first();

        if ($get_token) {
            $user = User::where('email', $get_token->email)->first();
            $user->is_activated = 1;
            $user->save();
            $get_token->delete();
            session()->forget('getEmail');
            return redirect('/pending')->with('success', 'Account activated successfully!');
        }

        return redirect('/verify-account')->withErrors(['invalidOtp' => 'OTP invalid or expired.']);
    }

    public function useractivation(Request $request)
{
    $tokenInput = $request->token;

    // Find the token that matches and is not expired
    $get_token = VerifyToken::where('token', $tokenInput)
        ->where('expires_at', '>=', now()) // ensures token is still valid
        ->first();

    if ($get_token) {
        // Mark the token as activated (optional)
        $get_token->is_activated = 1;
        $get_token->save();

        // Activate the user
        $user = User::where('email', $get_token->email)->first();
        $user->is_activated = 1;
        $user->save();

        // Delete the token after use
        $get_token->delete();

        // Clear session
        session()->forget('getEmail');

        return redirect('/pending')->with('success', 'Your account has been activated successfully!');
    } else {
        return redirect('/verify-account')
            ->withErrors(['invalidOtp' => 'The verification token is invalid or has expired.']);
    }
}

#endregion

#region send-OTP
    public function sendOtp(User $user)
{
    // Generate 6-digit OTP
    $otp = rand(100000, 999999);

    // Store OTP in VerifyToken table with expiration
    VerifyToken::create([
        'email' => $user->email,
        'token' => $otp,
        'expires_at' => now()->addMinutes(5), // OTP expires in 5 minutes
    ]);

    // Store email and timestamp in session
    session(['getEmail' => $user->email]);
    session(['last_otp_sent' => time()]);

    // Send OTP email
    Mail::to($user->email)->send(new \App\Mail\VerifyMail($user->email, $user->name, $otp));
}


public function resendOtp(Request $request)
{
    $email = session('getEmail');

    if (!$email) {
        return redirect('/signup')->withErrors(['email' => 'No email found in session.']);
    }

    $cooldown = 180; // 3 minutes
    $lastSent = session('last_otp_sent');

    if ($lastSent && (time() - $lastSent) < $cooldown) {
        $remaining = $cooldown - (time() - $lastSent);
        return back()->withErrors(['otp' => "Please wait {$remaining} seconds before resending OTP."]);
    }

    // Generate new OTP
    $otp = rand(100000, 999999);

    // Store new OTP in database with expiration
    VerifyToken::create([
        'email' => $email,
        'token' => $otp,
        'expires_at' => now()->addMinutes(5), // OTP expires in 5 minutes
    ]);

    // Send OTP email
    $user = User::where('email', $email)->first();
    Mail::to($email)->send(new \App\Mail\VerifyMail($email, $user->name, $otp));

    // Update session timestamp
    session(['last_otp_sent' => time()]);
    session()->flash('otpSent', 'We’ve sent a verification code to your email. Please enter it below to verify your account');

    return back();
}

#endregion
}
