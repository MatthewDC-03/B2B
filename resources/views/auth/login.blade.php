@extends('layouts.auth-main')

@section('content')
        <form action="{{ route('login.attempt') }}" method="POST" class="w-full h-full flex flex-col gap-5">
            @csrf

            @error('emailNotActivated')
            <div class="w-full bg-yellow-200 text-yellow-800 border-yellow-800 border rounded-lg text-center text-base p-2" >{{$message}} <a class=" underline text-indigo-500 " href="/verify-account">Verify.</a></div>
            @enderror
            @error('password')
            <div class="w-full bg-red-300 text-red-800 border-red-800 border rounded-lg text-center text-base py-2" >{{$message}}</div>
            @enderror
            @error('error')
            <div class="w-full bg-red-300 text-red-800 border-red-800 border rounded-lg text-center text-base py-2" >{{$message}}</div>
            @enderror
            @error('notApproved')
            <div class="w-full bg-yellow-200 text-yellow-800 border-yellow-80 border rounded-lg text-center text-base py-2" >{{$message}}</div>
            @enderror

            @error('sessiontimeoutinactivity')
            <div class="w-full bg-yellow-200 text-yellow-800 border-yellow-80 border rounded-lg text-center text-base py-2" >{{$message}}</div>
            @enderror
            @if($errors->has('session'))
                <div class="mb-4 p-3 text-sm text-yellow-800 bg-yellow-100 border border-yellow-300 rounded">
                    {{ $errors->first('session') }}
                </div>
            @endif



<div class="w-full">
    <select name="login-type" id="login-type" class="w-full h-11 px-4 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        <option value="administrator" {{ session('login_type', 'administrator') === 'administrator' ? 'selected' : '' }}>Administrator</option>
        <option value="user" {{ session('login_type') === 'user' ? 'selected' : '' }}>User</option>
    </select>
</div>
            <div class="" id="userIDField">
            <x-input
            name="company_id"
            type="text"
            id="company_id"
            leftIcon="user"
            placeholder="Company ID"
            rightErrorIcon="wrong"
            rightCorrectIcon="correct"
            correctName="companyIDLoginCorrect"
            wrongName="companyIDLoginWrong"
            />
            </div>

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
                    @php
                        \Log::info('Request data:', $request->all());
                        \Log::info('Validation passed');
                    @endphp
                @endif
                <button type="submit" class="w-full cursor-pointer h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity">
                    Login
                </button>
        </form>

              <script>

            window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                 window.location.reload();
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                const roleSelect = document.getElementById('login-type');
                const userIDField = document.getElementById('userIDField');

                // Initial check
                toggleUserIDField();

                // Add change event listener
                roleSelect.addEventListener('change', toggleUserIDField);

                function toggleUserIDField() {
                    if (roleSelect.value === 'administrator') {
                        userIDField.style.display = 'none';
                    } else {
                        userIDField.style.display = 'block';
                    }
                }
            });
        </script>
@endsection
