<!DOCTYPE html>
<html class="h-[100vh]" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope&display=swap" rel="stylesheet" />
      @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js'])


</head>
    <body class="relative h-full flex justify-center items-center w-full bg-secondaryBlue" >
        <div class="h-3/4 w-4/6 z-1 bg-white rounded-2xl shadow-2xl p-2 flex gap-2 max-sm:p-1 max-sm:rounded-none max-sm:h-full max-sm:w-full max-sm:flex-col max-sm:py-6 md:w-11/12 lg:w-5/6 lg:h-5/6" >
            <div class=" h-full w-11/12 rounded-xl bg-[url('/public/svg/dummy-image.svg')] bg-no-repeat bg-center bg-cover max-sm:w-full max-sm:hidden" ></div>
            <div class="h-full w-12/12 p-2 py-8 max-sm:py-2 md:py-3" >
            @yield('content')
            </div>
        </div>
        <img class="max-sm:hidden left-0 bottom-0 absolute z-0" src="/svg/package.svg" alt="" srcset="">
        <img class=" max-sm:hidden right-0 top-0 absolute z-0" src="/svg/bag.svg" alt="" srcset="">

    </body>
</html>



