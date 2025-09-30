@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">Order #{{ $order->order_number }}</h2>

    {{-- Order summary --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                @php $bLogo = $order->buyer?->logo_url; @endphp
                <img src="{{ $bLogo ?? asset('images/b2b.jpg') }}" alt="Buyer Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                <p class="text-gray-700 truncate"><span class="font-semibold">Buyer:</span> {{ $order->buyer->companyname ?? 'N/A' }}</p>
            </div>
            <div class="flex items-center gap-2">
                @php $sLogo = $order->seller?->logo_url; @endphp
                <img src="{{ $sLogo ?? asset('images/b2b.jpg') }}" alt="Supplier Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                <p class="text-gray-700 truncate"><span class="font-semibold">Supplier:</span> {{ $order->seller->companyname ?? 'N/A' }}</p>
            </div>
            <p class="text-gray-700"><span class="font-semibold">Status:</span>
                <x-status-badge :status="$order->status" class="ml-2" />
            </p>
        </div>
        <div class="text-left md:text-right">
            <p class="text-gray-700"><span class="font-semibold">Total:</span> ₱{{ number_format($order->total_amount, 2) }}</p>
            <p class="text-gray-700"><span class="font-semibold">Ordered:</span> {{ $order->created_at->format('M d, Y') }}</p>
            <p class="text-gray-700"><span class="font-semibold">Last Updated:</span> {{ $order->updated_at->format('M d, Y') }}</p>
            @if($order->invoice)
                <div class="mt-3 inline-flex flex-col items-start md:items-end gap-1">
                    <p class="text-gray-700">
                        <span class="font-semibold">Invoice #:</span> {{ $order->invoice->invoice_number }}
                    </p>
                    <p class="text-gray-700">
                        <span class="font-semibold">Invoice Status:</span>
                        <x-status-badge :status="$order->invoice->status" class="ml-2"/>
                    </p>
                    <div class="flex gap-2 mt-1">
                        <a href="{{ route('buyer.invoices.show', $order->invoice) }}" class="px-3 py-1 text-xs font-medium text-gray-700 border border-gray-300 rounded hover:bg-gray-100">View Invoice</a>
                        @if($order->invoice->status === 'unpaid')
                            <a href="#" class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded hover:bg-green-700">Pay</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap items-center gap-3 mb-6">
        <a href="{{ route('buyer.orders.index') }}"
           class="inline-block px-4 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">
            ← Back to Orders
        </a>

        {{-- Future: Invoice button (commented while orders are pending-only for buyers) --}}
        {{--
        <a href="#"
           class="inline-block px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
            Invoice (coming soon)
        </a>
        --}}

        {{-- Message thread with seller --}}
        <a href="{{ route('buyer.messages.index', ['id' => $order->buyer_id]) }}?seller_id={{ $order->seller_id }}"
           class="inline-block px-4 py-2 text-yellow-700 border border-yellow-400 rounded-lg hover:bg-yellow-50 transition">
            Message Seller
        </a>

        @if($order->status === 'pending')
            <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                        class="inline-block px-4 py-2 text-red-600 border border-red-500 rounded-lg hover:bg-red-50 transition"
                        onclick="return confirm('Are you sure you want to cancel this order?');">
                    Cancel Order
                </button>
            </form>
        @endif
    </div>

    {{-- Items table --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg mb-6">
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
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center">
                                <img src="{{ $src }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex flex-col gap-1">
                                <div>{{ $item->product_name }}</div>
                                @if($item->productVariant && $item->productVariant->attributes && $item->productVariant->attributes->count())
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($item->productVariant->attributes as $va)
                                            @php
                                                $label = optional($va->attribute)->name;
                                                $value = optional($va->value)->value;
                                            @endphp
                                            @if($label && $value)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700 border border-indigo-200">
                                                    {{ $label }}: {{ $value }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">₱{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-semibold text-gray-800">₱{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


</div>
@endsection
