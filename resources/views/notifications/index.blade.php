@extends('layouts.main')

@section('main-content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6 text-indigo-500">Notifications</h1>

    <!-- Flash message -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Bulk Delete controls are provided by the shared partial -->

    @include('notifications._list', ['notifications' => $notifications])

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ url('user/' . auth()->id()) }}"
           class="inline-block px-4 py-2 my-4 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Pagination is rendered by the shared partial -->
</div>

@push('scripts')
    {{-- Scripts come from the shared partial --}}
@endpush
@endsection
