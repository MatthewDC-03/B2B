@extends('dashboard.admin.admin-main')

@section('admin-content')


<div class="max-w-7xl mx-auto px-4 py-6">
    <nav class="mb-4 text-sm" aria-label="Breadcrumb">
        <ol class="list-reset flex text-gray-500">
            <li><a href="{{ route('dashboard.admin.page') }}" class="hover:text-gray-700">Admin Dashboard</a></li>
            <li class="mx-2">/</li>
            <li class="text-gray-700 font-medium">Wallet Top-Ups</li>
        </ol>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Pending Wallet Top-Ups</h1>
        <span id="pending-count" class="text-sm text-gray-500"></span>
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
                <div>
                    <label class="block text-sm font-medium text-gray-700">Mode</label>
                    <select name="mode" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">All</option>
                        @php($modes = (array) config('wallet.topup.modes', []))
                        @foreach($modes as $mode)
                            <option value="{{ $mode }}">{{ ucwords(str_replace(['_','-'], ' ', $mode)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3 lg:col-span-6 flex items-end gap-2">
                    <button type="button" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition" onclick="loadPending()">Apply Filters</button>
                    <button type="reset" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition" onclick="loadPending()">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Search Bar -->
    <div class="flex items-center gap-3 mb-6">
        <div class="flex-1">
            <input id="topup-search" type="text" placeholder="Quick search by Company, Company ID, Reference, or Email..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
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

    <!-- Pending Requests -->
    <div class="bg-white shadow rounded-lg">
        <div class="border-b px-4 py-3 font-semibold">Pending Requests</div>
        <div class="p-4">
            <div id="pending-table" class="text-gray-600">
                <!-- Initial Skeleton Loader -->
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
<!-- Global Modal -->
<div id="modal-overlay" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-40">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
        <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 id="modal-title" class="text-lg font-semibold"></h3>
            <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal()" aria-label="Close">
                &times;
            </button>
        </div>
        <div id="modal-body" class="p-4 text-sm text-gray-700"></div>
        <div id="modal-actions" class="px-4 py-3 border-t flex items-center justify-end gap-2"></div>
    </div>
    <!-- Loading spinner inside modal -->
    <div id="modal-spinner" class="absolute hidden">
        <div class="w-10 h-10 border-4 border-white border-t-transparent rounded-full animate-spin"></div>
    </div>
    <input type="hidden" id="csrfToken" value="{{ csrf_token() }}" />
    <input type="hidden" id="baseApproveUrl" value="{{ url('/dashboard/admin/wallet-topups') }}" />
    <input type="hidden" id="baseRejectUrl" value="{{ url('/dashboard/admin/wallet-topups') }}" />
    <input type="hidden" id="pendingRoute" value="{{ route('dashboard.admin.wallet-topups.pending') }}" />
    <input type="hidden" id="isAjax" value="1" />
    <input type="hidden" id="_token" value="{{ csrf_token() }}" />
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
@endsection

@push('scripts')
<script>
    // Toast utilities
    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        const colors = {
            info: 'bg-gray-900 text-white',
            success: 'bg-green-600 text-white',
            error: 'bg-red-600 text-white',
            warning: 'bg-yellow-500 text-white'
        };
        const el = document.createElement('div');
        el.className = `${colors[type] || colors.info} shadow-lg rounded-lg px-4 py-3 text-sm flex items-start gap-3`;
        el.innerHTML = `
            <div class="flex-1">${message}</div>
            <button class="opacity-80 hover:opacity-100" onclick="this.parentElement.remove()">&times;</button>
        `;
        container.appendChild(el);
        setTimeout(() => {
            el.classList.add('opacity-0', 'transition');
            setTimeout(() => el.remove(), 300);
        }, 3000);
    }

    // Modal utilities
    function openModal({ title = '', body = '', actions = [] } = {}) {
        const overlay = document.getElementById('modal-overlay');
        document.getElementById('modal-title').textContent = title;
        const bodyEl = document.getElementById('modal-body');
        bodyEl.innerHTML = body;
        const actionsEl = document.getElementById('modal-actions');
        actionsEl.innerHTML = '';
        for (const a of actions) {
            const btn = document.createElement('button');
            btn.textContent = a.label;
            btn.className = a.class || 'px-4 py-2 rounded bg-gray-100 hover:bg-gray-200';
            btn.onclick = a.onClick || (() => {});
            actionsEl.appendChild(btn);
        }
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }

    function closeModal() {
        const overlay = document.getElementById('modal-overlay');
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.getElementById('modal-title').textContent = '';
        document.getElementById('modal-body').innerHTML = '';
        document.getElementById('modal-actions').innerHTML = '';
    }

    function setModalLoading(loading) {
        const spinner = document.getElementById('modal-spinner');
        spinner.classList.toggle('hidden', !loading);
    }

    async function loadPending(pageUrl = '{{ route('dashboard.admin.wallet-topups.pending') }}') {
        const params = new URLSearchParams(new FormData(document.getElementById('filters')));
        const q = document.getElementById('topup-search')?.value?.trim() || '';
        const perPage = document.getElementById('per-page')?.value || '20';
        if (q) params.set('q', q);
        params.set('per_page', perPage);
        const url = pageUrl + (pageUrl.includes('?') ? '&' : '?') + params.toString();
        let res;
        try {
            // Quick skeleton for perceived performance
            document.getElementById('pending-table').innerHTML = `
                <div class="animate-pulse">
                    <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                    <div class="h-10 bg-gray-200 rounded mb-2"></div>
                </div>
            `;
            res = await fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'});
        } catch (e) {
            document.getElementById('pending-table').innerHTML = `<p class="text-red-600 text-sm">Failed to load: ${e?.message || 'Network error'}</p>`;
            return;
        }
        if (!res.ok) {
            const text = await res.text();
            document.getElementById('pending-table').innerHTML = `<pre class="text-red-600 text-xs whitespace-pre-wrap">${text}</pre>`;
            return;
        }
        const json = await res.json();
        const items = json.data.data || json.data;
        const container = document.getElementById('pending-table');
        document.getElementById('pending-count').textContent = Array.isArray(items) ? `${items.length} pending` : '';
        if (!items || items.length === 0) {
            container.innerHTML = '<p class="text-sm text-gray-500">No pending top-up requests.</p>';
            return;
        }

        let html = `
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">#</th>
                        <th class="px-4 py-2 text-left font-medium">Company</th>
                        <th class="px-4 py-2 text-left font-medium">Company ID</th>
                        <th class="px-4 py-2 text-left font-medium">Payment Reference</th>
                        <th class="px-4 py-2 text-left font-medium">Tracking ID</th>
                        <th class="px-4 py-2 text-left font-medium">Amount</th>
                        <th class="px-4 py-2 text-left font-medium">Mode</th>
                        <th class="px-4 py-2 text-left font-medium">Status</th>
                        <th class="px-4 py-2 text-left font-medium">Requested At</th>
                        <th class="px-4 py-2 text-left font-medium">Receipt</th>
                        <th class="px-4 py-2 text-left font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">`;

        for (const t of items) {
            const approveUrl = `{{ url('/dashboard/admin/wallet-topups') }}/${t.id}/approve`;
            const rejectUrl = `{{ url('/dashboard/admin/wallet-topups') }}/${t.id}/reject`;

            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">${t.id}</td>
                    <td class="px-4 py-2">${t.user?.companyname ?? '-'}</td>
                    <td class="px-4 py-2">${t.user?.company_id ?? '-'}</td>
                    <td class="px-4 py-2 font-medium">${t.reference_number || '-'}</td>
                    <td class="px-4 py-2 text-xs text-gray-500">${t.reference}</td>
                    <td class="px-4 py-2 font-semibold text-green-600">${(t.currency || 'PHP')} ${Number(t.amount).toFixed(2)}</td>
                    <td class="px-4 py-2">${(t.mode || '').replaceAll('_',' ').replaceAll('-', ' ') || '-'}</td>
                    <td class="px-4 py-2"><span class="px-2 py-1 rounded-full text-xs font-medium ${t.status === 'approved' ? 'bg-green-100 text-green-800' : (t.status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')} ">${t.status}</span></td>
                    <td class="px-4 py-2">${t.requested_at ?? '-'}</td>
                    <td class="px-4 py-2">${t.receipt_path ? `<a href="/dashboard/admin/wallet-topups/${t.id}/receipt" target="_blank" class="text-indigo-600 hover:underline">View</a>` : '-'}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700" onclick="approve(${t.id}, '${approveUrl}')">Approve</button>
                        <button class="px-3 py-1 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700" onclick="rejectTopup(${t.id}, '${rejectUrl}')">Reject</button>
                    </td>
                </tr>`;
        }

        html += `</tbody></table></div>`;
        container.innerHTML = html;
    }

    async function approve(id, url) {
        openModal({
            title: 'Approve Top-Up',
            body: `<p class="text-gray-700">Are you sure you want to approve top-up <strong>#${id}</strong>?</p>`,
            actions: [
                { label: 'Cancel', class: 'px-4 py-2 rounded bg-gray-100 hover:bg-gray-200', onClick: () => closeModal() },
                { label: 'Approve', class: 'px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700', onClick: async () => {
                    setModalLoading(true);
                    try {
                        const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.getElementById('_token').value, 'Accept': 'application/json' }, credentials: 'same-origin' });
                        const json = await res.json();
                        if (!res.ok) throw new Error(json.message || 'Approval failed');
                        showToast(json.message || 'Top-up approved', 'success');
                        closeModal();
                        loadPending();
                    } catch (e) {
                        showToast(e.message || 'Approval failed', 'error');
                    } finally {
                        setModalLoading(false);
                    }
                } }
            ]
        });
    }

    async function rejectTopup(id, url) {
        openModal({
            title: 'Reject Top-Up',
            body: `
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                <textarea id="reject-notes" rows="4" class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Reason for rejection..."></textarea>
            `,
            actions: [
                { label: 'Cancel', class: 'px-4 py-2 rounded bg-gray-100 hover:bg-gray-200', onClick: () => closeModal() },
                { label: 'Reject', class: 'px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700', onClick: async () => {
                    const notes = document.getElementById('reject-notes').value;
                    setModalLoading(true);
                    try {
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.getElementById('_token').value, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            credentials: 'same-origin',
                            body: JSON.stringify({ notes })
                        });
                        const json = await res.json();
                        if (!res.ok) throw new Error(json.message || 'Rejection failed');
                        showToast(json.message || 'Top-up rejected', 'success');
                        closeModal();
                        loadPending();
                    } catch (e) {
                        showToast(e.message || 'Rejection failed', 'error');
                    } finally {
                        setModalLoading(false);
                    }
                } }
            ]
        });
    }

    document.addEventListener('DOMContentLoaded', () => loadPending());
    // Toggle filters like seller orders
    document.addEventListener('DOMContentLoaded', () => {
        const toggleFiltersBtn = document.getElementById('toggle-filters');
        const filtersContent = document.getElementById('filters-content');
        const searchInput = document.getElementById('topup-search');
        const perPageSel = document.getElementById('per-page');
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

        // Debounced search
        let searchTimeout = null;
        searchInput?.addEventListener('input', () => {
            if (searchTimeout) clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => loadPending(), 300);
        });
        perPageSel?.addEventListener('change', () => loadPending());
    });
</script>
@endpush
