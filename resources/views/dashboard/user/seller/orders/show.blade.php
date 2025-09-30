@extends('layouts.main')

@section('main-content')
<div class="w-full flex flex-row" >
<x-supplier-vertical-navbar />
<div class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('seller.orders.index') }}"
           class="inline-block px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-500 rounded-lg hover:bg-indigo-50">
            ← Back to Orders
        </a>
        <h1 class="text-2xl font-bold text-indigo-600">Order #{{ $order->order_number }}</h1>
        <div class="space-x-2">
            @if($order->status === 'pending')
                <form action="{{ route('seller.orders.approve', $order) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded hover:bg-green-700">Approve</button>
                </form>
                <form action="{{ route('seller.orders.reject', $order) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700">Reject</button>
                </form>
            @endif

            @if(in_array($order->status, ['approved','confirmed']))
                <form action="{{ route('seller.orders.ship', $order) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-orange-600 rounded hover:bg-orange-700">Mark as Shipped</button>
                </form>
            @endif

            @if($order->status === 'shipped')
                <form action="{{ route('seller.orders.complete', $order) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Mark as Completed</button>
                </form>
            @endif
            <a href="#" class="px-4 py-2 text-sm font-medium text-yellow-700 border border-yellow-400 rounded hover:bg-yellow-50">Message Buyer</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded shadow p-4">
            <h2 class="text-lg font-semibold mb-3">Buyer Details</h2>
            <div class="flex items-center gap-2 mb-2">
                @php $bLogo = $order->buyer?->logo_url; @endphp
                <img src="{{ $bLogo ?? asset('images/b2b.jpg') }}" alt="Buyer Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                <p class="text-gray-700 truncate"><span class="font-medium">Company:</span> {{ $order->buyer->companyname ?? 'N/A' }}</p>
            </div>
            <p class="text-gray-700"><span class="font-medium">Email:</span> {{ $order->buyer->email ?? 'N/A' }}</p>
        </div>
        <div class="bg-white rounded shadow p-4">
            <h2 class="text-lg font-semibold mb-3">Order Info</h2>
            <p class="text-gray-700"><span class="font-medium">Order #:</span> {{ $order->order_number }}</p>
            <p class="text-gray-700"><span class="font-medium">Date:</span> {{ $order->created_at->format('Y-m-d') }}</p>
            <p class="text-gray-700"><span class="font-medium">Status:</span> <x-status-badge :status="$order->status" class="ml-2"/></p>
            <p class="text-gray-700"><span class="font-medium">Total:</span> ₱{{ number_format($order->total_amount, 2) }}</p>
            @if($order->invoice)
                <div class="mt-3 border-t pt-3">
                    <p class="text-gray-700"><span class="font-medium">Invoice #:</span> {{ $order->invoice->invoice_number }}</p>
                    <p class="text-gray-700"><span class="font-medium">Invoice Status:</span> <x-status-badge :status="$order->invoice->status" class="ml-2"/></p>
                    <div class="mt-2">
                        <a href="{{ route('seller.invoices.show', $order->invoice) }}" class="px-3 py-1 text-xs font-medium text-gray-700 border border-gray-300 rounded hover:bg-gray-100">View Invoice</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded shadow">
        <div class="p-4 border-b"><h2 class="text-lg font-semibold">Items</h2></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Photo</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Product</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold">Qty</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Unit Price</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        @php
                            $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                            $src = $placeholder;
                            if (!empty($item->productVariant) && !empty($item->productVariant->image_signed_url)) {
                                $src = $item->productVariant->image_signed_url;
                            } elseif (!empty($item->product) && !empty($item->product->image_signed_url)) {
                                $src = $item->product->image_signed_url;
                            }
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <div class="w-12 h-12 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center">
                                    <img src="{{ $src }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $item->product_name }}</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right text-sm text-gray-700">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-6 py-4 text-right text-sm font-semibold text-gray-800">₱{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection
