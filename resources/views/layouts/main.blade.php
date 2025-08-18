<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js'])
</head>

<body class="h-screen w-full m-0 p-0">
    <div class="flex mt-10 h-full w-full md:mt-0">
        <div class="w-full hidden shadow-[6px_0_10px_-2px_rgba(0,0,0,0.3)] md:inline-block ">
            <img class="h-screen w-full object-cover"
               src="{{ asset('images/b2b.jpg') }}"
                alt="leftSideImage">
        </div>

        <div class="w-full h-full flex flex-col items-center justify-center">
            <div class="xl:w-3/4 p-5 w-full flex flex-col items-center justify-cente gap-5">
                <div class="flex flex-col justify-center items-center">
                    <h2 class="text-4xl text-gray-900 font-medium">

                        @if(request()->is('signup'))
                            Sign Up
                        @elseif(request()->is('/'))
                            Sign In
                        @endif

                    </h2>
                    <p class="text-sm text-gray-500/90 mt-3">
                    @if(request()->is('signup'))
                        Join us today! Fill in your information to sign up and start using your account..
                    @elseif(request()->is('/'))
                        Glad to see you again! Sign in to continue where you left off.
                    @endif
                    </p>
                </div>
                <div class="w-full h-full flex flex-col gap-5">

                    @yield('content')
                    
                    @if(request()->is('/'))
                    <div class="w-full flex items-center justify-between text-gray-500/80">
                        <div class="flex items-center gap-2">
                            <input class="h-5" type="checkbox" id="checkbox">
                            <label class="text-sm" for="checkbox">Remember me</label>
                        </div>
                        <a class="text-sm underline" href="#">Forgot password?</a>
                    </div>
                    @endif

                    @if(request()->is('signup') || request()->is('/'))
                        <p class="w-full text-center text-gray-500/90 text-sm">{{request()->is('signup') ? 'Already have an account?' : 'Don’t have an account?'}} <a class="text-indigo-500 hover:underline"
                            href="{{ request()->is('signup') ? '/' : 'signup' }}">
                            {{ request()->is('signup') ? 'Login' : 'Register now!' }}
                        </a>
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>

</html>
