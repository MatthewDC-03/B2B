@extends('layouts.main')
<x-user-navbar :products="$products" />

<div class="flex flex-col gap-2 p-2 h-full w-full">
    <div class="h-full w-full flex gap-2 flex-col lg:flex-row pt-24 lg:mb-0">
        <div class="h-full bg-[#F1F5F9] flex gap-2 flex-col lg:flex-row w-full ">

            <section class="relative w-full h-full flex flex-col lg:flex-row rounded-lg lg:overflow-hidden ">
                <img src="{{ isset($product->images[0]) ? $product->images[0]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-1.svg' }}"
                    class=" w-full h-8/12 lg:h-full lg:w-9/12 object-cover">
                <div class="h-full w-full bg-red-500 flex flex-row lg:flex-col">
                    <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
                        src="{{ isset($product->images[1]) ? $product->images[1]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-2.svg' }}"
                        alt="">
                    <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
                        src="{{ isset($product->images[2]) ? $product->images[2]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-3.svg' }}"
                        alt="">
                    <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
                        src="{{ isset($product->images[3]) ? $product->images[3]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-2.svg' }}"
                        alt="">
                </div>

                {{-- DESKTOP DEVICE --}}
            </section>
            <section
                class="relative w-full lg:w-8/12 bg-white rounded-none lg:rounded-md h-full lg:h-full flex flex-col items-start justify-between lg:pb-0">
                <div class="p-1 lg:p-4 h-full w-full flex flex-col items-start justify-start gap-10">
                    <div class="w-full h-fit flex items-center justify-between">
                        {{-- REVIEWS --}}
                        <div class="flex flex-row gap-2 justify-center items-center ">
                            <h1 class="text-base lg:text-lg font-semibold text-[#1E1E1E]">{{ $product->average_rating }}
                            </h1>
                            <div class="flex flex-row gap-1">
                                @php
                                    $fullStars = floor($product->average_rating);
                                    $halfStar = $product->average_rating - $fullStars >= 0.5 ? true : false;
                                @endphp
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <span class="w-3 h-3 lg:w-5 lg:h-5">
                                        <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                            enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill="#615fff"
                                                    d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                                </path>
                                            </g>
                                        </svg>
                                    </span>
                                @endfor
                                @if ($halfStar)
                                    <span class="w-3 h-3 lg:w-5 lg:h-5">
                                        <svg fill="#615fff" version="1.1" id="Capa_1"
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.42 32.42"
                                            xml:space="preserve" transform="matrix(-1, 0, 0, 1, 0, 0)" stroke="#615fff">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <polygon
                                                        points="24.982,12.383 12.857,11.152 7.938,0 7.438,1.135 7.438,26.58 7.938,26.289 18.473,32.42 15.897,20.508 ">
                                                    </polygon>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                @endif
                                @for ($i = 0; $i < 5 - ceil($product->average_rating); $i++)
                                    <span class="w-3 h-3 lg:w-5 lg:h-5">
                                        <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                                            enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill="#615fff"
                                                    d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                                                </path>
                                            </g>
                                        </svg>
                                    </span>
                                @endfor
                            </div>
                        </div>

                        <div class="flex text-base lg:text-lg flex-row gap-1 lg:gap-2 justify-center items-center">
                            <h1 class="text-[#1E1E1E] font-semibold">4.1k</h1>
                            <h1 class="text-[#ACACAC] font-normal">Ratings</h1>
                        </div>

                        <div class="flex text-base lg:text-lg flex-row gap-1 lg:gap-2 justify-center items-center">
                            <h1 class="text-[#1E1E1E] font-semibold">{{ $product->units_sold }}</h1>
                            <h1 class="text-[#ACACAC] font-normal">Sold</h1>
                        </div>
                    </div>
                    {{-- ITEM NAME, PRICE, STOCKS --}}
                    <div class="flex flex-col items-start justify-center gap-5 lg:gap-5">
                        <h1 class="text-xl lg:text-2xl">{{ $product->name }}</h1>
                        <p class="text-sm lg:text-base">{{ $product->description }}</p>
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

                    <x-buttons.quantity :product="$product" minusSize="13" plusSize="13" inputWidth="w-8"
                        fontSize="text-base" />
                </div>
                {{-- ACTIONS --}}


                <div
                    class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
                    <div class="flex items-center gap-2">
                        <x-buttons.cart action="#" method="POST" mobileText="Cart" desktopText="Add to Cart"
                            fontSize="text-lg" height="h-full" width="lg:w-20 xl:w-40" />
                        <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now"
                            fontSize="text-lg" height="h-full" width="lg:w-20 xl:w-34" />
                    </div>
                </div>
            </section>

        </div>

    </div>
    {{-- REVIEWS AND COMMENTS --}}
    <section class="flex flex-row gap-2 justify-evenly w-full h-fit">
        {{-- COMMENT AND REVIEWS --}}
        <div class="w-full h-full flex flex-col gap-2">
            <form id="reviewForm" action="{{ route('product.reviews.store', $product->id) }}" method="POST"
                class="h-full rounded-md w-full flex p-6 gap-4 flex-col bg-white">
                @csrf
                    <div id="success-message" class="hidden bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                        
                    </div>
                <!-- hidden input to store selected rating for backend -->
                <input type="hidden" required name="rating" value="0" id="ratingInput">

                {{-- COMMENT CONTAINER --}}
                <div class="flex flex-row w-full rounded-md justify-evenly">
                    <x-comment.starOption :numberOfStars="5" id="rating-5" />
                    <x-comment.starOption :numberOfStars="4" id="rating-4" />
                    <x-comment.starOption :numberOfStars="3" id="rating-3" />
                    <x-comment.starOption :numberOfStars="2" id="rating-2" />
                    <x-comment.starOption :numberOfStars="1" id="rating-1" />
                </div>

                {{-- USER COMMENTS --}}
                <x-comment.comment />
                <x-button type="submit" placeholder="Send" />
            </form>

            <div class="bg-white rounded-md p-4 flex flex-col gap-5" id="reviews-container">
                <div>
                    @foreach ($product->reviews as $review)
                        <x-comment.review :review="$review" />
                    @endforeach
                </div>

                @if ($page * $perPage < $totalReviews)
                    <form method="GET"
                        action="{{ route('products.show', ['id' => auth()->id(), 'product_id' => $product->id]) }}">
                        <input type="hidden" name="page" value="{{ $page + 1 }}">
                        <button type="submit"
                            class="w-full text-center text-gray-400 text-lg cursor-pointer px-6 py-2 rounded-lg transition">
                            Load More
                        </button>
                    </form>
                @endif
            </div>

            @if ($page > 1)
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const container = document.getElementById('reviews-container');
                        if (container) container.scrollIntoView({
                            behavior: 'auto',
                            block: 'end'
                        });
                    });
                </script>
            @endif
        </div>
        {{-- PRODUCT REVIEWS --}}
        <div class=" h-10 w-8/12"></div>
    </section>
    {{-- MOBILE DEVICE --}}
    <div
        class=" lg:hidden fixed w-full h-20 gap-2 px-2 border-t-2 bottom-0 bg-white border-gray-500/50 z-50 flex flex-row justify-between items-center">
        <x-buttons.quantity :product="$product" minusSize="12" plusSize="12" inputWidth="w-5" fontSize="text-base" />
        <div class="flex w-full gap-2">
            <x-buttons.cart action="#" method="POST" mobileText="Cart" desktopText="Add to Cart"
                fontSize="text-sm" height="h-12" width="w-full" />
            <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now" fontSize="text-sm"
                height="h-12" width="w-full" />
        </div>
    </div>
</div>
