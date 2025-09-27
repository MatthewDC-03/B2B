@extends('layouts.main')

@section('main-content')
<div class="flex">
<x-supplier-vertical-navbar />
    <div class=" p-6" >

{{-- Overview Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <x-analytics.numerical
    :data="$totalProducts ?? 0"
    image="svg/box.svg"
    placeholder="Total Products"
    color="indigo"
    />
    <x-analytics.numerical
    :data="$pendingOrders ?? 0"
    image="svg/clock.svg"
    placeholder="Pending"
    color="yellow"
    />
    <x-analytics.numerical
    :data="$unitsSold ?? 0"
    image="svg/tag.svg"
    placeholder="Units Sold"
    color="red"
    />
</div>
    </div>
</div>

{{-- Seller-side chat component (uses order-based chat). --}}
    <x-chat-sellers
        :sellers="\App\Models\Order::with(['seller','buyer'])->where('seller_id', auth()->id())->latest()->get()"
        :buyer-id="auth()->id()"
    />

@endsection
