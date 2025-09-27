@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Pending Wallet Top-Ups</h1>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="border-b px-4 py-3 font-semibold">Filters</div>
        <div class="p-4">
            <form id="filters" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">User ID</label>
                    <input type="number" name="user_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">From</label>
                    <input type="date" name="from" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">To</label>
                    <input type="date" name="to" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Amount Min</label>
                    <input type="number" step="0.01" name="min_amount" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Amount Max</label>
                    <input type="number" step="0.01" name="max_amount" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div class="md:col-span-3 lg:col-span-5">
                    <button type="button" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" onclick="loadPending()">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="bg-white shadow rounded-lg">
        <div class="border-b px-4 py-3 font-semibold">Pending Requests</div>
        <div class="p-4">
            <div id="pending-table" class="text-gray-600">Loading...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadPending(pageUrl = '{{ route('dashboard.admin.wallet-topups.pending') }}') {
        const params = new URLSearchParams(new FormData(document.getElementById('filters')));
        const url = pageUrl + (pageUrl.includes('?') ? '&' : '?') + params.toString();
        const res = await fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
        const json = await res.json();
        const items = json.data.data || json.data;
        const container = document.getElementById('pending-table');
        if (!items || items.length === 0) {
            container.innerHTML = '<p class="text-sm text-gray-500">No pending top-up requests.</p>';
            return;
        }

        let html = `
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">ID</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">User</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Reference</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Amount</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Requested At</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Receipt</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">`;

        for (const t of items) {
            const approveUrl = `{{ url('/dashboard/admin/wallet-topups') }}/${t.id}/approve`;
            const rejectUrl = `{{ url('/dashboard/admin/wallet-topups') }}/${t.id}/reject`;

            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">${t.id}</td>
                    <td class="px-4 py-2">${t.user?.email ?? t.user_id}</td>
                    <td class="px-4 py-2">${t.reference}</td>
                    <td class="px-4 py-2 font-semibold text-green-600">PHP ${Number(t.amount).toFixed(2)}</td>
                    <td class="px-4 py-2">${t.requested_at ?? '-'}</td>
                    <td class="px-4 py-2">${t.receipt_path ? `<a href="/storage/${t.receipt_path}" target="_blank" class="text-indigo-600 hover:underline">View</a>` : '-'}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700" onclick="approve(${t.id}, '${approveUrl}')">Approve</button>
                        <button class="px-3 py-1 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700" onclick="reject(${t.id}, '${rejectUrl}')">Reject</button>
                    </td>
                </tr>`;
        }

        html += `</tbody></table></div>`;
        container.innerHTML = html;
    }

    async function approve(id, url) {
        if (!confirm('Approve this top-up?')) return;
        const res = await fetch(url, {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}});
        const json = await res.json();
        alert(json.message || 'Approved');
        loadPending();
    }

    async function reject(id, url) {
        const notes = prompt('Enter rejection notes (optional):');
        if (notes === null) return;
        const res = await fetch(url, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json'},
            body: JSON.stringify({notes})
        });
        const json = await res.json();
        alert(json.message || 'Rejected');
        loadPending();
    }

    document.addEventListener('DOMContentLoaded', () => loadPending());
</script>
@endpush
