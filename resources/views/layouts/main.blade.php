<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $siteName ?? 'B2B Platform' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js', 'resources/js/Auth/forgot-password.js', 'resources/js/Api/address.js', 'resources/js/quantity.js','resources/js/comment.js','resources/js/cart.js'])
    @if(auth('web')->check())
    @vite('resources/js/inactivity.js')
    @endif
</head>

<body class="h-screen w-full m-0 p-0 bg-[#F1F5F9]">
    @yield('main-content')

    @stack('scripts')

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

</body>


</html>