@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-600 mt-1">Welcome back! Here's what's happening with your platform.</p>
        </div>
        <button onclick="clearCache()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Refresh Stats
        </button>
    </div>

    {{-- User Statistics --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">User Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['users']['total']) }}</p>
                        <p class="text-xs text-gray-500 mt-1">+{{ $stats['users']['new_this_month'] }} this month</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Pending Approval</p>
                        <p class="text-3xl font-bold text-orange-600 mt-2">{{ number_format($stats['users']['pending_approval']) }}</p>
                        <a href="{{ route('dashboard.admin.users.index', ['is_approved' => 0, 'is_activated' => 1]) }}" class="text-xs text-orange-600 hover:text-orange-700 mt-1 inline-block">View pending →</a>
                    </div>
                    <div class="bg-orange-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Buyers</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format($stats['users']['buyers']) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ number_format(($stats['users']['buyers'] / max($stats['users']['total'], 1)) * 100, 1) }}% of total</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Suppliers</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">{{ number_format($stats['users']['suppliers']) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ number_format(($stats['users']['suppliers'] / max($stats['users']['total'], 1)) * 100, 1) }}% of total</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Product & Order Statistics --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Products --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Product Statistics</h2>
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Products</span>
                    <span class="text-2xl font-bold text-gray-900">{{ number_format($stats['products']['total']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Approved</span>
                    <span class="text-lg font-semibold text-green-600">{{ number_format($stats['products']['approved']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Pending Approval</span>
                    <span class="text-lg font-semibold text-orange-600">{{ number_format($stats['products']['pending_approval']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">In Stock</span>
                    <span class="text-lg font-semibold text-blue-600">{{ number_format($stats['products']['in_stock']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Out of Stock</span>
                    <span class="text-lg font-semibold text-red-600">{{ number_format($stats['products']['out_of_stock']) }}</span>
                </div>
            </div>
        </div>

        {{-- Orders --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Statistics</h2>
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Orders</span>
                    <span class="text-2xl font-bold text-gray-900">{{ number_format($stats['orders']['total']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Pending</span>
                    <span class="text-lg font-semibold text-gray-600">{{ number_format($stats['orders']['pending']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Approved</span>
                    <span class="text-lg font-semibold text-blue-600">{{ number_format($stats['orders']['approved']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Completed</span>
                    <span class="text-lg font-semibold text-green-600">{{ number_format($stats['orders']['completed']) }}</span>
                </div>
                <div class="flex justify-between items-center border-t pt-3">
                    <span class="text-gray-900 font-semibold">Total Value</span>
                    <span class="text-xl font-bold text-indigo-600">${{ number_format($stats['orders']['total_value'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Invoice Statistics --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Invoice Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600">Total Invoices</p>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ number_format($stats['invoices']['total']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600">Unpaid</p>
                <p class="text-2xl font-bold text-yellow-600 mt-2">{{ number_format($stats['invoices']['unpaid']) }}</p>
                <p class="text-xs text-gray-500 mt-1">${{ number_format($stats['invoices']['unpaid_amount'], 2) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600">Paid</p>
                <p class="text-2xl font-bold text-green-600 mt-2">{{ number_format($stats['invoices']['paid']) }}</p>
                <p class="text-xs text-gray-500 mt-1">${{ number_format($stats['invoices']['paid_amount'], 2) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600">Overdue</p>
                <p class="text-2xl font-bold text-red-600 mt-2">{{ number_format($stats['invoices']['overdue']) }}</p>
                <a href="{{ route('dashboard.admin.invoices.index', ['status' => 'unpaid']) }}" class="text-xs text-red-600 hover:text-red-700 mt-1 inline-block">View overdue →</a>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Users --}}
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($stats['recent_activity']['recent_users'] as $user)
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-indigo-600 font-medium">{{ substr($user->companyname, 0, 1) }}</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->companyname }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <x-status-badge :status="$user->is_approved ? 'approved' : 'pending'" class="text-xs" />
                            <p class="text-xs text-gray-500 mt-1">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-gray-500">No recent users</div>
                @endforelse
            </div>
            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('dashboard.admin.users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all users →</a>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($stats['recent_activity']['recent_orders'] as $order)
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->buyer->companyname }} → {{ $order->seller->companyname }}</p>
                        </div>
                        <div class="text-right">
                            <x-status-badge :status="$order->status" class="text-xs" />
                            <p class="text-sm font-semibold text-gray-900 mt-1">${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-gray-500">No recent orders</div>
                @endforelse
            </div>
            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('dashboard.admin.orders.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all orders →</a>
            </div>
        </div>
    </div>

    {{-- Recent Audit Logs --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Admin Activity</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($stats['recent_activity']['recent_audit_logs'] as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $log->admin->email ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $log->action }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $log->entity_type }} #{{ $log->entity_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $log->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No recent activity</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            <a href="{{ route('dashboard.admin.audit-logs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all activity →</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function clearCache() {
    if (!confirm('Clear dashboard cache? This will refresh all statistics.')) return;
    
    fetch('{{ route('dashboard.admin.dashboard.clear-cache') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
        console.error('Error:', error);
    });
}
</script>
@endpush
@endsection
