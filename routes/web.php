<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;


//AUTH-LOGIN
Route::get('/',[AuthController::class,'showLogin'])->name('auth.loginform');
Route::post('/',[AuthController::class,'login']);
//AUTH-SIGNUP
Route::get('/signup',[AuthController::class,'showSignup'])->name('auth.signupform');
Route::post('/signup',[AuthController::class,'handleSignup']);
//AUTH-LOGOUT

//DASHBOARD
Route::get('/dashboard',  function(){
    return 'Welcome to Dashboard';
}) -> middleware('auth');

// TEST
Route::get('/register', function(){
    return view('auth.register');
});