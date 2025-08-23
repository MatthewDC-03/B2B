<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show($id)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect('/')->withErrors(['login' => 'You must login first.']);
        }

        // Make sure the logged-in user is accessing only their own profile
        if (Auth::id() != $id) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);

        if($user->role === 'supplier') {
            return view('dashboard.user.seller.main', compact('user'));
        }
        else{
            return view('dashboard.user.buyer.main', compact('user'));
        }

        return view('dashboard.user.user-main', compact('user'));
    }
}
