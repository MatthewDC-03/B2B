<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Wallet Top-Up</h1>

    {{-- [B2B Wallet Top-Up] User form to create a pending top-up request --}}
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="border-b px-4 py-3 font-semibold">Create Top-Up Request</div>
        <div class="p-4">
            <form id="topup-form" method="POST" action="{{ route('wallet.topups.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="reference_number" class="block text-sm font-medium text-gray-700">Payment Reference Number <span class="text-red-500">*</span></label>
                        <input id="reference_number" type="text" name="reference_number" required maxlength="100"
                            placeholder="e.g., TXN123456789, GCASH-ABC123"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <p class="mt-1 text-xs text-gray-500">Enter the transaction/reference number from your bank or payment provider</p>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700">Amount (PHP) <span class="text-red-500">*</span></label>
                        <input id="amount" type="number" name="amount" min="1" step="0.01" required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="mode" class="block text-sm font-medium text-gray-700">Top-Up Mode <span class="text-red-500">*</span></label>
                        <select id="mode" name="mode" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @php($modes = (array) config('wallet.topup.modes', ['bank_transfer','online_payment','other']))
                            @foreach($modes as $mode)
                                <option value="{{ $mode }}">{{ ucwords(str_replace(['_','-'], ' ', $mode)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="receipt" class="block text-sm font-medium text-gray-700">Receipt (optional, JPG/PNG/PDF)</label>
                        <input id="receipt" type="file" name="receipt" accept="image/*,.pdf"
                            class="mt-1 block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button id="submit-btn" type="submit"
                        class="inline-flex justify-center px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-indigo-700 transition">
                        Submit Top-Up Request
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mt-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mt-4 p-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- [B2B Wallet Top-Up] User top-up history --}}
    <div class="bg-white shadow rounded-lg">
        <div class="border-b px-4 py-3 font-semibold">My Top-Up Requests</div>
        <div class="p-4">
            <div id="topups-table" class="text-gray-600">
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
<div id="u-modal-overlay" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-40">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
        <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 id="u-modal-title" class="text-lg font-semibold"></h3>
            <button type="button" class="text-gray-500 hover:text-gray-700" onclick="uCloseModal()" aria-label="Close">&times;</button>
        </div>
        <div id="u-modal-body" class="p-4 text-sm text-gray-700"></div>
        <div id="u-modal-actions" class="px-4 py-3 border-t flex items-center justify-end gap-2"></div>
    </div>
    <!-- Loading spinner inside modal -->
    <div id="u-modal-spinner" class="absolute hidden">
        <div class="w-10 h-10 border-4 border-white border-t-transparent rounded-full animate-spin"></div>
    </div>
</div>

<!-- Toast Container -->
<div id="u-toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

@push('scripts')
<script>
    // Toast utilities
    function uShowToast(message, type = 'info') {
        const container = document.getElementById('u-toast-container');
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
    function uOpenModal({ title = '', body = '', actions = [] } = {}) {
        const overlay = document.getElementById('u-modal-overlay');
        document.getElementById('u-modal-title').textContent = title;
        const bodyEl = document.getElementById('u-modal-body');
        bodyEl.innerHTML = body;
        const actionsEl = document.getElementById('u-modal-actions');
        actionsEl.innerHTML = '';
        for (const a of actions) {
            const btn = document.createElement('button');
            btn.textContent = a.label;
            btn.type = 'button';
            btn.className = a.class || 'px-4 py-2 rounded bg-gray-100 hover:bg-gray-200';
            btn.onclick = a.onClick || (() => {});
            actionsEl.appendChild(btn);
        }
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }
    function uCloseModal() {
        const overlay = document.getElementById('u-modal-overlay');
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.getElementById('u-modal-title').textContent = '';
        document.getElementById('u-modal-body').innerHTML = '';
        document.getElementById('u-modal-actions').innerHTML = '';
    }
    function uSetModalLoading(loading) {
        const spinner = document.getElementById('u-modal-spinner');
        spinner.classList.toggle('hidden', !loading);
    }

    async function loadTopups(pageUrl = '{{ route('wallet.topups.index') }}') {
        const container = document.getElementById('topups-table');
        // Skeleton while loading
        container.innerHTML = `
            <div class="animate-pulse">
                <div class="h-5 bg-gray-200 rounded w-1/3 mb-3"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
                <div class="h-10 bg-gray-200 rounded mb-2"></div>
            </div>
        `;
        try {
            const res = await fetch(pageUrl, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
            if (!res.ok) throw new Error(await res.text());
            const json = await res.json();
            const items = json.data.data || json.data;

            if (!items || items.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-500">No top-up requests yet.</p>';
                return;
            }

            let html = `
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Payment Reference</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Tracking ID</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Amount</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Mode</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Status</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Requested At</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Processed At</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Notes</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">`;

            for (const t of items) {
                let statusClass =
                    t.status === 'approved' ? 'bg-green-100 text-green-800' :
                    t.status === 'rejected' ? 'bg-red-100 text-red-800' :
                    'bg-gray-100 text-gray-800';

                html += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-medium">${t.reference_number || '-'}</td>
                        <td class="px-4 py-2 text-xs text-gray-500">${t.reference || '-'}</td>
                        <td class="px-4 py-2 font-semibold text-green-600">PHP ${Number(t.amount).toFixed(2)}</td>
                        <td class="px-4 py-2">${(t.mode || '').replaceAll('_',' ').replaceAll('-', ' ') || '-'}</td>
                        <td class="px-4 py-2"><span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${t.status}</span></td>
                        <td class="px-4 py-2">${t.requested_at ?? '-'}</td>
                        <td class="px-4 py-2">${t.processed_at ?? '-'}</td>
                        <td class="px-4 py-2">${t.notes ?? '-'}</td>
                        <td class="px-4 py-2">${t.receipt_path ? `<a href="/wallet/topups/${t.id}/receipt" target="_blank" class="text-indigo-600 hover:underline">View</a>` : '-'}</td>
                    </tr>`;
            }

            html += `</tbody></table></div>`;
            container.innerHTML = html;
        } catch (e) {
            container.innerHTML = `<pre class="text-red-600 text-xs whitespace-pre-wrap">${e?.message || 'Failed to load top-ups'}</pre>`;
        }
    }

    // Intercept form submit to show a confirm modal and submit via AJAX
    document.addEventListener('DOMContentLoaded', () => {
        loadTopups();
        const form = document.getElementById('topup-form');
        const submitBtn = document.getElementById('submit-btn');
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const referenceNumber = document.getElementById('reference_number').value;
            const amount = document.getElementById('amount').value;
            const mode = document.getElementById('mode').value;
            uOpenModal({
                title: 'Confirm Top-Up',
                body: `<p class=\"text-gray-700\">Create a top-up request of <strong>PHP ${Number(amount).toFixed(2)}</strong> via <strong>${mode.replaceAll('_',' ').replaceAll('-', ' ')}</strong> with reference <strong>${referenceNumber}</strong>?<br/><span class=\"text-xs text-gray-500\">This requires admin approval.</span></p>`,
                actions: [
                    { label: 'Cancel', class: 'px-4 py-2 rounded bg-gray-100 hover:bg-gray-200', onClick: () => uCloseModal() },
                    { label: 'Submit', class: 'px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700', onClick: async () => {
                        uSetModalLoading(true);
                        submitBtn.disabled = true;
                        try {
                            const formData = new FormData(form);
                            const res = await fetch(form.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                            const json = await res.json().catch(() => ({}));
                            if (!res.ok) {
                                throw new Error(json.message || 'Failed to submit top-up');
                            }
                            uShowToast(json.message || 'Top-up request created.', 'success');
                            form.reset();
                            uCloseModal();
                            loadTopups();
                        } catch (err) {
                            uShowToast(err.message || 'Submission failed', 'error');
                        } finally {
                            submitBtn.disabled = false;
                            uSetModalLoading(false);
                        }
                    } }
                ]
            });
        });
    });
</script>
@endpush
