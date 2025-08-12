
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
        <input type="text" name="companyname" id="companyname" placeholder="Company Name" required>
        <label for="role" class="form-label">Become a</label>
        <select name="role" id="role" class="form-select" required>
            <option value="">--Select Role--</option>
            <option value="buyer">Buyer</option>
            <option value="supplier">Supplier</option>
            <option value="both">Both</option>
        </select>
    <!-- Phone Number Field -->
<div class="mb-4">
    <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">Phone Number</label>
    <input
        type="tel"
        id="phone"
        name="phone_display"
        class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
        placeholder="e.g. 912 345 6789"
        required
    >
    <small id="phone-error" class="text-red-500 mt-1 hidden"></small>
    <small id="phone-correct" class="text-green-500 mt-1 hidden"></small>
    <input type="hidden" id="phone_full" name="phone">
</div>
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="password" name="password" id="password" placeholder="Password" required>
        <input class="border-[.15rem] rounded-md border-colorGray text-lg px-3 py-1 outline-blue-500" type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
        <button class="w-full bg-primaryBlue text-white text-lg py-2 rounded-md cursor-pointer" type="submit">Register</button>
        <div class="h-[2px] w-full bg-gray-600" ></div>
        <span class="w-full text-center">
            Already have an account?
            <a class="text-colorBlueSecondary"  href="/"> Login</a>
        </span>
    </form>
    </div>

@endsection

