@extends('layouts.auth-main')

@section('content')
    <div class="w-full h-full" >
        <div class="w-full flex-col justify-center items-center" >
            <h1 class=" font-bold text-center text-2xl text-indigo-500" >Forgot your password?</h1>
            <p class=" text-gray-600 mt-3" >No worries! Just enter your registered email address and we’ll send you a link to reset your password.</p>
        </div>
        <form action="{{route('forgot-password.send')}}" method="POST" class="w-full h-full flex flex-col gap-10 justify-center items-center" >
        @csrf
            <x-input
            name="email"
            type="email"
            id="forgotPasswordEmail"
            leftIcon="mail"
            placeholder="Email"
            rightErrorIcon="wrong"
            rightCorrectIcon="correct"
            correctName="emailForgotPasswordCorrect"
            wrongName="emailForgotPasswordWrong"
            />
        <button type="submit" class="w-full cursor-pointer h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity">
                    Submit
        </button>
        <a href="/" class="w-full h-fit flex gap-5 items-center justify-center" >
        <span class="">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#615fff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="#615fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
        </span>
        <h1 class="text-lg font-semibold text-indigo-500">
            Back to log in
        </h1>
    </a>
    </form>
    </div>
@endsection