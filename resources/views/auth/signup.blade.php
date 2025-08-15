@extends('layouts.main')

@section('title', 'SignUp')

@section('content')

    <form action="/signup" method="POST"
        class="flex flex-col w-full h-fit gap-3 max-sm:gap-4 sm:gap-2 md:gap-3 lg:gap-3 xl:gap-6">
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
<div class="flex w-full gap-3 h-fit flex-row justify-between items-start">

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
    </form>

@endsection
