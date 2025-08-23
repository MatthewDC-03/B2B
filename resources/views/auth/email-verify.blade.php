@extends('layouts.auth-main')

@section('title', 'Sign-In')

@section('content')
@php

    use Illuminate\Support\Facades\Auth;

    // Check if user is not logged in

    $cooldown = 180; // seconds
    $lastSent = session('last_otp_sent');
    $remaining = $lastSent ? max(0, $cooldown - (time() - $lastSent)) : 0;
@endphp

<div class="w-full flex flex-col justify-center items-center gap-5" >
    <form id="otp-form" action="/verifying-account" method="POST" class=" text-gray-500 w-full text-left text-sm rounded-lg transition-all">
        @csrf
        <h2 class="text-4xl font-semibold mb-4 text-center text-indigo-700">Email Verification</h2>
        <p>Please enter the authentication code to continue.</p>
        <p class="text-gray-500/60 mb-4">The authentication code has been sent to your email: <span class="text-indigo-400">{{ session('getEmail') }}</span></p>
        
        <div class="w-full flex flex-col justify-center items-center gap-3" >
            @error('invalidOtp')
            <div class="w-full bg-red-300 text-red-800 border-red-800 border rounded-lg text-center text-base py-2" >{{$message}}</div>
            @enderror
            @if (session('otpSent'))
            <div id="otp-message" class="bg-green-100 text-green-800 border border-green-400 px-4 py-2 rounded mb-4">
                {{ session('otpSent') }}
            </div>
            @endif
        <div class="w-full flex items-center justify-between mb-6">
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
            <input class="otp-input @error('invalidOtp') border-red-400 @else text-indigo-500 @enderror w-14 h-14 border-2 not-placeholder-shown:border-indigo-500/60 border-gray-300 outline-none rounded text-center text-xl focus:border-indigo-500/60 transition duration-300" type="text" maxlength="1" placeholder="-" required>
        </div>
        </div>
    
        <!-- Hidden field for backend -->
        <input type="hidden" name="token" id="otp-value">
    
        <button type="submit" class="w-full my-1 bg-indigo-500 cursor-pointer py-2.5 rounded text-white active:scale-95 transition">Verify</button>
    </form>
    <a href="/" class="w-full h-fit flex gap-5 items-center justify-center" >
        <span class="">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#615fff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="#615fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
        </span>
        <h1 class="text-lg font-semibold text-indigo-500">
            Back to log in
        </h1>
    </a>
    <form action="{{ route('resend.otp') }}" method="POST">
        @csrf
        <span class="text-sm text-gray-500/60" >Didn’t receive the code?</span>
        <button id="resendBtn" type="submit" class="text-indigo-500 text-sm cursor-pointer underline" @if($remaining > 0) disabled @endif>
            <span id="countdown">@if($remaining > 0){{ $remaining }}@endif</span>
        </button>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll(".otp-input");
        const hiddenInput = document.getElementById("otp-value");
        const form = document.getElementById("otp-form");

        inputs.forEach((input, index) => {
            input.addEventListener("input", (e) => {
                if (e.inputType === "insertText" && e.target.value !== "") {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
            });

            input.addEventListener("keydown", (e) => {
                if (e.key === "Backspace" && !e.target.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener("paste", (e) => {
                e.preventDefault();
                const data = e.clipboardData.getData("text").trim();
                if (/^\d{6}$/.test(data)) {
                    inputs.forEach((input, i) => {
                        input.value = data[i] || "";
                    });
                    inputs[inputs.length - 1].focus();
                }
            });
        });

        // Before form submit, join inputs into hidden field
        form.addEventListener("submit", () => {
            let otp = "";
            inputs.forEach(input => otp += input.value);
            hiddenInput.value = otp; // 👈 backend gets full 6-digit token here
        });
    });

    let cooldown = {{ $remaining }};
    const btn = document.getElementById('resendBtn');
    const countdown = document.getElementById('countdown');

    if (cooldown > 0) {
        const timer = setInterval(() => {
            cooldown--;
            countdown.textContent = `Please wait ${cooldown}s to resend OTP`;
            resendBtn.style.color = "#364153"
            
            if (cooldown <= 0) {
                clearInterval(timer);
                btn.removeAttribute('disabled');
                resendBtn.style.color = "blue"
                countdown.textContent = '';
                btn.textContent = "Resend OTP"
            }
        }, 1000);
        
    }
    else{
                btn.textContent = "Resend OTP"
    }

    document.addEventListener("DOMContentLoaded", function () {
        const otpMsg = document.getElementById('otp-message');
        if (otpMsg) {
            setTimeout(() => {
                otpMsg.style.display = 'none';
            }, 5000); // hide after 5 seconds
        }
    });
</script>
@endsection