@extends('layouts.main')

@section('title', 'SignUp')

@section('content')

    <form action="/signup" method="POST"
        class="flex flex-col w-full h-fit gap-3 max-sm:gap-4 sm:gap-2 md:gap-3 lg:gap-2 xl:gap-3">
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
        {{-- INVALID MESSAGES --}}
        <div class="w-full flex justify-center items-center">
            <span class="mt-1 text-sm text-red-800 bg-red-300 p-2 rounded-sm hidden">Invalid phone number</span>
        </div>
        <x-input type="text" name="name" placeholder="Name" required />
        <x-input type="email" name="email" placeholder="Email" required />
        <x-input type="text" name="companyname" placeholder="Company Name" required />
        <!-- Phone Number Field -->
        <div class="flex w-full gap-2 h-full flex-col justify-between md:flex-row">

            <x-dropdown name="role" placeholder="Select Role" :options="[
                'buyer' => 'Buyer',
                'supplier' => 'Supplier',
                'both' => 'Both',
            ]" />
            <x-phone-input id="phone" name="phone_display" hiddenName="phone" placeholder="e.g. 912 345 6789" />
        </div>
        <x-input type="password" name="password" placeholder="Password" required />

        <x-input type="password" name="password_confirmation" placeholder="Confirm password" required />
        <x-button type="submit" placeholder="Register" />
    </form>

@endsection
