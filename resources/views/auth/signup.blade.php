
@extends('layouts.main')

@section('title', 'SignUp')

@section('content')
        <div class="w-full h-full flex justify-around items-center flex-col max-sm:gap-5">
            <div class="flex flex-col justify-center items-center gap-3 max-sm:gap-1 md:gap-1" >
                <h2 class="text-colorBluePrimary text-4xl font-medium md:text-3xl lg:text-2xl" >LOGO</h2>
                <p class="text-md text-center md:text-sm" >
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Dolor sit amet consectetur adipiscing elit quisque faucibus.
                </p>
            </div>

   <form action="/signup" method="POST" class="flex flex-col w-full h-fit gap-3 max-sm:gap-6 xl:gap-3">
        @csrf
    <x-input
    type="text"
    name="name"
    placeholder="Name"
    />
    @error('name')
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
    @enderror
    <x-input
    type="email"
    name="email"
    placeholder="Email"

    />
    @error('email')
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
    @enderror
    <x-input
    type="text"
    name="companyname"
    placeholder="Company Name"

    />
    @error('companyname')
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
    @enderror
    <!-- Phone Number Field -->
<div class="flex w-full gap-3 h-fit flex-row justify-between items-center">

    <x-dropdown
    name="role"
    placeholder="Select Role"
    :options="[
        'buyer' => 'Buyer',
        'supplier' => 'Supplier',
        'both' => 'Both'
    ]"

    />
    @error('role')
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
    @enderror
        <x-phone-input
    id="phone"
    name="phone_display"
    hiddenName="phone"
    placeholder="e.g. 912 345 6789"
/>
</div>
<x-input
type="password"
name="password"
placeholder="Password"

/>

<x-input
type="password"
name="password_confirmation"
placeholder="Confirm password"

/>

@error('password')
              <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
@enderror
<x-button
type="submit"
placeholder="Register"
/>
        <div class="h-[2px] w-full bg-gray-600" ></div>
        <span class="w-full text-center md:text-sm">
            Already have an account?
            <a class="text-colorBlueSecondary"  href="/"> Login</a>
        </span>
    </form>
    </div>

@endsection

