@extends('layouts.main')
<x-user-navbar :products="$products ?? []"/>

@section('main-content')
<div class="flex">
    {{-- Buyer vertical navbar --}}
    @include('components.buyer-vertical-navbar')

    <div class="flex-1 px-4 md:px-8 py-6 max-w-7xl mx-auto w-full">
        <nav class="mb-4 text-sm" aria-label="Breadcrumb">
            <ol class="list-reset flex text-gray-500">
                <li><a href="{{ route('buyer.dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
                <li class="mx-2">/</li>
                <li><a href="{{ route('wallet.index') }}" class="hover:text-gray-700">Wallet</a></li>
                <li class="mx-2">/</li>
                <li class="text-gray-700 font-medium">Top-Up</li>
            </ol>
        </nav>

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Wallet Top-Up</h1>
            <a href="{{ route('wallet.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-lg shadow hover:bg-gray-200">Back to Wallet</a>
        </div>

        @include('wallet.topups._content')
    </div>
</div>
@endsection
