@extends('layouts.main')
<x-user-navbar :products="$products ?? []"/>

@section('main-content')
<div class="flex h-screen flex-row pt-24 p-4">
  {{-- Buyer vertical navbar --}}
  @include('components.buyer-vertical-navbar')

  <div class="flex-1 px-4 md:px-6">
<div class="max-w-7xl mx-auto py-8">  
  <h1 class="text-2xl font-bold text-indigo-600 mb-6">My Invoices</h1>

  {{-- Advanced Filters Section (collapsible) --}}
  <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
    <div class="p-4 border-b border-gray-200">
      <button id="toggle-invoice-filters" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
        Advanced Filters
      </button>
    </div>
    <div id="invoice-filters-content" class="hidden p-4">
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
          <label class="block text-sm text-gray-600 mb-1">Sort</label>
          <select name="sort" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest</option>
            <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest</option>
            <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
            <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
          </select>
        </div>
        <div class="md:col-span-2 flex items-end gap-2">
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Apply Filters</button>
          <a href="{{ route('buyer.invoices.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition">Clear</a>
        </div>
      </form>
    </div>
  </div>

  {{-- Quick Search + Per Page --}}
  <div class="flex items-center gap-3 mb-6">
    <div class="flex-1">
      <form method="GET">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Quick search by Invoice #, Order #, Supplier..."
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
      </form>
    </div>
    <div class="flex items-center gap-2">
      <label for="invoices-per-page" class="text-sm text-gray-700 whitespace-nowrap">Show:</label>
      <form method="GET">
        <select id="invoices-per-page" name="per_page" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
          @foreach(($allowedPerPage ?? [10,20,30,50,100]) as $n)
            <option value="{{ $n }}" {{ (int)request('per_page', 20) === (int)$n ? 'selected' : '' }}>{{ $n }}</option>
          @endforeach
        </select>
      </form>
    </div>
  </div>

  {{-- Invoices Table --}}
  <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
    <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-indigo-500 text-white">
        <tr>
          <th class="p-3 border-b border-indigo-400 font-medium">Invoice #</th>
          <th class="p-3 border-b border-indigo-400 font-medium">Supplier</th>
          <th class="p-3 border-b border-indigo-400 font-medium text-right">Total</th>
          <th class="p-3 border-b border-indigo-400 font-medium text-center">Status</th>
          <th class="p-3 border-b border-indigo-400 font-medium text-center">Date</th>
          <th class="p-3 border-b border-indigo-400 font-medium text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        @forelse($invoices as $invoice)
        <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-indigo-50 transition-colors">
          <td class="p-3 border-b border-gray-200 font-medium"><span class="font-mono">{{ $invoice->invoice_number }}</span></td>
          <td class="p-3 border-b border-gray-200">
            <div class="flex items-center gap-2 min-w-0">
              @php $sLogo = $invoice->order?->seller?->logo_url; @endphp
              <img src="{{ $sLogo ?? asset('images/b2b.jpg') }}" alt="Supplier Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
              <span class="truncate">{{ $invoice->order->seller->companyname ?? $invoice->order->seller->email ?? 'N/A' }}</span>
            </div>
          </td>
          <td class="p-3 border-b border-gray-200 text-right font-semibold">₱{{ number_format($invoice->total_amount, 2) }}</td>
          <td class="p-3 border-b border-gray-200 text-center"><x-status-badge :status="$invoice->status" /></td>
          <td class="p-3 border-b border-gray-200 text-center">{{ $invoice->created_at->format('Y-m-d') }}</td>
          <td class="p-3 border-b border-gray-200 text-center">
            <div class="flex items-center justify-center gap-2">
              @if($invoice->status === 'unpaid')
                <form method="POST" action="{{ route('wallet.pay', ['order' => $invoice->order->id]) }}" class="inline-flex pay-invoice-form">
                  @csrf
                  <button type="submit" class="px-2 py-1 text-xs font-medium text-white bg-green-600 rounded hover:bg-green-700">
                    Pay
                  </button>
                </form>
              @endif
              <a href="{{ route('buyer.invoices.show', $invoice) }}" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">View</a>
              <a href="{{ route('buyer.invoices.download', $invoice) }}" class="px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 hover:underline">Download</a>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="p-6 text-center text-gray-500">No invoices found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>

    {{-- Table Footer with Info + Pagination --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-t border-gray-200">
      <div class="text-sm text-gray-700">
        @if($invoices->total() > 0)
          Showing {{ $invoices->firstItem() }} to {{ $invoices->lastItem() }} of {{ $invoices->total() }} invoices
        @else
          No invoices found
        @endif
      </div>
      <div class="mt-2 sm:mt-0">
        {{ $invoices->links() }}
      </div>
    </div>
  </div>
  </div>
  </div>
</div>
@push('scripts')
<script>
  // Toggle advanced filters
  const invToggleBtn = document.getElementById('toggle-invoice-filters');
  const invContent = document.getElementById('invoice-filters-content');
  invToggleBtn?.addEventListener('click', () => {
    invContent?.classList.toggle('hidden');
    const icon = invToggleBtn.querySelector('svg');
    if (icon) icon.classList.toggle('rotate-180');
  });
  // Per-page autosubmit
  document.getElementById('invoices-per-page')?.addEventListener('change', function(){
    this.form?.submit();
  });

  // Handle inline Pay buttons asynchronously
  document.addEventListener('submit', async function(e){
    const form = e.target.closest('form.pay-invoice-form');
    if (!form) return;
    e.preventDefault();
    if (!confirm('Proceed to pay this invoice from your wallet?')) return;
    const btn = form.querySelector('button[type="submit"]');
    if (btn) { btn.disabled = true; btn.textContent = 'Processing...'; }
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      });
      if (!res.ok) {
        const t = await res.text();
        alert('Payment failed: ' + t);
        if (btn) { btn.disabled = false; btn.textContent = 'Pay'; }
        return;
      }
      // Success: reload list to reflect new status
      window.location.reload();
    } catch(err) {
      alert('Payment error: ' + (err?.message || err));
      if (btn) { btn.disabled = false; btn.textContent = 'Pay'; }
    }
  });
</script>
@endpush
@endsection
