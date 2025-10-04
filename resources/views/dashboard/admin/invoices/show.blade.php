@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header with Back Button --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard.admin.invoices.index') }}" class="text-indigo-600 hover:text-indigo-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
                <p class="text-gray-600 mt-1">Invoice ID: {{ $invoice->id }} | Created: {{ $invoice->created_at->format('M d, Y') }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            <x-status-badge :status="$invoice->status" class="text-lg px-4 py-2" />
            @if($invoice->status === 'unpaid')
                <button onclick="markAsPaid({{ $invoice->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Mark as Paid
                </button>
            @endif
            @if($invoice->status !== 'void')
                <button onclick="voidInvoice({{ $invoice->id }})" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Void Invoice
                </button>
            @endif
            <button onclick="regenerateInvoice({{ $invoice->id }})" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Regenerate
            </button>
        </div>
    </div>

    {{-- Invoice Header --}}
    <div class="bg-white rounded-lg shadow p-8">
        <div class="grid grid-cols-2 gap-8 mb-8">
            {{-- From (Seller) --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-3">From</h3>
                <div class="space-y-1">
                    <p class="text-lg font-bold text-gray-900">{{ $invoice->order->seller->companyname }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->order->seller->email }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->order->seller->phone }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $invoice->order->seller->street_address }}<br>
                        {{ $invoice->order->seller->city->name ?? '' }}, {{ $invoice->order->seller->state->name ?? '' }}<br>
                        {{ $invoice->order->seller->country->name ?? '' }} {{ $invoice->order->seller->postal_code }}
                    </p>
                </div>
            </div>

            {{-- To (Buyer) --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-3">Bill To</h3>
                <div class="space-y-1">
                    <p class="text-lg font-bold text-gray-900">{{ $invoice->order->buyer->companyname }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->order->buyer->email }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->order->buyer->phone }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $invoice->order->buyer->street_address }}<br>
                        {{ $invoice->order->buyer->city->name ?? '' }}, {{ $invoice->order->buyer->state->name ?? '' }}<br>
                        {{ $invoice->order->buyer->country->name ?? '' }} {{ $invoice->order->buyer->postal_code }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Invoice Details --}}
        <div class="grid grid-cols-4 gap-4 mb-8 p-4 bg-gray-50 rounded-lg">
            <div>
                <p class="text-xs text-gray-600 uppercase">Invoice Number</p>
                <p class="text-sm font-semibold text-gray-900">{{ $invoice->invoice_number }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Invoice Date</p>
                <p class="text-sm font-semibold text-gray-900">{{ $invoice->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Order Number</p>
                <p class="text-sm font-semibold text-gray-900">
                    <a href="{{ route('dashboard.admin.orders.show', $invoice->order->id) }}" class="text-indigo-600 hover:text-indigo-900">
                        {{ $invoice->order->order_number }}
                    </a>
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Status</p>
                <p class="text-sm font-semibold">
                    <x-status-badge :status="$invoice->status" />
                </p>
            </div>
        </div>

        {{-- Invoice Items --}}
        <div class="mb-8">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @if($invoice->items && $invoice->items->count() > 0)
                        @foreach($invoice->items as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $item->product_name ?? 'Item' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $item->description ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                ${{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                                ${{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    @else
                        {{-- Fallback to order items if invoice items not available --}}
                        @foreach($invoice->order->items as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $item->product->name ?? 'Product' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                SKU: {{ $item->product->sku ?? 'N/A' }}
                                @if($item->variant)
                                    | Variant: {{ $item->variant->name ?? 'N/A' }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                ${{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">
                                ${{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Invoice Totals --}}
        <div class="flex justify-end">
            <div class="w-80">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900 font-semibold">${{ number_format($invoice->subtotal ?? $invoice->total_amount, 2) }}</span>
                    </div>
                    @if(isset($invoice->tax) && $invoice->tax > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tax</span>
                        <span class="text-gray-900 font-semibold">${{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    @endif
                    @if(isset($invoice->shipping) && $invoice->shipping > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span class="text-gray-900 font-semibold">${{ number_format($invoice->shipping, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t-2 border-gray-300">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-indigo-600">${{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Information --}}
        @if($invoice->status === 'paid')
        <div class="mt-8 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-green-900">Payment Received</p>
                    <p class="text-xs text-green-700">This invoice has been paid in full.</p>
                </div>
            </div>
        </div>
        @elseif($invoice->status === 'void')
        <div class="mt-8 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-900">Invoice Voided</p>
                    <p class="text-xs text-red-700">This invoice has been voided and is no longer valid.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function markAsPaid(id) {
    if (!confirm('Mark this invoice as paid?')) return;
    
    fetch(`/dashboard/admin/invoices/${id}/mark-paid`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Invoice marked as paid successfully');
            location.reload();
        } else alert('Error: ' + d.message);
    });
}

function voidInvoice(id) {
    if (!confirm('Void this invoice? This action cannot be undone.')) return;
    
    fetch(`/dashboard/admin/invoices/${id}/void`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Invoice voided successfully');
            location.reload();
        } else alert('Error: ' + d.message);
    });
}

function regenerateInvoice(id) {
    if (!confirm('Regenerate this invoice? This will recalculate the total from order items.')) return;
    
    fetch(`/dashboard/admin/invoices/${id}/regenerate`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Invoice regenerated successfully');
            location.reload();
        } else alert('Error: ' + d.message);
    });
}
</script>
@endpush
@endsection
