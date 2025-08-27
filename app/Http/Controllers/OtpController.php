<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerifyMail;
use App\Models\User;
use App\Models\VerifyToken;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class OtpController extends Controller
{

    public function showVerifyAccount()
    {
        return view('auth.email-verify');
    }

    public static function sendOtp(User $user)
    {
        $otp = rand(100000, 999999);

        VerifyToken::create([
            'email'      => $user->email,
            'token'      => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        session(['getEmail' => $user->email, 'last_otp_sent' => time()]);
        Mail::to($user->email)->send(new VerifyMail($user->email, $otp));
    }

    public function resendOtp(Request $request)
    {
        $email = session('getEmail');
        if (!$email) {
            return redirect('/signup')->withErrors(['email' => 'No email in session.']);
        }

        $otp = rand(100000, 999999);

        VerifyToken::create([
            'email'      => $email,
            'token'      => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        $user = User::where('email', $email)->first();
        Mail::to($email)->send(new VerifyMail($email, $otp));
        session(['last_otp_sent' => time()]);

        return back()->with('otpSent', 'OTP sent successfully!');
    }

    /**
     * Show the OTP verification form (GET)
     */
    public function showVerifyForm()
    {
        $email = session('getEmail');
        if (!$email) {
            return redirect('/signup')->withErrors(['email' => 'No email in session.']);
        }

        return view('auth.verify', ['email' => $email]);
    }

    /**
     * Process OTP verification (POST)
     */
    public function processVerification(Request $request)
    {
        $request->validate([
            'token' => 'required|digits:6',
        ]);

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

        return back()->withErrors(['invalidOtp' => 'OTP invalid or expired.']);
    }
}
