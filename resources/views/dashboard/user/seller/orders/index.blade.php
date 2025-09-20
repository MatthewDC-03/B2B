@extends('layouts.main')

@section('main-content')
<div class="container mx-auto pt-24">
    <h1 class="text-3xl font-bold mb-6">My Orders</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <p class="text-gray-500 text-center">You have not placed any orders yet.</p>
    @else
        <table class="min-w-full bg-white rounded shadow overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 text-left">Order #</th>
                    <th class="py-2 px-4 text-left">Seller</th>
                    <th class="py-2 px-4 text-left">Total Amount</th>
                    <th class="py-2 px-4 text-left">Status</th>
                    <th class="py-2 px-4 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="border-b">
                    <td class="py-2 px-4">{{ $order->order_number }}</td>
                    <td class="py-2 px-4">{{ $order->seller->companyname ?? 'N/A' }}</td>
                    <td class="py-2 px-4">₱{{ number_format($order->total_amount, 2) }}</td>
                    <td class="py-2 px-4 capitalize">{{ $order->status }}</td>
                    <td class="py-2 px-4">
                        <a href="{{ route('buyer.orders.show', ['id' => auth()->id(), 'order' => $order]) }}" class="text-blue-500 hover:underline">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
