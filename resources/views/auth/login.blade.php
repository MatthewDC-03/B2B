@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
    <div class="w-full h-full flex justify-between items-center flex-col max-sm:gap-5">
        <div class="flex flex-col justify-center items-center gap-3 max-sm:gap-1" >
            <h2 class="text-colorBluePrimary text-4xl font-medium" >LOGO</h2>
            <p class="text-md text-center" >
                Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit quisque faucibus.
            </p>
        </div>

        <form action="/" method="post" class="flex flex-col w-full h-fit gap-10 max-sm:gap-11">
            @csrf
            <div class="w-full p-3 rounded-md text-base text-center text-red-950 bg-red-300" >
                Invalid email or password
            </div>
            <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="email" name="email" id="email" placeholder="Email" value="{{old('email')}}" required>
            <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="password" name="password" id="password" placeholder="Password" required>
            <button class="w-full bg-primaryBlue text-white text-lg py-2 rounded-md cursor-pointer" type="submit">Login</button>
            <div class="h-[2px] w-full bg-gray-600" ></div>
            <span class="w-full text-center">
                Don't have an account?
                <a class="text-colorBlueSecondary" href="/signup">Register now!</a>
            </span>
        </form>

    </div>
@endsection
