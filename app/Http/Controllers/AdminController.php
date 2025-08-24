<?php

namespace App\Http\Controllers;

use App\Mail\ApprovedMail;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    public function adminpage()
    {
        $users = User::where('is_activated', true)->get();
        return view('dashboard.admin.userTable', compact('users'));
    }


    public function adminUserTable(){
        $users = User::where('is_activated', true)
                 ->orderBy('created_at', 'desc') // newest first
                 ->get();
        return view('dashboard.admin.userTable', compact('users'));
    }

    public function approveUser($id)
{
    $user = User::findOrFail($id);
    $user->is_approved  = true; // make sure your users table has 'approved' column
    Mail::to($user->email)->send(new ApprovedMail($user->email));
    $user->save();

    return back()->with('success', 'User approved successfully.');
}

public function disapproveUser($id)
{
    $user = User::findOrFail($id);
    $user->is_approved  = false;
    $user->save();

    return back()->with('success', 'User disapproved successfully.');
}

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'login-type' => 'required|in:administrator'  // Changed from 'role' to 'login-type'
    ]);

    if (Auth::guard('admin')->attempt([
        'email' => $request->email,
        'password' => $request->password
    ])) {
        $request->session()->regenerate();
        return redirect()->route('admin.page');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->except('password'));
}
}
