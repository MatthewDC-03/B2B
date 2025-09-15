@extends('layouts.main')
<x-user-navbar :products="$products" />

@if (Cookie::get('success'))
    <div id="toast" class="fixed top-26 z-50 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg opacity-100 transition-opacity duration-500">
        {{ Cookie::get('success') }}
    </div>
@endif

<div class="flex flex-col gap-2 p-2 h-fit w-full lg:h-full">
    {{-- IMAGE LAYOUT --}}
        <x-section.product-image
        :product="$product"
        :average_rating="$product->average_rating"
            :units_sold="$product->units_sold"
            :name="$product->name"
            :price="$product->price"
            :stock="$product->stock"
            :variantAttributes="$variantAttributes"
            :variantCombinations="$variantCombinations"
        />
            {{-- PRODUCT DESCRIPTION --}}
        <x-section.product-description
        :description="$product->description"
        />
    {{-- REVIEWS AND COMMENTS --}}
    <x-section.product-reviews-comments
    :reviews="$product->reviews"
    :id="$product->id"
    :page="$page"
    :perPage="$perPage"
    :totalReviews="$totalReviews"
    />
    {{-- MOBILE DEVICE --}}
    <div
        class=" lg:hidden fixed w-full h-20 gap-2 px-2 border-t-2 bottom-0 bg-white border-gray-500/50 z-50 flex flex-row justify-between items-center">
        <x-buttons.quantity :product="$product" minusSize="13" plusSize="13" inputWidth="w-8" fontSize="text-base"
            :quantity="1" isCart={{ false }} />
        <div class="flex w-full gap-2">
            <x-buttons.cart action="{{ route('carts.store', ['id' => auth()->id(), 'product_id' => $product->id]) }}" method="POST" mobileText="Cart" desktopText="Add to Cart"
                fontSize="text-sm" height="h-12" width="w-full" />
            <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now" fontSize="text-sm"
                height="h-12" width="w-full" />
        </div>
    </div>
</div>
