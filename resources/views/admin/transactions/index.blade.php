@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <nav class="mb-4 text-sm" aria-label="Breadcrumb">
        <ol class="list-reset flex text-gray-500">
            <li><a href="{{ route('dashboard.admin.page') }}" class="hover:text-gray-700">Admin Dashboard</a></li>
            <li class="mx-2">/</li>
            <li class="text-gray-700 font-medium">Transaction History</li>
        </ol>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-indigo-600">Wallet Transaction History</h1>
        <span id="tx-count" class="text-sm text-gray-500"></span>
    </div>

    <!-- Advanced Filters -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4 border-b border-gray-200">
            <button id="toggle-filters" type="button" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
                <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
                Advanced Filters
            </button>
        </div>
        <div id="filters-content" class="hidden p-4">
            <form id="filters" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">User ID</label>
                    <input type="number" name="user_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select name="type" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">All</option>
                        <option value="topup">Top-up</option>
                        <option value="payment">Payment</option>
                        <option value="refund">Refund</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">All</option>
                        <option value="success">Success</option>
                        <option value="failed">Failed</option>
                        <option value="pending">Pending</option>
                    </select>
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
                    <label class="block text-sm font-medium text-gray-700">Tracking ID</label>
                    <input type="text" name="reference" placeholder="Search tracking ID" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                </div>
                <div class="md:col-span-3 lg:col-span-6 flex items-end gap-2">
                    <button type="button" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition" onclick="loadTx()">Apply Filters</button>
                    <button type="reset" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition" onclick="loadTx()">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Search Bar -->
    <div class="flex items-center gap-3 mb-4">
        <div class="flex-1">
            <input id="quick-search" type="text" placeholder="Quick search by Company, Company ID, Reference, or Email..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
        </div>
        <div class="flex items-center gap-2">
            <label for="per-page" class="text-sm text-gray-700 whitespace-nowrap">Show:</label>
            <select id="per-page" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="10">10</option>
                <option value="20" selected>20</option>
                <option value="30">30</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4">
            <div id="tx-table" class="text-gray-600">
                <div class="animate-pulse">
                    <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                </div>
            </div>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            <div id="table-info" class="text-sm text-gray-700"></div>
        </div>
    </div>
</div>

