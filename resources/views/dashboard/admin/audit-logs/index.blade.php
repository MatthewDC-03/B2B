@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Unified Audit Logs</h1>
        <p class="text-gray-600 mt-1">Track all admin and user activity across the platform</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('dashboard.admin.audit-logs.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="IP, email, company..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Actor Type</label>
                <select name="actor_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Types</option>
                    @foreach($actorTypes as $type)
                        <option value="{{ $type }}" {{ request('actor_type') === $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                <select name="action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                            {{ $action }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Entity Type</label>
                <select name="entity_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Types</option>
                    @foreach($entityTypes as $type)
                        <option value="{{ $type }}" {{ request('entity_type') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Apply
                </button>
                <a href="{{ route('dashboard.admin.audit-logs.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>


    {{-- Audit Logs Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                @if($log->actor_type === 'admin' && $log->admin)
                                    {{ $log->admin->email }}
                                @elseif($log->actor_type === 'user' && $log->user)
                                    {{ $log->user->companyname ?? $log->user->email }}
                                @else
                                    System
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($log->actor_type === 'admin') bg-purple-100 text-purple-800
                                    @elseif($log->actor_type === 'user') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($log->actor_type) }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $log->entity_type }} #{{ $log->entity_id }}
                        </td>
                        <td class="px-6 py-4">
                            @if($log->description)
                                <p class="text-sm text-gray-600 truncate max-w-xs" title="{{ $log->description }}">
                                    {{ $log->description }}
                                </p>
                            @elseif($log->old_values || $log->new_values)
                                <button onclick="showChanges({{ $log->id }})" class="text-sm text-indigo-600 hover:text-indigo-900">
                                    View Changes
                                </button>
                            @else
                                <span class="text-sm text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $log->ip_address }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $log->created_at->format('M d, Y H:i') }}
                            <div class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('dashboard.admin.audit-logs.show', $log->id) }}" 
                               class="text-indigo-600 hover:text-indigo-900">Details</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No audit logs found. Try adjusting your filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $logs->links() }}
        </div>
    </div>
</div>

{{-- Changes Modal --}}
<div id="changesModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl w-full mx-4">
        <h2 class="text-xl font-bold mb-4">Audit Log Changes</h2>
        <div id="changesContent" class="space-y-4">
            <!-- Content will be loaded dynamically -->
        </div>
        <button onclick="closeChangesModal()" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Close
        </button>
    </div>
</div>

@push('scripts')
<script>
const logsData = @json($logs->items());

function showChanges(logId) {
    const log = logsData.find(l => l.id === logId);
    if (!log) return;
    
    let html = '';
    
    if (log.old_values) {
        html += '<div><h3 class="font-semibold text-gray-900 mb-2">Old Values:</h3>';
        html += '<pre class="bg-gray-100 p-3 rounded text-sm overflow-auto">' + JSON.stringify(log.old_values, null, 2) + '</pre></div>';
    }
    
    if (log.new_values) {
        html += '<div><h3 class="font-semibold text-gray-900 mb-2">New Values:</h3>';
        html += '<pre class="bg-gray-100 p-3 rounded text-sm overflow-auto">' + JSON.stringify(log.new_values, null, 2) + '</pre></div>';
    }
    
    if (log.user_agent) {
        html += '<div><h3 class="font-semibold text-gray-900 mb-2">User Agent:</h3>';
        html += '<p class="text-sm text-gray-600">' + log.user_agent + '</p></div>';
    }
    
    document.getElementById('changesContent').innerHTML = html;
    document.getElementById('changesModal').classList.remove('hidden');
    document.getElementById('changesModal').classList.add('flex');
}

function closeChangesModal() {
    document.getElementById('changesModal').classList.add('hidden');
    document.getElementById('changesModal').classList.remove('flex');
}

// Close modal on click outside
document.addEventListener('click', function(e) {
    if (e.target.id === 'changesModal') {
        closeChangesModal();
    }
});
</script>
@endpush
@endsection
