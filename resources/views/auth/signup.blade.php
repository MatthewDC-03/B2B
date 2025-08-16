@extends('layouts.main')

@section('title', 'SignUp')

@section('content')

    <form action="/signup" method="POST"
        class="flex flex-col w-full h-fit gap-3 max-sm:gap-4 sm:gap-2 md:gap-3 lg:gap-3 xl:gap-4">
        @csrf
    <x-input
    type="text"
    name="name"
    placeholder="Name"
    />
    <x-input
    type="email"
    name="email"
    placeholder="Email"
    />
    <x-input
    type="text"
    name="companyname"
    placeholder="Company Name"

    />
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


<x-button
type="submit"
placeholder="Register"
/>
    </form>

@endsection