<!-- Modal for Meta/Details -->
<div id="tx-modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-40">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
        <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 class="text-lg font-semibold">Transaction Details</h3>
            <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeTxModal()" aria-label="Close">&times;</button>
        </div>
        <div id="tx-modal-body" class="p-4 text-sm text-gray-700 whitespace-pre-wrap"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const indexUrl = `{{ route('dashboard.admin.transactions.index') }}`;

    function openTxModal(content) {
        document.getElementById('tx-modal-body').textContent = content;
        const m = document.getElementById('tx-modal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeTxModal() {
        const m = document.getElementById('tx-modal');
        m.classList.add('hidden');
        m.classList.remove('flex');
        document.getElementById('tx-modal-body').textContent = '';
    }

    async function loadTx(pageUrl = indexUrl) {
        const params = new URLSearchParams(new FormData(document.getElementById('filters')));
        const q = document.getElementById('quick-search')?.value?.trim() || '';
        const perPage = document.getElementById('per-page')?.value || '20';
        if (q) {
            // quick search maps to reference or user fields; backend searches reference via filter
            params.set('reference', q);
        }
        params.set('per_page', perPage);
        const url = pageUrl + (pageUrl.includes('?') ? '&' : '?') + params.toString();
        const container = document.getElementById('tx-table');
        container.innerHTML = `
            <div class="animate-pulse">
                <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
            </div>
        `;
        let res;
        try {
            res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
        } catch (e) {
            container.innerHTML = `<p class="text-red-600 text-sm">Failed to load: ${e?.message || 'Network error'}</p>`;
            return;
        }
        if (!res.ok) {
            const text = await res.text();
            container.innerHTML = `<pre class="text-red-600 text-xs whitespace-pre-wrap">${text}</pre>`;
            return;
        }
        const json = await res.json();
        const page = json.data;
        const items = page.data || [];
        document.getElementById('tx-count').textContent = `${page.total ?? items.length} records`;

        if (!items.length) {
            container.innerHTML = '<p class="text-sm text-gray-500">No transactions found.</p>';
            document.getElementById('table-info').textContent = '';
            return;
        }

        let html = `
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">ID</th>
                        <th class="px-4 py-2 text-left font-medium">User</th>
                        <th class="px-4 py-2 text-left font-medium">Company ID</th>
                        <th class="px-4 py-2 text-left font-medium">Type</th>
                        <th class="px-4 py-2 text-left font-medium text-right">Amount</th>
                        <th class="px-4 py-2 text-left font-medium text-right">Old → New</th>
                        <th class="px-4 py-2 text-left font-medium">Status</th>
                        <th class="px-4 py-2 text-left font-medium">Action By</th>
                        <th class="px-4 py-2 text-left font-medium">Payment Ref</th>
                        <th class="px-4 py-2 text-left font-medium">Tracking ID</th>
                        <th class="px-4 py-2 text-left font-medium">Timestamp</th>
                        <th class="px-4 py-2 text-left font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">`;

        for (const t of items) {
            const statusClass = t.status === 'success' ? 'bg-green-100 text-green-800' : (t.status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800');
            const detailUrl = `{{ route('dashboard.admin.transactions.show', ':id') }}`.replace(':id', t.id);
            const paymentRef = t.payment_reference ? `<span class="font-medium">${t.payment_reference}</span>` : '-';
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">${t.id}</td>
                    <td class="px-4 py-2">${t.user?.companyname ?? t.user?.email ?? t.user_id}</td>
                    <td class="px-4 py-2">${t.user?.company_id ?? '-'}</td>
                    <td class="px-4 py-2 capitalize">${t.type}</td>
                    <td class="px-4 py-2 text-right font-semibold">₱${Number(t.amount).toFixed(2)}</td>
                    <td class="px-4 py-2 text-right text-xs">₱${Number(t.old_balance ?? 0).toFixed(2)} → ₱${Number(t.new_balance ?? 0).toFixed(2)}</td>
                    <td class="px-4 py-2"><span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${t.status}</span></td>
                    <td class="px-4 py-2 text-xs">${t.admin?.email ?? '-'}</td>
                    <td class="px-4 py-2 text-xs">${paymentRef}</td>
                    <td class="px-4 py-2 text-xs text-gray-500">${t.reference ?? '-'}</td>
                    <td class="px-4 py-2 text-xs">${t.created_at}</td>
                    <td class="px-4 py-2">
                        <a href="${detailUrl}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
                    </td>
                </tr>`;
        }

        html += `</tbody></table></div>`;
        container.innerHTML = html;

        // Table info
        const fromItem = page.from ?? 0;
        const toItem = page.to ?? items.length;
        const total = page.total ?? items.length;
        document.getElementById('table-info').textContent = total ? `Showing ${fromItem} to ${toItem} of ${total} transactions` : '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Toggle filters
        const toggleFiltersBtn = document.getElementById('toggle-filters');
        const filtersContent = document.getElementById('filters-content');
        if (toggleFiltersBtn && filtersContent) {
            toggleFiltersBtn.addEventListener('click', () => {
                const isHidden = filtersContent.classList.contains('hidden');
                const arrow = toggleFiltersBtn.querySelector('svg');
                if (isHidden) {
                    filtersContent.classList.remove('hidden');
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                } else {
                    filtersContent.classList.add('hidden');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                }
            });
        }

        // Debounced quick search
        let searchTimeout = null;
        const searchInput = document.getElementById('quick-search');
        const perPageSel = document.getElementById('per-page');
        searchInput?.addEventListener('input', () => {
            if (searchTimeout) clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => loadTx(), 300);
        });
        perPageSel?.addEventListener('change', () => loadTx());

        loadTx();
    });
</script>
@endpush
