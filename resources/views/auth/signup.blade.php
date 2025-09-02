@extends('layouts.auth-main')

@section('title', 'SignUp')

@section('content')

<form action="/signup" method="POST" class="w-full h-full flex flex-col gap-5">
        @csrf
            <x-input
    type="text"
    name="companyname"
    id="companyname"
    placeholder="Company Name"
    leftIcon="company"
    rightErrorIcon="wrong"
    rightCorrectIcon="correct"
    correctName="companyCorrect"
    wrongName="companyWrong"
    />
    <div class="w-full" >
        <x-dropdown
    name="industry"
    placeholder="Select Industry"
    :options="[
        'Manufacturing' => 'Manufacturing',
        'Technology' => 'Technology',
        'Retail' => 'Retail',
        'Wholesale' => 'Wholesale',
        'Construction' => 'Construction',
        'Healthcare' => 'Healthcare',
        'Agriculture' => 'Agriculture',
        'Food and Beverage' => 'Food and Beverage',
        'Energy' => 'Energy',
        'Other' => 'Other'
    ]"
    leftIcon="industry"
    rightErrorIcon="wrong"
    rightCorrectIcon="correct"
    correctName="industryCorrect"
    wrongName="industryWrong"
/>

    <div id="otherIndustryWrapper" class="mt-2 hidden">
        <input type="text"
               name="other_industry"
               id="other_industry"
               placeholder="Please specify your industry"
               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
    </div>
    </div>

    <x-input
    type="email"
    name="email"
    id="signupEmail"
    placeholder="Email"
    leftIcon="mail"
    rightErrorIcon="wrong"
    rightCorrectIcon="correct"
    correctName="emailCorrect"
    wrongName="emailWrong"
    />

    <!-- Phone Number Field -->
<div class="flex w-full gap-3 h-fit flex-col justify-start items-start lg:flex-row">

    <x-dropdown
    name="role"
    placeholder="Select Role"
    :options="[
        'buyer' => 'Buyer',
        'supplier' => 'Supplier',
        'both' => 'Both'
    ]"
    wrongName="roleWrong"
    correctName="roleCorrect"

    />
        <x-phone-input
    id="phone"
    name="phone"
    hiddenName="phone"
    placeholder="e.g. 912 345 6789"
    rightErrorIcon="wrong"
    rightCorrectIcon="correct"
    correctName="phoneCorrect"
    wrongName="phoneWrong"
/>
</div>
<x-input
type="password"
name="password"
id="signUppassword"
placeholder="Password"
leftIcon="locked"
rightErrorIcon="wrong"
rightCorrectIcon="correct"
correctName="passwordCorrect"
wrongName="passwordWrong"
/>

<x-input
type="password"
name="password_confirmation"
id="confirmPassword"
placeholder="Confirm password"
leftIcon="locked"
rightErrorIcon="wrong"
rightCorrectIcon="correct"
correctName="confirmPasswordCorrect"
wrongName="confirmPasswordWrong"
/>
<button type="submit" class="w-full cursor-pointer h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity">
    Register
</button>

</form>

@endsection
