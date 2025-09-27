@extends('layouts.main')

@section('main-content')
<div class="w-full overflow-hidden flex min-h-screen bg-[#F1F5F9]">
    <x-supplier-vertical-navbar />
    <div class="p-4 w-full">
        <div class="container mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-indigo-500">Notifications</h1>

            @include('notifications._list', ['notifications' => $notifications])

            <div class="mb-4">
                <a href="{{ route('seller.dashboard', ['seller_id' => auth()->id()]) }}"
                   class="inline-block px-4 py-2 my-4 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
