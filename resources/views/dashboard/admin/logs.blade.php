{{-- filepath: resources/views/dashboard/admin/logs.blade.php --}}
@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">User Logs</h2>
    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">User ID</th>
                <th class="px-4 py-2 border">Action</th>
                <th class="px-4 py-2 border">Timestamp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td class="px-4 py-2 border">{{ $log->id }}</td>
                <td class="px-4 py-2 border">
                    {{ $log->user_id === null ? 'admin' : $log->user_id }}
                </td>
                <td class="px-4 py-2 border">{{ $log->action }}</td>
                <td class="px-4 py-2 border">{{ $log->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection