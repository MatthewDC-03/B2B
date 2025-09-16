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

    <!-- Notifications Card -->
    <div class="bg-white shadow-lg rounded-lg divide-y">
        @forelse($notifications as $notification)
            <div class="p-4 flex justify-between items-center {{ $notification->is_read ? '' : 'bg-indigo-50 font-semibold' }}">
                <div>
                    <p class="text-gray-800">{{ $notification->message }}</p>
                    <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                <div>
                    @if(!$notification->is_read)
                        <form method="POST" action="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 text-sm bg-indigo-500 text-white rounded-full shadow hover:bg-indigo-600 transition">
                                Mark as Read
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-4 text-gray-500">You don’t have any notifications yet.</div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
