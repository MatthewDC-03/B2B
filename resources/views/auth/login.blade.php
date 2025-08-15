@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
    <div class="w-full h-full flex justify-around items-center flex-col max-sm:gap-5">
        <div class="flex flex-col justify-center items-center gap-3 max-sm:gap-1 md:gap-1 lg:gap-3" >
            <h2 class="text-colorBluePrimary text-4xl font-medium md:text-3xl lg:text-4xl" >LOGO</h2>
            <p class="text-md text-center md:text-sm lg:text-lg" >
                Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit quisque faucibus.
            </p>
        </div>

        <form action="/" method="post" class="flex flex-col w-full h-fit gap-10 max-sm:gap-11 md:gap-3 lg:gap-10">
            @csrf


            <x-input
            type="email"
            name="email"
            placeholder="Email"
            required
            />



            <x-input
            type="password"
            name="password"
            placeholder="Password"
            required
            />
            @error('email')
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
            @enderror
              @error('password')
              <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
            @enderror

            @if(session('retry_after'))
                <div class="" id="rate-limit-msg"
                    data-seconds="{{session('retry_after')}}"
                    class="text-red-500 text-sm mt-2">
                    Too many login attempts. Try again in {{session('retry_after')}} seconds
                </div>
            @endif
            <x-button
            type="submit"
            placeholder="Login"
            />
            <div class="h-[2px] w-full bg-gray-600" ></div>
            <span class="w-full text-center md:text-sm lg:text-base">
                Don't have an account?
                <a class="text-colorBlueSecondary" href="/signup">Register now!</a>
            </span>
        </form>

    </div>
@endsection
