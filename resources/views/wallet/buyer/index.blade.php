@extends('layouts.main')
<x-user-navbar :products="$products ?? []"/>


@section('main-content')
<div class="flex h-screen pt-24 p-4 ">

    {{-- Buyer vertical navbar --}}
    @include('components.buyer-vertical-navbar')

    <div class="flex-1 px-4 md:px-8 py-6 max-w-7xl mx-auto w-full">
        <nav class="mb-4 text-sm" aria-label="Breadcrumb">
            <ol class="list-reset flex text-gray-500">
                <li><a href="{{ route('buyer.dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
                <li class="mx-2">/</li>
                <li class="text-gray-700 font-medium">Wallet</li>
            </ol>
        </nav>

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">My Wallet</h1>
            <a href="{{ route('wallet.topups.page') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700">Submit Top-Up Request</a>
        </div>

        {{-- Balance card --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-gray-500">Current Balance</div>
                    <div class="text-3xl font-bold">₱ {{ number_format($wallet->balance, 2) }}</div>
                </div>
                <div class="text-sm text-gray-500">
                    Currency: <span class="font-medium">{{ $wallet->currency ?? 'PHP' }}</span>
                </div>
            </div>
        </div>

        {{-- Transactions --}}
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">Transaction History</h2>
                <div class="flex items-center gap-3">
                    <select id="tx-type" class="px-3 py-2 border border-gray-300 rounded text-sm">
                        <option value="">All Types</option>
                        <option value="topup">Top-up</option>
                        <option value="payment">Payment</option>
                        <option value="refund">Refund</option>
                    </select>
                    <select id="tx-status" class="px-3 py-2 border border-gray-300 rounded text-sm">
                        <option value="">All Status</option>
                        <option value="success">Success</option>
                        <option value="failed">Failed</option>
                        <option value="pending">Pending</option>
                    </select>
                    <input id="tx-from" type="date" class="px-3 py-2 border border-gray-300 rounded text-sm" />
                    <input id="tx-to" type="date" class="px-3 py-2 border border-gray-300 rounded text-sm" />
                    <input id="tx-ref" type="text" placeholder="Reference" class="px-3 py-2 border border-gray-300 rounded text-sm" />
                    <select id="tx-per-page" class="px-3 py-2 border border-gray-300 rounded text-sm">
                        <option value="10">10</option>
                        <option value="20" selected>20</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                    </select>
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700" onclick="loadUserTx()">Apply</button>
                </div>
            </div>
            <div id="buyer-tx-table" class="text-gray-600">
                <div class="animate-pulse">
                    <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadUserTx() {
        const container = document.getElementById('buyer-tx-table');
        const params = new URLSearchParams();
        const type = document.getElementById('tx-type').value;
        const status = document.getElementById('tx-status').value;
        const from = document.getElementById('tx-from').value;
        const to = document.getElementById('tx-to').value;
        const reference = document.getElementById('tx-ref').value.trim();
        const perPage = document.getElementById('tx-per-page').value;
        if (type) params.set('type', type);
        if (status) params.set('status', status);
        if (from) params.set('from', from);
        if (to) params.set('to', to);
        if (reference) params.set('reference', reference);
        params.set('per_page', perPage);
        const url = `{{ route('wallet.transactions') }}?` + params.toString();
        container.innerHTML = `
            <div class="animate-pulse">
                <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
            </div>`;
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error(await res.text());
            const json = await res.json();
            const page = json.transactions;
            const items = page.data || [];
            if (!items.length) {
                container.innerHTML = '<p class="text-sm text-gray-500">No transactions found.</p>';
                return;
            }
            let html = `
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Date</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Status</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Amount</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Payment Ref</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Tracking ID</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Receipt</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">`;
            for (const t of items) {
                const amountClass = t.type === 'payment' ? 'text-red-600' : 'text-green-600';
                const sign = t.type === 'payment' ? '-' : '+';
                const detailUrl = `{{ route('wallet.transactions.show', ':id') }}`.replace(':id', t.id);
                const hasReceipt = t.receipts && t.receipts.length > 0;
                html += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">${t.created_at}</td>
                        <td class="px-4 py-2 capitalize">${t.type}</td>
                        <td class="px-4 py-2">${t.status}</td>
                        <td class="px-4 py-2 ${amountClass}">${sign} ₱ ${Number(t.amount).toFixed(2)}</td>
                        <td class="px-4 py-2 text-xs text-gray-500">${t.payment_reference ?? '—'}</td>
                        <td class="px-4 py-2 text-xs text-gray-500">${t.reference ?? '—'}</td>
                        <td class="px-4 py-2 text-sm">${hasReceipt ? `<a href="${detailUrl}" class="text-indigo-600 hover:text-indigo-800">View</a>` : '—'}</td>
                        <td class="px-4 py-2">
                            <a href="${detailUrl}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View Details</a>
                        </td>
                    </tr>`;
            }
            html += `</tbody></table></div>`;
            container.innerHTML = html;
        } catch (e) {
            container.innerHTML = `<pre class="text-red-600 text-xs whitespace-pre-wrap">${e?.message || 'Failed to load transactions'}</pre>`;
        }
    }
    document.addEventListener('DOMContentLoaded', () => loadUserTx());
</script>
@endpush
