@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-indigo-600 mb-6">Supplier Orders</h1>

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

    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('seller.dashboard') }}"
           class="inline-block px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-500 rounded-lg hover:bg-indigo-50">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Filters / Search / Sort --}}
    <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-3">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="">All</option>
                @foreach(['pending','confirmed','rejected','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Date From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Date To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm text-gray-600 mb-1">Search (Order # or Buyer)</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g., ORD-..., buyer company/email" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Sort</label>
            <select name="sort" class="w-full border rounded px-3 py-2">
                <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
                <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Apply</button>
        </div>
    </form>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-indigo-500 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Order #</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Buyer</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Date</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Total</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold">Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $order->order_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $order->buyer->companyname ?? $order->buyer->email ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-sm text-right font-semibold text-gray-800">₱{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            <x-status-badge :status="$order->status" />
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="{{ route('seller.orders.show', $order) }}"
                               class="inline-block px-3 py-1 text-sm font-medium text-indigo-500 border border-indigo-500 rounded-lg hover:bg-indigo-500 hover:text-white transition">
                                View
                            </a>
                            <button type="button"
                                    data-toggle="order-details"
                                    data-target="#order-details-{{ $order->id }}"
                                    class="inline-block px-3 py-1 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-200 transition">
                                Details
                            </button>

                            <a href="#"
                               class="inline-block px-3 py-1 text-sm font-medium text-yellow-700 border border-yellow-400 rounded-lg hover:bg-yellow-50 transition">
                                Message
                            </a>

                            @if($order->invoice)
                                <a href="{{ route('seller.invoices.show', $order->invoice) }}"
                                   class="inline-block px-3 py-1 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-200 transition">
                                    View Invoice
                                </a>
                            @endif
                        </td>
                    </tr>
                    {{-- Dropdown details row --}}
                    <tr id="order-details-{{ $order->id }}" class="hidden">
                        <td colspan="6" class="bg-gray-50 px-6 py-4">
                            <div class="space-y-3">
                                @forelse($order->items as $item)
                                    @php
                                        $image = optional(optional($item->product)->images->first())->image_url ?? null;
                                    @endphp
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-4 min-w-0">
                                            <div class="w-12 h-12 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center">
                                                @if($image)
                                                    <img src="{{ $image }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover"/>
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Image</div>
                                                @endif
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
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">No orders to show.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4">
            {{ $orders->links() }}
        </div>
    </div>
    <script>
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
@endsection
