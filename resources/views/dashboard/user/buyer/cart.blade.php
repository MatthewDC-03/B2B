<!-- filepath: /c:/Program Files/Herd/B2B/resources/views/dashboard/user/buyer/cart.blade.php -->
@extends('layouts.main')

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Your Cart</h1>

    @if ($items->isEmpty())
        <p class="text-gray-500">Your cart is empty.</p>
    @else
        <div class="bg-white shadow-md rounded-lg p-4">
            <h2 class="text-lg font-semibold mb-2">Cart ID: {{ $cart->id }}</h2>
            <ul class="divide-y divide-gray-200">
                @foreach ($items as $item)
                    <li class="py-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Product Name: {{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">Description: {{ $item->product->description }}</p>
                            <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Price: ${{ $item->product->price }}</p>
                            <p class="text-sm font-medium text-gray-900">Subtotal: ${{ $item->quantity * $item->product->price }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>