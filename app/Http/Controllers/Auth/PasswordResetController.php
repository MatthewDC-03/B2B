<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    public function showForgotForm(){
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request){

        // Validate Email
         $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // Find user
        $user = User::where('email', $request->email)->first();

        // Generate token
        $token = Str::random(64);

        // Store token in password_resets table
        DB::table('password_resets')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => $token,
                'created_at' => now(),
            ]
        );

         Mail::send('emails.password-reset', ['token' => $token, 'user' => $user], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Reset Your Password');
        });

         return back()->with('status', 'We have emailed your password reset link!');


    }

    public function showResetForm(Request $request){
        return view('auth.reset-password', [
        'token' => $request->token,
        'email' => $request->email,
    ]);
    }

    public function resetPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
        'token' => 'required',
    ]);

    // Check if token is valid
    $reset = DB::table('password_resets')
        ->where('email', $request->email)
        ->where('token', $request->token)
        ->first();

    if (!$reset) {
        return back()->withErrors(['email' => 'Invalid or expired token.']);
    }

    // Update user password
    User::where('email', $request->email)->update([
        'password' => bcrypt($request->password),
    ]);

    // Delete reset token
    DB::table('password_resets')->where('email', $request->email)->delete();

    return redirect('/')->with('status', 'Password has been reset successfully!');
}
}
