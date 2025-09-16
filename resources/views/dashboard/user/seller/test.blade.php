@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Supplier Dashboard</h1>

    {{-- Overview Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <h2 class="text-lg font-semibold">Total Products</h2>
            {{-- <p class="text-3xl font-bold text-indigo-600">{{ $totalProducts }}</p> --}}
        </div>

        <div class="bg-white shadow rounded-lg p-6 text-center">
            <h2 class="text-lg font-semibold">Pending Orders</h2>
            {{-- <p class="text-3xl font-bold text-indigo-600">{{ $pendingOrders }}</p> --}}
        </div>

        <div class="bg-white shadow rounded-lg p-6 text-center">
            <h2 class="text-lg font-semibold">Units Sold</h2>
            {{-- <p class="text-3xl font-bold text-indigo-600">{{ $unitsSold }}</p> --}}
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('seller.products.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-semibold">📦 Manage Products</h2>
            <p class="text-sm mt-2">Add, edit, or remove products in your catalog.</p>
        </a>

        <a href="{{ route('seller.orders.index') }}" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-semibold">🛒 Manage Orders</h2>
            <p class="text-sm mt-2">View and process buyer orders.</p>
        </a>

        <a href="#" class="bg-yellow-500 hover:bg-yellow-600 text-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-semibold">📊 Analytics</h2>
            <p class="text-sm mt-2">Check sales performance and trends.</p>
        </a>
    </div>
</div>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">
        Logout
    </button>
</form>

{{-- Seller-side chat component (uses order-based chat). --}}
    <x-chat-sellers
        :sellers="\App\Models\Order::with(['seller','buyer'])->where('seller_id', auth()->id())->latest()->get()"
        :buyer-id="auth()->id()"
    />

@endsection
