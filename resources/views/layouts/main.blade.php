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

<body class="relative h-full w-full m-0 p-0 box-border flex justify-center items-center lg:bg-blue-400 lg:h-screen">
    <div
        class="w-full h-full z-1 bg-white flex flex-col justify-center p-2 lg:flex-row lg:w-4/6 lg:h-11/12 lg:rounded-2xl">
        <div
            class="w-full min-h-[350px] h-full rounded-xl bg-[url('/public/svg/dummy-image.svg')] md:self-start bg-no-repeat bg-center bg-cover hidden md:block lg:h-full">
        </div>
        <div class="min-h-fit gap-5 w-full p-2 py-8 flex flex-col justify-around items-center md:h-auto">
            <div class="flex flex-col gap-3 justify-center items-center">
                <h2 class="text-colorBluePrimary text-5xl text-bold lg:text-4xl">LOGO</h2>
                <p class="text-md text-justify lg:text-sm">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit
                    quisque faucibus.
                </p>
            </div>

            <div class="w-full flex flex-col gap-5">
                @yield('content')

                <div class="w-full flex flex-col justify-center items-center gap-4">
                    <div class="h-[2px] w-full bg-gray-600"></div>
                    <span class="w-full text-center text-md lg:text-sm">
                        {{ request()->is('signup') ? 'Already have an account?' : "Don't have an account?" }}
                        <a class="text-colorBlueSecondary" href="{{ request()->is('signup') ? '/' : '/signup' }}">
                            {{ request()->is('signup') ? 'Login now!' : 'Register now!' }}
                        </a>
                    </span>
                </div>
            </div>

        </div>
    </div>
    </div>
    <img class="max-sm:hidden absolute left-0 bottom-0 z-0 hidden lg:block" src="/svg/package.svg" alt=""
        srcset="">
    <img class=" max-sm:hidden absolute right-0 top-0 z-0 hidden lg:block" src="/svg/bag.svg" alt=""
        srcset="">
</body>

</html>