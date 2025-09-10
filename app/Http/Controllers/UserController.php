<?php

namespace App\Http\Controllers;

use App\Models\Products;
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
        $products = Products::with('images')->get();

        if($user->role === 'supplier') {
            $products = Products::where('seller_id', $user->id)->get();
            // return view('dashboard.user.seller.main', compact('user', 'products'));
            return view('dashboard.user.seller.test', compact('user', 'products'));

        }
            return view('dashboard.user.buyer.main', compact('user', 'products'));

    }
}
