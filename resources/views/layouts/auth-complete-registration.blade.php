
@extends('layouts.main')
    @section('main-content')
    <div class="flex mt-10 h-full w-full md:mt-0">
        <div class="w-full hidden shadow-[6px_0_10px_-2px_rgba(0,0,0,0.3)] md:inline-block ">
            <img class="h-screen w-full object-cover"
               src="{{ asset('images/b2b.jpg') }}"
                alt="leftSideImage">
        </div>

        <div class="w-full h-full flex flex-col items-center justify-center">
            <div class="xl:w-3/4 p-5 w-full flex flex-col items-center justify-cente gap-5">
                <div class="flex flex-col justify-center items-center">
                    <h2 class="text-4xl text-gray-900 font-medium">

                        Complete Registration

                    </h2>
                    <p class="text-sm text-gray-500/90 mt-3">
                        Please fill in the details below to complete your registration.
                    </p>
                </div>
                <div class="w-full h-full flex flex-col gap-5">

                    @yield('content')


                        <p class="w-full text-center text-gray-500/90 text-sm"><a class="text-indigo-500 hover:underline"
                            href="{{route('login')}}">
                        </a>
                    </p>

                </div>
            </div>
        </div>
    </div>
    @endsection
