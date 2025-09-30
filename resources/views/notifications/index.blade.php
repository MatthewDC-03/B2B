@extends('layouts.main')

@section('main-content')
<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-indigo-500">Notifications</h1>
        <a href="{{ url('user/' . auth()->id()) }}"
           class="inline-block px-4 py-2 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Flash message -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Bulk Delete controls are provided by the shared partial -->
    @include('notifications._list', ['notifications' => $notifications])

    <!-- Pagination is rendered by the shared partial -->
</div>

@push('scripts')
    {{-- Scripts come from the shared partial --}}
@endpush
@endsection
