@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header with Back Button --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard.admin.audit-logs.index') }}" class="text-indigo-600 hover:text-indigo-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Audit Log Details</h1>
                <p class="text-gray-600 mt-1">Log ID: {{ $log->id }} | {{ $log->created_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
        <div>
            <span class="px-4 py-2 text-sm font-semibold rounded-full bg-indigo-100 text-indigo-800">
                {{ $log->action }}
            </span>
        </div>
    </div>

    {{-- Log Overview --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Actor Information --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Actor Information</h2>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Actor Type</label>
                    <p class="text-gray-900 mt-1">
                        <span class="px-3 py-1 text-sm font-semibold rounded-full 
                            @if($log->actor_type === 'admin') bg-purple-100 text-purple-800
                            @elseif($log->actor_type === 'user') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($log->actor_type) }}
                        </span>
                    </p>
                </div>
                
                @if($log->actor_type === 'admin' && $log->admin)
                    <div>
                        <label class="text-sm font-medium text-gray-600">Admin Email</label>
                        <p class="text-gray-900 mt-1">{{ $log->admin->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Admin Name</label>
                        <p class="text-gray-900 mt-1">{{ $log->admin->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Admin ID</label>
                        <p class="text-gray-900 mt-1">#{{ $log->admin_id }}</p>
                    </div>
                @elseif($log->actor_type === 'user' && $log->user)
                    <div>
                        <label class="text-sm font-medium text-gray-600">Company Name</label>
                        <p class="text-gray-900 mt-1">{{ $log->user->companyname ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">User Email</label>
                        <p class="text-gray-900 mt-1">{{ $log->user->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">User ID</label>
                        <p class="text-gray-900 mt-1">#{{ $log->user_id }}</p>
                    </div>
                @else
                    <div>
                        <label class="text-sm font-medium text-gray-600">Actor</label>
                        <p class="text-gray-900 mt-1">System</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Action Information --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Action Information</h2>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Action</label>
                    <p class="text-gray-900 mt-1">
                        <span class="px-2 py-1 text-sm font-semibold rounded bg-indigo-100 text-indigo-800">
                            {{ $log->action }}
                        </span>
                    </p>
                </div>
                @if($log->description)
                <div>
                    <label class="text-sm font-medium text-gray-600">Description</label>
                    <p class="text-gray-900 mt-1">{{ $log->description }}</p>
                </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-600">Entity Type</label>
                    <p class="text-gray-900 mt-1">{{ $log->entity_type ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Entity ID</label>
                    <p class="text-gray-900 mt-1">{{ $log->entity_id ? '#' . $log->entity_id : 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Timestamp</label>
                    <p class="text-gray-900 mt-1">{{ $log->created_at->format('M d, Y H:i:s') }}</p>
                    <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        {{-- Request Information --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Request Information</h2>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Source</label>
                    <p class="text-gray-900 mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if($log->source === 'web') bg-blue-100 text-blue-800
                            @elseif($log->source === 'api') bg-green-100 text-green-800
                            @elseif($log->source === 'mobile') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ strtoupper($log->source ?? 'WEB') }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">IP Address</label>
                    <p class="text-gray-900 mt-1 font-mono text-sm">{{ $log->ip_address }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">User Agent</label>
                    <p class="text-gray-900 mt-1 text-xs break-all">{{ $log->user_agent ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Changes Comparison --}}
    @if($log->old_values || $log->new_values)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Old Values --}}
        @if($log->old_values)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Old Values
            </h2>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                @if(is_array($log->old_values))
                    <dl class="space-y-2">
                        @foreach($log->old_values as $key => $value)
                        <div class="flex justify-between py-2 border-b border-red-100 last:border-0">
                            <dt class="text-sm font-medium text-gray-700">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                            <dd class="text-sm text-gray-900 font-mono">
                                @if(is_bool($value))
                                    {{ $value ? 'true' : 'false' }}
                                @elseif(is_null($value))
                                    <span class="text-gray-400">null</span>
                                @elseif(is_array($value))
                                    <pre class="text-xs">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                @else
                                    {{ $value }}
                                @endif
                            </dd>
                        </div>
                        @endforeach
                    </dl>
                @else
                    <pre class="text-sm text-gray-900 overflow-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                @endif
            </div>
        </div>
        @endif

        {{-- New Values --}}
        @if($log->new_values)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                New Values
            </h2>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                @if(is_array($log->new_values))
                    <dl class="space-y-2">
                        @foreach($log->new_values as $key => $value)
                        <div class="flex justify-between py-2 border-b border-green-100 last:border-0">
                            <dt class="text-sm font-medium text-gray-700">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                            <dd class="text-sm text-gray-900 font-mono">
                                @if(is_bool($value))
                                    {{ $value ? 'true' : 'false' }}
                                @elseif(is_null($value))
                                    <span class="text-gray-400">null</span>
                                @elseif(is_array($value))
                                    <pre class="text-xs">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                @else
                                    {{ $value }}
                                @endif
                            </dd>
                        </div>
                        @endforeach
                    </dl>
                @else
                    <pre class="text-sm text-gray-900 overflow-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                @endif
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Changes Summary --}}
    @if($log->old_values && $log->new_values && is_array($log->old_values) && is_array($log->new_values))
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Changes Summary</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Field</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Old Value</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">→</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">New Value</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $allKeys = array_unique(array_merge(array_keys($log->old_values), array_keys($log->new_values)));
                    @endphp
                    @foreach($allKeys as $key)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ ucwords(str_replace('_', ' ', $key)) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                            @if(isset($log->old_values[$key]))
                                @if(is_bool($log->old_values[$key]))
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded">{{ $log->old_values[$key] ? 'true' : 'false' }}</span>
                                @elseif(is_null($log->old_values[$key]))
                                    <span class="text-gray-400">null</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded">{{ $log->old_values[$key] }}</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <svg class="w-5 h-5 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                            @if(isset($log->new_values[$key]))
                                @if(is_bool($log->new_values[$key]))
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded">{{ $log->new_values[$key] ? 'true' : 'false' }}</span>
                                @elseif(is_null($log->new_values[$key]))
                                    <span class="text-gray-400">null</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded">{{ $log->new_values[$key] }}</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Raw Data (for debugging) --}}
    <div class="bg-white rounded-lg shadow p-6">
        <details>
            <summary class="text-lg font-semibold text-gray-900 cursor-pointer hover:text-indigo-600">
                Raw Log Data (Click to expand)
            </summary>
            <div class="mt-4 bg-gray-50 rounded-lg p-4">
                <pre class="text-xs text-gray-900 overflow-auto">{{ json_encode($log->toArray(), JSON_PRETTY_PRINT) }}</pre>
            </div>
        </details>
    </div>
</div>
@endsection
