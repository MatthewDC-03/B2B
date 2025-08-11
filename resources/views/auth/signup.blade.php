@extends('layouts.main')

@section('title', 'SignUp')

@section('content')
        <div class="w-full h-full flex justify-between items-center flex-col max-sm:gap-5">
            <div class="flex flex-col justify-center items-center gap-3 max-sm:gap-1" >
                <h2 class="text-colorBluePrimary text-4xl font-medium" >LOGO</h2>
                <p class="text-md text-center" >
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit quisque faucibus.
                </p>
            </div>

   <form action="/signup" method="POST" class="flex flex-col w-full h-fit gap-5 max-sm:gap-4">
        @csrf
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="text" name="name" id="name" placeholder="Name" value="{{old('name')}}" required>
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="email" name="email" id="email" placeholder="Email" value="{{old('email')}}" required>
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="password" name="password" id="password" placeholder="Password" required>
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
        <button class="w-full bg-primaryBlue text-white text-lg py-2 rounded-md cursor-pointer" type="submit">Register</button>
        <div class="h-[2px] w-full bg-gray-600" ></div>
        <span class="w-full text-center">
            Already have an account?
            <a class="text-colorBlueSecondary"  href="/login"> Login</a>
        </span>
    </form>
    </div>

@endsection
