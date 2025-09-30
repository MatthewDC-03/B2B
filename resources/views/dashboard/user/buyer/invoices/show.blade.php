@extends('layouts.main')

@section('main-content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex items-center justify-between mb-6">
    <a href="{{ route('buyer.invoices.index') }}" class="px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-500 rounded hover:bg-indigo-50">← Back to Invoices</a>
    <h1 class="text-2xl font-bold text-indigo-600">Invoice #{{ $invoice->invoice_number }}</h1>
    <div class="space-x-2">
      @if($invoice->status === 'unpaid')
        <form id="pay-invoice-form" method="POST" action="{{ route('wallet.pay', ['order' => $invoice->order->id]) }}" class="inline-block">
          @csrf
          <button type="submit" id="pay-invoice-btn" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded hover:bg-green-700">
            Pay Invoice
          </button>
        </form>
      @endif
      <a href="{{ route('buyer.invoices.download', $invoice) }}" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded hover:bg-gray-100">Download PDF</a>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded shadow p-4">
      <h2 class="text-lg font-semibold mb-3">From (Supplier)</h2>
      <div class="flex items-center gap-2 mb-2">
        @php $sLogo = $invoice->order?->seller?->logo_url; @endphp
        <img src="{{ $sLogo ?? asset('images/b2b.jpg') }}" alt="Supplier Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
        <p class="text-gray-700 truncate"><span class="font-medium">Company:</span> {{ $invoice->order->seller->companyname ?? 'N/A' }}</p>
      </div>
      <p class="text-gray-700"><span class="font-medium">Email:</span> {{ $invoice->order->seller->email ?? 'N/A' }}</p>
    </div>
    <div class="bg-white rounded shadow p-4">
      <h2 class="text-lg font-semibold mb-3">Invoice Info</h2>
      <p class="text-gray-700"><span class="font-medium">Invoice #:</span> {{ $invoice->invoice_number }}</p>
      <p class="text-gray-700"><span class="font-medium">Order #:</span> {{ $invoice->order->order_number }}</p>
      <p class="text-gray-700"><span class="font-medium">Date:</span> {{ $invoice->created_at->format('Y-m-d') }}</p>
      <p class="text-gray-700"><span class="font-medium">Status:</span> <x-status-badge :status="$invoice->status" class="ml-2"/></p>
      <p class="text-gray-700"><span class="font-medium">Total:</span> ₱{{ number_format($invoice->total_amount, 2) }}</p>
    </div>
  </div>

  <div class="bg-white rounded shadow">
    <div class="p-4 border-b"><h2 class="text-lg font-semibold">Line Items</h2></div>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-indigo-500 text-white">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold">Photo</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Description</th>
            <th class="px-6 py-3 text-center text-sm font-semibold">Qty</th>
            <th class="px-6 py-3 text-right text-sm font-semibold">Unit Price</th>
            <th class="px-6 py-3 text-right text-sm font-semibold">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach($invoice->items as $item)
            <tr>
              @php
                $img = null;
                if (!empty($item->product?->image_signed_url)) {
                  $img = $item->product->image_signed_url;
                } elseif (!empty($item->product) && !empty($item->product->images) && $item->product->images->count()) {
                  $img = $item->product->images->first()->image_url;
                }
              @endphp
              <td class="px-6 py-4">
                <div class="w-12 h-12 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center">
                  @if($img)
                    <img src="{{ $img }}" alt="{{ $item->description }}" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                  @else
                    <img src="{{ asset('svg/bag.svg') }}" alt="No Image" class="w-6 h-6 opacity-50"/>
                  @endif
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-800">{{ $item->description }}</td>
              <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $item->quantity }}</td>
              <td class="px-6 py-4 text-right text-sm text-gray-700">₱{{ number_format($item->unit_price, 2) }}</td>
              <td class="px-6 py-4 text-right text-sm font-semibold text-gray-800">₱{{ number_format($item->total_price, 2) }}</td>
            </tr>
          @endforeach
        </tbody>
        @php
          $subtotal = $invoice->items->sum('total_price');
          $taxRate = 0.00; // set to your tax rate (e.g., 0.12 for 12%)
          $taxAmount = $subtotal * $taxRate;
          $grandTotal = $subtotal + $taxAmount;
        @endphp
        <tfoot class="bg-gray-50">
          <tr>
            <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700">Subtotal</td>
            <td class="px-6 py-3 text-right text-sm font-semibold text-gray-800">₱{{ number_format($subtotal, 2) }}</td>
          </tr>
          {{-- <tr>
            <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700">Tax ({{ number_format($taxRate*100, 0) }}%)</td>
            <td class="px-6 py-3 text-right text-sm font-semibold text-gray-800">₱{{ number_format($taxAmount, 2) }}</td>
          </tr> --}}
          <tr>
            <td colspan="3" class="px-6 py-3 text-right text-sm font-bold text-gray-900">Grand Total</td>
            <td class="px-6 py-3 text-right text-sm font-extrabold text-gray-900">₱{{ number_format($grandTotal, 2) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

@push('scripts')
<script>
  (function(){
    const form = document.getElementById('pay-invoice-form');
    if (!form) return;
    const btn = document.getElementById('pay-invoice-btn');
    form.addEventListener('submit', async function(e){
      e.preventDefault();
      if (!confirm('Proceed to pay this invoice from your wallet?')) return;
      btn.disabled = true; btn.textContent = 'Processing...';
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
          btn.disabled = false; btn.textContent = 'Pay Invoice';
          return;
        }
        // Success — reload to show updated status
        window.location.reload();
      } catch (err) {
        alert('Payment error: ' + (err?.message || err));
        btn.disabled = false; btn.textContent = 'Pay Invoice';
      }
    });
  })();
</script>
@endpush

@endsection
