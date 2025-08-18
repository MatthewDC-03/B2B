<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Storage;


//AUTH-LOGIN
Route::get('/',[AuthController::class,'showLogin'])->name('auth.loginform');
Route::post('/',[AuthController::class,'login']);
//AUTH-SIGNUP
Route::get('/signup',[AuthController::class,'showSignup'])->name('auth.signupform');
Route::post('/signup',[AuthController::class,'handleSignup']);
//AUTH-LOGOUT

// AUTH-EMAIL-VERRIFICATION
Route::get('/verify-account',[AuthController::class, 'verifyAccount'])->name('auth.verify');
Route::post('/verifying-account',[AuthController::class, 'useractivation'])->name('auth.verifyotp');
// AUTH-EMAIL-RESEND-OTP
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');

// AUTH-WAITING-FOR-APPROVAL
Route::get('/pending', function(){
    return view('auth.pending');
});

//EXISTING PHONE NUMBER ROUTE
// Route::post('/check-phone', function(\Illuminate\Http\Request $request){
//     $exists = \App\Models\User::where('phone', $request->phone)->exists();
//     return response()->json(['exists' => $exists]);
// });

//PLACEHOLDER-DASHBOARD-ADMIN

Route::get('/dashboard',  function(){


    if(auth()->user()->role==='admin'){
    return 'Welcome to Admin Dashboard';
    }elseif
    //PLACEHOLDER-DASHBOARD-BUYER
    (auth()->user()->role==='buyer'){
    return 'Welcome to Buyer Dashboard';
    }elseif
    //PLACEHOLDER-DASHBOARD-Supplier
    (auth()->user()->role==='supplier'){
    return 'Welcome to Supplier Dashboard';
    }else{
        return 'Authentication Error';
    }
}) -> middleware('auth');


//Google Drive Test
// Route::get('/test-drive', function () {
//     Storage::disk('google')->put('hello.txt', 'Hi Google Drive!');
//     return 'Uploaded to Google Drive!';
// });
