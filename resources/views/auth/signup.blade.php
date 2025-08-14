@extends('layouts.main')

@section('title', 'SignUp')

@section('content')

    <form action="/signup" method="POST"
        class="flex flex-col w-full h-fit gap-3 max-sm:gap-4 sm:gap-2 md:gap-3 lg:gap-2 xl:gap-3">
        @csrf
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
