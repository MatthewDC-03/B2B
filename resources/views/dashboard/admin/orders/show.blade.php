@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header with Back Button --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard.admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Order {{ $order->order_number }}</h1>
                <p class="text-gray-600 mt-1">Order ID: {{ $order->id }} | Created: {{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
        <div>
            <x-status-badge :status="$order->status" class="text-lg px-4 py-2" />
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Buyer Information --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Buyer Information</h2>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Company</label>
                    <p class="text-gray-900">
                        <a href="{{ route('dashboard.admin.users.show', $order->buyer_id) }}" class="text-indigo-600 hover:text-indigo-900">
                            {{ $order->buyer->companyname }}
                        </a>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900">{{ $order->buyer->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Phone</label>
                    <p class="text-gray-900">{{ $order->buyer->phone }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Company ID</label>
                    <p class="text-gray-900">{{ $order->buyer->company_id ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- Seller Information --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Seller Information</h2>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Company</label>
                    <p class="text-gray-900">
                        <a href="{{ route('dashboard.admin.users.show', $order->seller_id) }}" class="text-indigo-600 hover:text-indigo-900">
                            {{ $order->seller->companyname }}
                        </a>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900">{{ $order->seller->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Phone</label>
                    <p class="text-gray-900">{{ $order->seller->phone }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Company ID</label>
                    <p class="text-gray-900">{{ $order->seller->company_id ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Summary</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="text-gray-900 font-semibold">${{ number_format($order->subtotal ?? $order->total_amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax</span>
                    <span class="text-gray-900 font-semibold">${{ number_format($order->tax ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping</span>
                    <span class="text-gray-900 font-semibold">${{ number_format($order->shipping ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between pt-3 border-t border-gray-200">
                    <span class="text-gray-900 font-bold">Total</span>
                    <span class="text-indigo-600 font-bold text-xl">${{ number_format($order->total_amount, 2) }}</span>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <label class="text-sm font-medium text-gray-600">Payment Method</label>
                    <p class="text-gray-900">{{ ucfirst($order->payment_method ?? 'Wallet') }}</p>
                </div>
                @if($order->invoice)
                <div>
                    <label class="text-sm font-medium text-gray-600">Invoice</label>
                    <p class="text-gray-900">
                        <a href="{{ route('dashboard.admin.invoices.show', $order->invoice->id) }}" class="text-indigo-600 hover:text-indigo-900">
                            {{ $order->invoice->invoice_number }}
                        </a>
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Items ({{ $order->items->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Variant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($item->product && $item->product->images && $item->product->images->first())
                                    <img src="{{ $item->product->images->first()->image_url }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded mr-3">
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $item->product->name ?? 'Product N/A' }}</p>
                                    <p class="text-sm text-gray-500">SKU: {{ $item->product->sku ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($item->variant)
                                {{ $item->variant->name ?? 'Variant #' . $item->variant_id }}
                            @else
                                <span class="text-gray-400">No variant</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">${{ number_format($item->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Order Messages --}}
    @if($order->messages && $order->messages->count() > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Messages ({{ $order->messages->count() }})</h2>
        <div class="space-y-4">
            @foreach($order->messages as $message)
            <div class="border-l-4 {{ $message->sender_id === $order->buyer_id ? 'border-blue-500 bg-blue-50' : 'border-green-500 bg-green-50' }} p-4 rounded">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-900">
                            {{ $message->sender_id === $order->buyer_id ? $order->buyer->companyname : $order->seller->companyname }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $message->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded {{ $message->sender_id === $order->buyer_id ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                        {{ $message->sender_id === $order->buyer_id ? 'Buyer' : 'Seller' }}
                    </span>
                </div>
                <p class="text-gray-700">{{ $message->message }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Order Timeline --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Timeline</h2>
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">Order Created</p>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
            
            @if($order->status !== 'pending')
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">Status: {{ ucfirst($order->status) }}</p>
                    <p class="text-sm text-gray-500">{{ $order->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
