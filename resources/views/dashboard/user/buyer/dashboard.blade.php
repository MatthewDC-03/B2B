@extends('layouts.main')
<x-user-navbar :products="$products ?? []"/>

@section('main-content')
<div class="flex w-full h-screen pt-24 p-4">
    {{-- Buyer vertical navbar --}}
    @include('components.buyer-vertical-navbar')

    <div class="flex-1 px-4 md:px-8 py-6 max-w-7xl mx-auto w-full">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-500">Orders</div>
                <div class="text-3xl font-bold">—</div>
                <a href="{{ route('buyer.orders.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">View orders</a>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-500">Invoices</div>
                <div class="text-3xl font-bold">—</div>
                <a href="{{ route('buyer.invoices.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">View invoices</a>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-500">Wallet Balance</div>
                <div class="text-3xl font-bold">—</div>
                <a href="{{ route('wallet.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">Go to Wallet</a>
            </div>
        </div>
    </div>
</div>
@endsection
