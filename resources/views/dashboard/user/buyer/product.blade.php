@extends('layouts.main')
<x-user-navbar :products="$products" />
       
<div class="h-full w-full bg-[#F1F5F9] flexgap-2 flex-col lg:flex-row pt-24 lg:mb-0" >
    <div class="h-full bg-[#F1F5F9] flex gap-2 flex-col lg:flex-row w-full ">

        <section class="relative w-full h-full flex flex-col lg:flex-row rounded-lg lg:overflow-hidden ">
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class=" w-full h-9/12 lg:w-9/12 lg:h-full object-cover">
            <div class="h-full w-full bg-red-500 flex flex-row lg:flex-col">
                <img class=" w-1/3 lg:w-full border-2 h-full object-cover" src="https://flowbite.com/docs/images/carousel/carousel-2.svg" alt="">
                <img class=" w-1/3 lg:w-full border-2 h-full object-cover" src="https://flowbite.com/docs/images/carousel/carousel-2.svg" alt="">
                <img class=" w-1/3 lg:w-full border-2 h-full object-cover" src="https://flowbite.com/docs/images/carousel/carousel-2.svg" alt="">
            </div>
    
            {{-- DESKTOP DEVICE --}}
        </section>
        <section
            class="relative w-full lg:w-8/12 bg-white rounded-md h-full lg:h-full flex flex-col items-start justify-between lg:pb-0">
            <div class="p-1 lg:p-4 h-full w-full flex flex-col items-start justify-start gap-10">
                <div class="w-full h-fit flex items-center justify-between">
                    {{-- REVIEWS --}}
                    <div class="flex flex-row gap-2 justify-center items-center ">
                        <h1 class="text-base lg:text-lg font-semibold text-[#1E1E1E]">4.9</h1>
                        <div class="flex flex-row gap-1">
                            <span class="w-3 h-3 lg:w-5 lg:h-5">
                                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="#615fff"
                                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                        </path>
                                    </g>
                                </svg>
                            </span>
                            <span class="w-3 h-3 lg:w-5 lg:h-5">
                                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="#615fff"
                                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                        </path>
                                    </g>
                                </svg>
                            </span>
                            <span class="w-3 h-3 lg:w-5 lg:h-5">
                                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="#615fff"
                                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                        </path>
                                    </g>
                                </svg>
                            </span>
                            <span class="w-3 h-3 lg:w-5 lg:h-5">
                                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="#615fff"
                                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                        </path>
                                    </g>
                                </svg>
                            </span>
                            <span class="w-3 h-3 lg:w-5 lg:h-5">
                                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill="#615fff"
                                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                        </path>
                                    </g>
                                </svg>
                            </span>
                        </div>
                    </div>
    
                    <div class="flex text-base lg:text-lg flex-row gap-1 lg:gap-2 justify-center items-center">
                        <h1 class="text-[#1E1E1E] font-semibold">4.1k</h1>
                        <h1 class="text-[#ACACAC] font-normal">Ratings</h1>
                    </div>
    
                    <div class="flex text-base lg:text-lg flex-row gap-1 lg:gap-2 justify-center items-center">
                        <h1 class="text-[#1E1E1E] font-semibold">10k+</h1>
                        <h1 class="text-[#ACACAC] font-normal">Sold</h1>
                    </div>
                </div>
                {{-- ITEM NAME, PRICE, STOCKS --}}
                <div class="flex flex-col items-start justify-center gap-5 lg:gap-5">
                    <h1 class="text-xl lg:text-2xl">{{ $product->name }}</h1>
                    <p class="text-sm lg:text-base">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                        incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing
                        elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet,
                        consectetur adipiscing elit, sed do </p>
                    <div class="flex flex-col justify-center items-start gap-1 lg:gap-2">
                        <h1 class="text-2xl lg:text-3xl font-semibold text-indigo-500">{{ $product->price }}</h1>
                        <h1 class="text-sm lg:text-base text-[#1E1E1E]">Available stocks: <span
                                class="text-indigo-500">{{ $product->stock }} left</span></h1>
                    </div>
                    
                    {{-- VARIANTS --}}
                    <div class="flex flex-col items-start justify-center gap-2 lg:gap-3 pb-28 lg:pb-0">
                        <x-variants label="Color" />
                        <x-variants label="Size" />
                    </div>
                </div>
    
            </div>
            {{-- QUANTITY --}}
            <div class="w-fit h-fit hidden lg:inline-block">
                <x-buttons.quantity minusSize="13" plusSize="13" inputWidth="w-8" fontSize="text-base" />
            </div>
            {{-- ACTIONS --}}
    
    
            <div
                class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
        after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
        before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
    ">
                <div class="flex items-center gap-2">
                    <x-buttons.cart action="#" method="POST" mobileText="Cart" desktopText="Add to Cart"
                        fontSize="text-lg" height="h-full" width="w-40" />
                    <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now"
                        fontSize="text-lg" height="h-full" width="w-34" />
                </div>
            </div>
        </section>
    
    </div>
    
</div>
{{-- MOBILE DEVICE --}}
<div class=" lg:hidden fixed w-full h-20 gap-2 px-2 border-t-2 bottom-0 bg-white border-gray-500/50 z-50 flex flex-row justify-between items-center">
    <x-buttons.quantity minusSize="12" plusSize="12" inputWidth="w-5" fontSize="text-base" />
    <div class="flex w-full gap-2" >
        <x-buttons.cart action="#" method="POST" mobileText="Cart" desktopText="Add to Cart" fontSize="text-sm"
        height="h-12" width="w-full" />
    <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now" fontSize="text-sm"
        height="h-12" width="w-full" />
    </div>
</div>
 