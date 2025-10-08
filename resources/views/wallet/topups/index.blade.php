@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Wallet Top-Up</h1>

    {{-- [B2B Wallet Top-Up] User form to create a pending top-up request --}}
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="border-b px-4 py-3 font-semibold">Create Top-Up Request</div>
        <div class="p-4">
            <form method="POST" action="{{ route('wallet.topups.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700">Amount (PHP)</label>
                        <input id="amount" type="number" name="amount" min="1" step="0.01" required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="receipt" class="block text-sm font-medium text-gray-700">Receipt (optional, JPG/PNG/PDF)</label>
                        <input id="receipt" type="file" name="receipt" accept="image/*,.pdf"
                            class="mt-1 block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full inline-flex justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Submit
                        </button>
                    </div>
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
            <div id="topups-table" class="text-gray-600">Loading...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadTopups(pageUrl = '{{ route('wallet.topups.index') }}') {
        const res = await fetch(pageUrl, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
        const json = await res.json();
        const items = json.data.data || json.data;
        const container = document.getElementById('topups-table');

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
                    <td class="px-4 py-2"><span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${t.status}</span></td>
                    <td class="px-4 py-2">${t.requested_at ?? '-'}</td>
                    <td class="px-4 py-2">${t.processed_at ?? '-'}</td>
                    <td class="px-4 py-2">${t.notes ?? '-'}</td>
                    <td class="px-4 py-2">${t.receipt_path ? `<a href="/wallet/topups/${t.id}/receipt" target="_blank" class="text-indigo-600 hover:underline">View</a>` : '-'}</td>
                </tr>`;
        }

        html += `</tbody></table></div>`;
        container.innerHTML = html;
    }

    document.addEventListener('DOMContentLoaded', () => loadTopups());
</script>
@endpush
