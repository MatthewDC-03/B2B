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