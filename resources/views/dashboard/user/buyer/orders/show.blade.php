@extends('layouts.main')

@section('main-content')
<div class="container">
    <h2>Order #{{ $order->id }}</h2>

    <p><strong>Seller:</strong> {{ $order->seller->companyname }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Total:</strong> {{ number_format($order->total_amount, 2) }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}</p>

    <h4>Items</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
</div>
@endsection
