@extends('layouts.auth-main')

@section('content')
    <div class="w-full h-full" >
        <div class="w-full flex-col justify-center items-center" >
            <h1 class=" font-bold text-center text-2xl text-indigo-500" >Forgot your password?</h1>
            <p class=" text-gray-600 mt-3" >No worries! Just enter your registered email address and we’ll send you a link to reset your password.</p>
        </div>
        <form action="{{ route('password.update') }}" method="POST" class="w-full h-full flex flex-col gap-10 justify-center items-center">
    @csrf

    <!-- Keep token & email from reset link -->
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <x-input
        type="password"
        name="password"
        id="passwordResetpassword"
        placeholder="Password"
        leftIcon="locked"
        rightErrorIcon="wrong"
        rightCorrectIcon="correct"
        correctName="passwordResetCorrect"
        wrongName="passwordResetWrong"
    />

    <x-input
        type="password"
        name="password_confirmation"
        id="confirmPasswordReset"
        placeholder="Confirm password"
        leftIcon="locked"
        rightErrorIcon="wrong"
        rightCorrectIcon="correct"
        correctName="confirmPasswordCorrectReset"
        wrongName="confirmPasswordWrongReset"
    />

    <button type="submit" class="w-full cursor-pointer h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity">
        Submit
    </button>
</form>

    </div>
@endsection