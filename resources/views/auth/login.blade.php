@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
    <form action="/" method="post" class="flex flex-col w-full h-full gap-10 xl:gap-5">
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

            @if(session('retry_after'))
                <div class="" id="rate-limit-msg"
                    data-seconds="{{session('retry_after')}}"
                    class="text-red-500 text-sm mt-2">
                    Too many login attempts. Try again in {{session('retry_after')}} seconds
                </div>
            @endif
            <x-button
            type="submit"
            placeholder="Login"
            />
        </form>

    </div>
    </form>
@endsection
