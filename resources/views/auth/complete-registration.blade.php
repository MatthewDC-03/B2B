@extends('layouts.auth-complete-registration')

@section('title', 'Complete Registration')

@section('content')

<form method="POST" action="{{ route('registration.complete') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- First Name -->
        <div>
            <x-input-label for="first_name" :value="__('First Name')" />
            <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name')" required autofocus />
            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>

        <!-- Last Name -->
        <div class="mt-4">
            <x-input-label for="last_name" :value="__('Last Name')" />
            <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name')" required />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <!-- Address -->
        <div class="mt-4">
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" required />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <!-- Company Code -->
        <div class="mt-4">
            <x-input-label for="company_code" :value="__('Company Code (Capital Letters Only)')" />
            <x-text-input id="company_code"
                class="block mt-1 w-full"
                type="text"
                name="company_code"
                :value="old('company_code')"
                required
                pattern="[A-Z]+"
                oninput="this.value = this.value.toUpperCase()"
                maxlength="3"/>
            <x-input-error :messages="$errors->get('company_code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-4">
                {{ __('Complete Registration') }}
            </x-primary-button>
        </div>
    </form>

@endsection
