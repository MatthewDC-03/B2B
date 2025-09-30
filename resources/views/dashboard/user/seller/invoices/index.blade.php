@extends('layouts.main')

@section('main-content')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="max-w-7xl mx-auto py-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-3 md:space-y-0">
                <h1 class="text-2xl font-bold text-indigo-600">Manage Invoices</h1>
                <a href="{{ route('seller.dashboard') }}"
                   class="inline-block px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-500 rounded-lg hover:bg-indigo-50">
                    ← Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Advanced Filters Section --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
                <div class="p-4 border-b border-gray-200">
                    <button id="toggle-filters" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        Advanced Filters
                    </button>
                </div>
                <div id="filters-content" class="hidden p-4">
                    <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Status</label>
                            <select name="status" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All</option>
                                @foreach(['unpaid','paid','void'] as $s)
                                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Date From</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Date To</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Sort By</label>
                            <select name="sort" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
                                <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex items-end gap-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Apply Filters</button>
                            <a href="{{ route('seller.invoices.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition">Clear</a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Quick Search Bar --}}
            <div class="flex items-center gap-3 mb-6">
                <div class="flex-1">
                    <input id="invoice-search"
                           type="text"
                           placeholder="Quick search by Invoice #, Order #, Buyer..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                </div>
                <div class="flex items-center gap-2">
                    <label for="per-page" class="text-sm text-gray-700 whitespace-nowrap">Show:</label>
                    <select id="per-page" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach(($allowedPerPage ?? [10,20,30,50,100]) as $n)
                            <option value="{{ $n }}" {{ (isset($perPage) && (int)$perPage === (int)$n) ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Invoices Table --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                <div class="overflow-x-auto">
                    <div class="max-h-96 overflow-y-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-indigo-500 text-white sticky top-0">
                                <tr>
                                    <th class="p-3 border-b border-indigo-400 font-medium w-16">#</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium">Invoice #</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium">Buyer</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium">Date</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium text-right">Total</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Status</th>
                                    <th class="p-3 border-b border-indigo-400 font-medium text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoices-tbody">
                                @forelse($invoices as $invoice)
                                    <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-indigo-50 transition-colors">
                                        <td class="p-3 border-b border-gray-200">{{ ($invoices->firstItem() ?? 0) + $loop->index }}</td>
                                        <td class="p-3 border-b border-gray-200 font-medium">
                                            <span class="font-mono">{{ $invoice->invoice_number }}</span>
                                            <button type="button" class="ml-2 text-xs text-gray-500 hover:text-gray-700 underline" data-copy="{{ $invoice->invoice_number }}">Copy</button>
                                        </td>
                                        <td class="p-3 border-b border-gray-200">
                                            <div class="flex items-center gap-2 min-w-0">
                                                @php $bLogo = $invoice->order?->buyer?->logo_url; @endphp
                                                <img src="{{ $bLogo ?? asset('images/b2b.jpg') }}" alt="Buyer Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                                                <span class="truncate">{{ $invoice->order->buyer->companyname ?? $invoice->order->buyer->email ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="p-3 border-b border-gray-200">{{ $invoice->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="p-3 border-b border-gray-200 text-right font-semibold">₱{{ number_format($invoice->total_amount ?? 0, 2) }}</td>
                                        <td class="p-3 border-b border-gray-200 text-center">
                                            <x-status-badge :status="$invoice->status" />
                                        </td>
                                        <td class="p-3 border-b border-gray-200 text-center">
                                            <div class="flex items-center justify-center gap-1">
                                                <a href="{{ route('seller.invoices.show', $invoice) }}" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">View</a>
                                                <a href="{{ route('seller.invoices.download', $invoice) }}" class="px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 hover:underline">Download</a>
                                                @if($invoice->order)
                                                    <a href="{{ route('seller.orders.show', $invoice->order) }}" class="px-2 py-1 text-xs font-medium text-purple-600 hover:text-purple-800 hover:underline">Order</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-6 text-center text-gray-500">No invoices found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Table Footer with Info --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-t border-gray-200">
                    <div id="table-info" class="text-sm text-gray-700">
                        @if($invoices->total() > 0)
                            Showing {{ $invoices->firstItem() }} to {{ $invoices->lastItem() }} of {{ $invoices->total() }} invoices
                        @else
                            No invoices found
                        @endif
                    </div>
                </div>
            </div>

            {{-- Pagination --}}
            <div id="invoices-pagination" class="mt-4">
                @if($invoices->hasPages())
                    {{ $invoices->links() }}
                @endif
            </div>
        </div>
    </div>
</div>

@php
    $ssrSeed = ($invoices ?? collect())->map(function($inv) {
        return [
            'id' => $inv->id,
            'invoice_number' => $inv->invoice_number,
            'buyer' => $inv->order->buyer->companyname ?? ($inv->order->buyer->email ?? 'N/A'),
            'created_at' => $inv->created_at->format('Y-m-d H:i'),
            'total_amount' => $inv->total_amount ?? 0,
            'status' => $inv->status,
            'order_id' => $inv->order->id ?? null,
        ];
    })->values()->all();
@endphp

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('invoice-search');
  const tbody = document.getElementById('invoices-tbody');
  const pagination = document.getElementById('invoices-pagination');
  const perPageSel = document.getElementById('per-page');
  const tableInfo = document.getElementById('table-info');

  const ssrSeed = @json($ssrSeed);
  let allItems = Array.isArray(ssrSeed) ? ssrSeed : [];

  function formatNumber(num) { return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(num); }

  function statusBadge(status){
    const s = (status||'').toLowerCase();
    const cls = {
      unpaid: 'bg-yellow-100 text-yellow-800',
      paid: 'bg-green-100 text-green-800',
      void: 'bg-gray-200 text-gray-700',
    }[s] || 'bg-gray-100 text-gray-800';
    return `<span class="px-2 py-1 text-xs rounded-full ${cls}">${s.charAt(0).toUpperCase()+s.slice(1)}</span>`;
  }

  function render(rows, meta){
    if (!rows.length){
      tbody.innerHTML = `<tr><td colspan="7" class="p-6 text-center text-gray-500">No invoices found.</td></tr>`;
      tableInfo.textContent = 'No invoices found';
      pagination.classList.add('hidden');
      return;
    }

    const currentPage = meta.current_page;
    const perPage = meta.per_page;
    let html = '';
    rows.forEach((o, idx) => {
      const zebra = idx % 2 === 0 ? 'bg-white' : 'bg-gray-50';
      const number = ((currentPage - 1) * perPage) + idx + 1;
      const orderLink = o.order_id ? `<a href="{{ route('seller.orders.index') }}/${o.order_id}" class="px-2 py-1 text-xs font-medium text-purple-600 hover:text-purple-800 hover:underline">Order</a>` : '';
      html += `
        <tr class="${zebra} hover:bg-indigo-50 transition-colors">
          <td class="p-3 border-b border-gray-200">${number}</td>
          <td class="p-3 border-b border-gray-200 font-medium">
            <span class="font-mono">${o.invoice_number}</span>
            <button type="button" class="ml-2 text-xs text-gray-500 hover:text-gray-700 underline" data-copy="${o.invoice_number}">Copy</button>
          </td>
          <td class="p-3 border-b border-gray-200">${o.buyer}</td>
          <td class="p-3 border-b border-gray-200">${o.created_at}</td>
          <td class="p-3 border-b border-gray-200 text-right font-semibold">₱${formatNumber(o.total_amount || 0)}</td>
          <td class="p-3 border-b border-gray-200 text-center">${statusBadge(o.status)}</td>
          <td class="p-3 border-b border-gray-200 text-center">
            <div class="flex items-center justify-center gap-1">
              <a href="{{ route('seller.invoices.index') }}/${o.id}" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">View</a>
              <a href="{{ route('seller.invoices.index') }}/${o.id}/download" class="px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 hover:underline">Download</a>
              ${orderLink}
            </div>
          </td>
        </tr>`;
    });
    tbody.innerHTML = html;

    // Copy buttons
    tbody.querySelectorAll('[data-copy]').forEach(btn => {
      btn.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(btn.dataset.copy); btn.textContent = 'Copied'; setTimeout(()=>btn.textContent='Copy',1000);} catch(e){ console.error(e);}  
      });
    });

    // Info
    const from = (currentPage - 1) * perPage + 1;
    const to = from + rows.length - 1;
    tableInfo.textContent = `Showing ${from} to ${to} of ${allItems.length} invoices`;

    renderPagination(meta);
  }

  function renderPagination(meta){
    const lastPage = meta.last_page;
    const current = meta.current_page;
    if (lastPage <= 1){ pagination.classList.add('hidden'); return; }
    let html = '<div class="flex items-center justify-center space-x-1">';
    if (current > 1) html += `<button data-page="${current-1}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition">‹ Previous</button>`;
    for (let i=1;i<=lastPage;i++){
      if (i===current) html += `<button class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md">${i}</button>`;
      else html += `<button data-page="${i}" class="px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">${i}</button>`;
    }
    if (current < lastPage) html += `<button data-page="${current+1}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition">Next ›</button>`;
    html += '</div>';
    pagination.innerHTML = html;
    pagination.classList.remove('hidden');
    pagination.querySelectorAll('button[data-page]').forEach(btn => btn.addEventListener('click', () => goToPage(parseInt(btn.dataset.page))));
  }

  function filterAll(query){
    if (!query) return allItems;
    const terms = query.toLowerCase().split(' ').filter(t=>t);
    return allItems.filter(o => {
      const text = [o.id, o.invoice_number, o.buyer, o.status].join(' ').toLowerCase();
      return terms.every(t => text.includes(t));
    });
  }

  function goToPage(page){
    const perPage = Number(perPageSel.value) || allItems.length;
    const filtered = filterAll(input.value.trim());
    const lastPage = Math.max(1, Math.ceil(filtered.length / perPage));
    const start = (page-1)*perPage;
    const rows = filtered.slice(start, start+perPage);
    render(rows, { current_page: page, per_page: perPage, last_page: lastPage });
  }

  // Init
  perPageSel.addEventListener('change', () => goToPage(1));
  input.addEventListener('input', () => goToPage(1));
  goToPage(1);
});
</script>
@endpush
@endsection
