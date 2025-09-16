{{-- filepath: resources/views/dashboard/admin/logs.blade.php --}}
@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">System Logs</h2>

    {{-- Scrollable container --}}
    <div class="overflow-x-auto max-h-[600px] border rounded-lg">
        <table class="min-w-full bg-white text-sm border">
            <thead class="bg-gray-100 sticky top-0 z-10">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Actor</th>
                    <th class="px-4 py-2 border">Action</th>
                    <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">IP Address</th>
                    <th class="px-4 py-2 border">User Agent</th>
                    <th class="px-4 py-2 border">Source</th>
                    <th class="px-4 py-2 border">Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $log->id }}</td>
                        <td class="px-4 py-2 border">
                            {{ $log->actor_name ?? ($log->actor_type ? ucfirst($log->actor_type) : 'System') }}
                            @if($log->user_id)
                                (ID: {{ $log->user_id }})
                            @endif
                        </td>
                        <td class="px-4 py-2 border">
                            <span class="font-semibold text-blue-600">{{ ucfirst(str_replace('_',' ', $log->action)) }}</span>
                        </td>
                        <td class="px-4 py-2 border">{{ $log->description ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $log->ip_address ?? 'N/A' }}</td>
                        <td class="px-4 py-2 border truncate max-w-xs" title="{{ $log->user_agent }}">
                            {{ $log->user_agent ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-2 border">{{ ucfirst($log->source) }}</td>
                        <td class="px-4 py-2 border">
                            {{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i:s') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                            No logs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection
