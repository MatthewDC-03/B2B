@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <h1 class="text-2xl font-bold text-indigo-600 mb-6">My Invoices</h1>

  {{-- Filters / Search / Sort --}}
  <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-3">
    <div>
      <label class="block text-sm text-gray-600 mb-1">Status</label>
      <select name="status" class="w-full border rounded px-3 py-2">
        <option value="">All</option>
        @foreach(['unpaid','paid','void'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm text-gray-600 mb-1">Date From</label>
      <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm text-gray-600 mb-1">Date To</label>
      <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border rounded px-3 py-2" />
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm text-gray-600 mb-1">Search (Invoice #, Order #, Seller)</label>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g., INV-..., ORD-..., seller company/email" class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label class="block text-sm text-gray-600 mb-1">Sort</label>
      <select name="sort" class="w-full border rounded px-3 py-2">
        <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest</option>
        <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest</option>
        <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
        <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
      </select>
    </div>
    <div class="flex items-end">
      <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Apply</button>
    </div>
  </form>

  <div class="overflow-x-auto bg-white shadow-md rounded-lg">
    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
      <thead class="bg-indigo-500 text-white">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold">Invoice #</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Seller</th>
          <th class="px-6 py-3 text-right text-sm font-semibold">Total</th>
          <th class="px-6 py-3 text-center text-sm font-semibold">Status</th>
          <th class="px-6 py-3 text-center text-sm font-semibold">Date</th>
          <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        @forelse($invoices as $invoice)
        <tr>
          <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $invoice->invoice_number }}</td>
          <td class="px-6 py-4 text-sm text-gray-700">{{ $invoice->order->seller->companyname ?? $invoice->order->seller->email ?? 'N/A' }}</td>
          <td class="px-6 py-4 text-sm text-right font-semibold text-gray-800">₱{{ number_format($invoice->total_amount, 2) }}</td>
          <td class="px-6 py-4 text-center">
            <x-status-badge :status="$invoice->status" />
          </td>
          <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $invoice->created_at->format('Y-m-d') }}</td>
          <td class="px-6 py-4 text-center space-x-2">
            <a href="{{ route('buyer.invoices.show', $invoice) }}" class="inline-block px-3 py-1 text-sm font-medium text-indigo-500 border border-indigo-500 rounded-lg hover:bg-indigo-500 hover:text-white transition">View</a>
            @if($invoice->status === 'unpaid')
              <a href="#" class="inline-block px-3 py-1 text-sm font-medium text-green-600 border border-green-500 rounded-lg hover:bg-green-50 transition">Pay</a>
            @endif
            <a href="{{ route('buyer.invoices.download', $invoice) }}" class="inline-block px-3 py-1 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-200 transition">Download PDF</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">No invoices found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="px-6 py-4">
      {{ $invoices->links() }}
    </div>
  </div>
</div>
@endsection
