@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h2 class="text-2xl font-bold text-indigo-500 mb-6">My Orders</h2>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-indigo-500 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Order #</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Seller</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Total</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold">Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold">Date</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-indigo-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">#{{ $order->id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $order->seller->companyname ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-right font-semibold text-gray-800">₱{{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-6 py-4 text-center">
                        @switch($order->status)
                            @case('pending')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                @break
                            @case('paid')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-green-100 text-green-800">Paid</span>
                                @break
                            @case('shipped')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-indigo-100 text-indigo-800">Shipped</span>
                                @break
                            @case('completed')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-gray-200 text-gray-800">Completed</span>
                                @break
                            @case('cancelled')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-red-100 text-red-800">Cancelled</span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('buyer.orders.show', ['id' => auth()->id(), 'order' => $order->id]) }}"
                           class="inline-block px-4 py-2 text-sm font-medium text-indigo-500 border border-indigo-500 rounded-lg hover:bg-indigo-500 hover:text-white transition">
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">
                        No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
