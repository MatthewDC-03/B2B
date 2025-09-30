@extends('layouts.main')

@section('main-content')
<div class="w-full overflow-hidden flex min-h-screen bg-[#F1F5F9]">
    <x-supplier-vertical-navbar />
    <div class="p-4 w-full">
        <div class="container mx-auto">

            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-indigo-500">Notifications</h1>
                <a href="{{ route('seller.dashboard') }}"
                   class="inline-block px-4 py-2 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
                    ← Back to Dashboard
                </a>
            </div>

            @include('notifications._list', ['notifications' => $notifications])

        </div>
    </div>
</div>
@endsection
