@extends('layouts.main')
<x-user-navbar :products="$products ?? []"/>

@section('main-content')
<div class="flex h-screen flex-row pt-24 p-4">
    {{-- Buyer vertical navbar --}}
    @include('components.buyer-vertical-navbar')

        <div class="flex-1 px-4 md:px-6">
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

<div class="max-w-7xl mx-auto py-8">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">My Orders</h2>

    {{-- Advanced Filters Section (collapsible) --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4 border-b border-gray-200">
            <button id="toggle-order-filters" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
                <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
                Advanced Filters
            </button>
        </div>
        <div id="order-filters-content" class="hidden p-4">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All</option>
                        @foreach(['pending','confirmed','rejected','cancelled'] as $s)
                            <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Sort By</label>
                    <select name="sort" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
                        <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Apply Filters</button>
                    <a href="{{ route('buyer.orders.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition">Clear</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Quick Search Bar + Per Page --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="flex-1">
            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Quick search by Order #, Supplier..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
            </form>
        </div>
        <div class="flex items-center gap-2">
            <label for="orders-per-page" class="text-sm text-gray-700 whitespace-nowrap">Show:</label>
            <form method="GET">
                <select id="orders-per-page" name="per_page" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach(($allowedPerPage ?? [10,20,30,50,100]) as $n)
                        <option value="{{ $n }}" {{ (int)request('per_page', 20) === (int)$n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-500 text-white">
                <tr>
                    <th class="p-3 border-b border-indigo-400 font-medium">Order #</th>
                    <th class="p-3 border-b border-indigo-400 font-medium">Supplier</th>
                    <th class="p-3 border-b border-indigo-400 font-medium text-right">Total</th>
                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Status</th>
                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Ordered</th>
                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Last Updated</th>
                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-indigo-50 transition">
            
                    <td class="p-3 border-b border-gray-200 text-sm font-medium text-gray-800">
                        {{ $order->order_number }}
                        @if(session('new_orders') && in_array($order->id, session('new_orders')))
                            <span class="ml-2 px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded">New</span>
                        @endif
                    </td>
                    <td class="p-3 border-b border-gray-200 text-sm text-gray-700">
                        <div class="flex items-center gap-2 min-w-0">
                            @php $sLogo = $order->seller?->logo_url; @endphp
                            <img src="{{ $sLogo ?? asset('images/b2b.jpg') }}" alt="Supplier Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                            <span class="truncate">{{ $order->seller->companyname ?? 'Supplier' }}</span>
                        </div>
                    </td>
                    <td class="p-3 border-b border-gray-200 text-sm text-right font-semibold text-gray-800">
                        ₱{{ number_format($order->total_amount, 2) }}
                    </td>
                    <td class="p-3 border-b border-gray-200 text-center">
                        <x-status-badge :status="$order->status" />
                    </td>
                    <td class="p-3 border-b border-gray-200 text-sm text-center text-gray-600">
                        {{ $order->created_at->format('M d, Y') }}
                    </td>
                    <td class="p-3 border-b border-gray-200 text-sm text-center text-gray-600">
                        {{ $order->updated_at->format('M d, Y') }}
                    </td>
                    <td class="p-3 border-b border-gray-200 text-center space-x-2">
                        <a href="{{ route('buyer.orders.show', ['order' => $order->id]) }}"
                           class="inline-block px-3 py-1 text-sm font-medium text-indigo-500 border border-indigo-500 rounded-lg hover:bg-indigo-500 hover:text-white transition">
                            View
                        </a>

                        @if($order->invoice)
                            <a href="{{ route('buyer.invoices.show', $order->invoice) }}" class="inline-block px-3 py-1 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-200 transition">
                                View Invoice
                            </a>
                            {{-- @if($order->invoice->status === 'unpaid')
                                <a href="#" class="inline-block px-3 py-1 text-sm font-medium text-green-600 border border-green-500 rounded-lg hover:bg-green-50 transition">
                                    Pay Invoice
                                </a>
                            @endif --}}
                        @endif

                        @if($order->status === 'pending')
                            <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="inline-block px-3 py-1 text-sm font-medium text-red-500 border border-red-500 rounded-lg hover:bg-red-500 hover:text-white transition"
                                    onclick="return confirm('Are you sure you want to cancel this order?');">
                                    Cancel
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                data-toggle="order-details"
                                data-target="#order-details-{{ $order->id }}"
                                class="inline-block px-3 py-1 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-200 transition">
                            Details
                        </button>
                    </td>
                </tr>
                {{-- Dropdown details row --}}
                <tr id="order-details-{{ $order->id }}" class="hidden">
                    <td colspan="8" class="bg-gray-50 px-6 py-4">
                        <div class="space-y-3">
                            @forelse($order->items as $item)
                                @php
                                    $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                                    $image = $placeholder;
                                    if (!empty($item->productVariant) && !empty($item->productVariant->image_signed_url)) {
                                        $image = $item->productVariant->image_signed_url;
                                    } elseif (!empty($item->product) && !empty($item->product->image_signed_url)) {
                                        $image = $item->product->image_signed_url;
                                    }
                                @endphp
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4 min-w-0">
                                        <div class="w-12 h-12 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center">
                                            <img src="{{ $image }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-gray-800 truncate">{{ $item->product_name }}</div>
                                            <div class="text-xs text-gray-500">Qty: {{ $item->quantity }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-700">₱{{ number_format($item->unit_price, 2) }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-gray-500">No items for this order.</div>
                            @endforelse
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500 text-sm">
                        No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        {{-- Table Footer with Info --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-t border-gray-200">
            <div class="text-sm text-gray-700">
                @if($orders->total() > 0)
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                @else
                    No orders found
                @endif
            </div>
            <div class="mt-2 sm:mt-0">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
    <script>
      // Toggle advanced filters
      const toggleBtn = document.getElementById('toggle-order-filters');
      const content = document.getElementById('order-filters-content');
      toggleBtn?.addEventListener('click', () => {
        content?.classList.toggle('hidden');
        const icon = toggleBtn.querySelector('svg');
        if (icon) icon.classList.toggle('rotate-180');
      });
      // Per-page autosubmit
      document.getElementById('orders-per-page')?.addEventListener('change', function(){
        this.form?.submit();
      });
      document.addEventListener('click', function(e){
        const btn = e.target.closest('[data-toggle="order-details"]');
        if (!btn) return;
        const target = btn.getAttribute('data-target');
        if (!target) return;
        const row = document.querySelector(target);
        if (!row) return;
        row.classList.toggle('hidden');
      });
    </script>
    </div>
</div>
@endsection
