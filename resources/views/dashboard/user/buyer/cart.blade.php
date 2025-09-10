<!-- filepath: /c:/Program Files/Herd/B2B/resources/views/dashboard/user/buyer/cart.blade.php -->
@extends('layouts.main')
<x-user-navbar :products="$products" />

<div class="container mx-auto pt-26">
    <x-text.header placeholder="Your Cart" />

    @if ($groupedItems->isEmpty())
        <p class="text-gray-500 text-center">Your cart is empty.</p>
    @else
        <div class="flex">
            {{-- YOUR CART --}}
            <div class="w-4/6 h-fit">
                @foreach ($groupedItems as $sellerId => $items)
                    {{-- Fetch the company name from the first item in the group --}}
                    @php
                        $companyName = $items->first()->product->seller->companyname ?? 'Unknown Seller';
                    @endphp
                    {{-- CART CARD --}}
                    <x-card.company-cart-card :companyName="$companyName">
                        @foreach ($items as $item)
                            <x-card.cart-card
                            :productName="$item->product->name"
                            :quantity="$item->quantity"
                            :price="$item->product->price"
                            :subTotalPrice="$item->quantity * $item->product->price"
                            :unitOfMeasure="$item->product->unit_of_measure"
                            :product="$item->product"
                            />
                        @endforeach
                    </x-card.company-cart-card>
                @endforeach
            </div>
            {{-- ORDER SUMMARY --}}
            <div class="bg-green-100 w-2/6 h-fit">
                <h1>Order Summary
                </h1>
            </div>
        </div>
    @endif
</div>
