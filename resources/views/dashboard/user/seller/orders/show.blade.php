@extends('layouts.main')

@section('content')
<div class="container mx-auto pt-24">
    <h1 class="text-3xl font-bold mb-6">Order Details</h1>

    <div class="bg-white p-6 rounded shadow mb-6">
        <div class="flex justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold">Order #{{ $order->order_number }}</h2>
                <p class="text-gray-600">Seller: {{ $order->seller->companyname ?? 'N/A' }}</p>
                <p class="text-gray-600">Status: <span class="capitalize">{{ $order->status }}</span></p>
            </div>
            <div>
                <p class="text-gray-700 font-semibold text-lg">Total: ₱{{ number_format($order->total_amount, 2) }}</p>
            </div>
        </div>

        <hr class="mb-4">

        <h3 class="text-lg font-semibold mb-2">Items</h3>
        <ul class="space-y-2">
            @foreach($order->orderItems as $item)
                <li class="flex justify-between items-center border-b py-2">
                    <div class="flex items-center gap-4">
                        @if($item->product->image_path ?? false)
                            <img src="{{ asset($item->product->image_path) }}" alt="{{ $item->product_name }}" class="w-16 h-16 object-cover rounded">
                        @endif
                        <div>
                            <p class="font-semibold">{{ $item->product_name }}</p>
                            <p class="text-gray-600">Qty: {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₱{{ number_format($item->unit_price, 2) }}</p>
                        <p class="text-gray-600">Total: ₱{{ number_format($item->total_price, 2) }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <a href="{{ route('buyer.orders.index', auth()->id()) }}" class="text-blue-500 hover:underline">&larr; Back to Orders</a>
</div>
@endsection
