<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
</head>
<body>
    {{--TOP--}}
    <h1>B2B Title Placeholder</h1>

    <ul>
        <a href="/">Home</a>
        <a href="{{route('auth.loginform')}}">Sign-In</a>
        <a href="{{route('auth.signupform')}}">Sign-Up</a>
    </ul>
    {{--CONTENT--}}
    <div class="">
        @yield('content')
    </div>

    {{--BOTTOM--}}
    <h1>B2B Footer Placeholder</h1>
</body>
</html>
