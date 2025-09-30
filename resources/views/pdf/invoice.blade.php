<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Invoice PDF</title>
  <style>
    body { font-family: Helvetica; font-size: 12px; color: #111; }
    .header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 16px; }
    .title { font-size: 20px; font-weight: bold; color: #4f46e5; }
    .badge { display:inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 11px; }
    .b-unpaid { background:#fef9c3; color:#854d0e; }
    .b-paid { background:#dcfce7; color:#166534; }
    .b-void { background:#e5e7eb; color:#374151; }
    .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
    .card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; }
    .muted { color:#6b7280; }
    table { width: 100%; border-collapse: collapse; }
    thead th { background: #eef2ff; color:#111827; text-align: left; padding: 8px; font-weight:600; }
    tbody td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
    tfoot td { padding: 8px; }
    .right { text-align: right; }
    .center { text-align: center; }
  </style>
</head>
<body>
  <div class="header">
    <div>
      <div class="title">Invoice #{{ $invoice->invoice_number }}</div>
      <div class="muted">Order #{{ $invoice->order->order_number }} • {{ $invoice->created_at->format('Y-m-d') }}</div>
    </div>
    <div>
      @php
        $badgeClass = match($invoice->status){
          'unpaid' => 'badge b-unpaid',
          'paid' => 'badge b-paid',
          default => 'badge b-void'
        };
      @endphp
      <span class="{{ $badgeClass }}">{{ ucfirst($invoice->status) }}</span>
    </div>
  </div>

  <div class="grid">
    <div class="card">
      <div style="font-weight:600; margin-bottom:6px;">From (Seller)</div>
      <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
        @php $sellerLogo = $invoice->order->seller?->logo_url; @endphp
        <img src="{{ $sellerLogo ?? asset('images/b2b.jpg') }}" alt="Seller Logo" style="width:36px;height:36px;border-radius:9999px;object-fit:cover;border:1px solid #e5e7eb;"/>
        <div style="font-weight:600;">{{ $invoice->order->seller->companyname ?? 'N/A' }}</div>
      </div>
      <div><span class="muted">Email:</span> {{ $invoice->order->seller->email ?? 'N/A' }}</div>
    </div>
    <div class="card">
      <div style="font-weight:600; margin-bottom:6px;">Bill To (Buyer)</div>
      <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
        @php $buyerLogo = $invoice->order->buyer?->logo_url; @endphp
        <img src="{{ $buyerLogo ?? asset('images/b2b.jpg') }}" alt="Buyer Logo" style="width:36px;height:36px;border-radius:9999px;object-fit:cover;border:1px solid #e5e7eb;"/>
        <div style="font-weight:600;">{{ $invoice->order->buyer->companyname ?? 'N/A' }}</div>
      </div>
      <div><span class="muted">Email:</span> {{ $invoice->order->buyer->email ?? 'N/A' }}</div>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px;">
    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th class="center">Qty</th>
          <th class="right">Unit Price</th>
          <th class="right">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($invoice->items as $item)
          <tr>
            <td>{{ $item->description }}</td>
            <td class="center">{{ $item->quantity }}</td>
            <td class="right">₱{{ number_format($item->unit_price, 2) }}</td>
            <td class="right">₱{{ number_format($item->total_price, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
      @php
        $subtotal = $invoice->items->sum('total_price');
        $taxRate = 0.00; // adjust as needed
        $taxAmount = $subtotal * $taxRate;
        $grandTotal = $subtotal + $taxAmount;
      @endphp
      <tfoot>
        <tr>
          <td colspan="3" class="right">Subtotal</td>
          <td class="right">₱{{ number_format($subtotal, 2) }}</td>
        </tr>
        <tr>
          <td colspan="3" class="right">Tax ({{ number_format($taxRate*100, 0) }}%)</td>
          <td class="right">₱{{ number_format($taxAmount, 2) }}</td>
        </tr>
        <tr>
          <td colspan="3" class="right" style="font-weight:700;">Grand Total</td>
          <td class="right" style="font-weight:800;">₱{{ number_format($grandTotal, 2) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="muted">Generated for {{ $role === 'buyer' ? 'Buyer' : 'Seller' }} on {{ now()->format('Y-m-d H:i') }}</div>
</body>
</html>
