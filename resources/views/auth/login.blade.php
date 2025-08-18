@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
        <form action="/" method="POST" class="w-full h-full flex flex-col gap-5">
            @csrf

            
            <x-input
            name="userID"
            type="text"
            id="userID"
            leftIcon="user"
            placeholder="ID"
            rightErrorIcon="wrong"
            rightCorrectIcon="correct"
            correctName="userIDLoginCorrect"
            wrongName="userIDLoginWrong"
            />
            
            <x-input
            name="email"
            type="email"
            id="signinEmail"
            leftIcon="mail"
            placeholder="Email"
            rightErrorIcon="wrong"
            rightCorrectIcon="correct"
            correctName="emailLoginCorrect"
            wrongName="emailLoginWrong"
            />
    
            <x-input
            name="password"
            type="password"
            id="signinPassword"
            leftIcon="locked"
            placeholder="Password"
            rightErrorIcon="wrong"
            rightCorrectIcon="correct"
            correctName="passwordLoginCorrect"
            wrongName="passwordLoginWrong"
            />
    
    
                @if(session('retry_after'))
                    <div class="" id="rate-limit-msg"
                        data-seconds="{{session('retry_after')}}"
                        class="text-red-500 text-sm mt-2">
                        Too many login attempts. Try again in {{session('retry_after')}} seconds
                    </div>
                @endif
                <button type="submit" class="w-full cursor-pointer h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity">
                    Login
                </button>
        </form>
@endsection
