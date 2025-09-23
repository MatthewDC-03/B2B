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

    <!-- Bulk Delete Toolbar: separate form to avoid nested forms issue -->
    <form id="bulkDeleteForm" method="POST" action="{{ route('notifications.bulkDelete', ['id' => auth()->id()]) }}" class="mb-4">
        @csrf
        @method('DELETE')
        <div class="flex items-center gap-4">
            <label class="inline-flex items-center gap-2 text-sm">
                <input id="selectAll" type="checkbox" class="rounded">
                <span>Select All</span>
            </label>
            <button type="submit"
                    class="px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-600 transition"
                    onclick="return confirm('Are you sure you want to delete the selected notifications?');">
                Delete Selected
            </button>
        </div>
    </form>

    <div class="bg-white shadow-lg rounded-lg divide-y">
        @forelse($notifications as $notification)
            <div class="p-4 flex justify-between items-center {{ $notification->is_read ? '' : 'bg-indigo-50 font-semibold' }}">
                <div class="flex items-start space-x-3">
                    <!-- Checkbox associated with bulkDeleteForm -->
                    <input type="checkbox" name="notifications[]" value="{{ $notification->id }}" class="mt-1" form="bulkDeleteForm">

                    <div>
                        <p class="text-gray-800">{{ $notification->message }}</p>
                        <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div class="flex space-x-2">
                    @if(!$notification->is_read)
                        <form method="POST" action="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 text-sm bg-indigo-500 text-white rounded-full shadow hover:bg-indigo-600 transition">
                                Mark as Read
                            </button>
                        </form>
                    @endif
                    <!-- Single Delete -->
                    <form method="POST" action="{{ route('notifications.destroy', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                          onsubmit="return confirm('Are you sure you want to delete this notification?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 text-sm bg-red-500 text-white rounded-full shadow hover:bg-red-600 transition">
                            ✕
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-4 text-gray-500">You don’t have any notifications yet.</div>
        @endforelse
    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ url('user/' . auth()->id()) }}"
           class="inline-block px-4 py-2 my-4 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>

@push('scripts')
<script>
  // Simple Select All behavior for the bulk checkboxes
  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function() {
      document.querySelectorAll('input[name="notifications[]"][form="bulkDeleteForm"]').forEach(cb => {
        cb.checked = selectAll.checked;
      });
    });
  }
</script>
@endpush
@endsection
