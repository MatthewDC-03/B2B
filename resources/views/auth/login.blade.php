@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
    <form action="/" method="post" class="flex flex-col w-full h-full gap-10">
        @csrf


        <x-input type="email" name="email" placeholder="Email" required />



        <x-input type="password" name="password" placeholder="Password" required />
        @error('email')
            <div class="mt-1 text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror
        @error('password')
            <div class="mt-1 text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror

        <x-button type="submit" placeholder="Login" />
    </form>
@endsection
