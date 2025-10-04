@extends('layouts.main')
<div class="w-full h-screen bg-[#F1F5F9] flex">
  <x-vertical-navbar/>
  <div class="w-full mx-auto p-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Admin Wallet (System Fees)</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-gray-500">Total System Transaction Fees (all time)</p>
          <p class="text-3xl font-bold text-gray-900">PHP {{ $totalFees }}</p>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="px-6 py-4 border-b">
        <h2 class="text-lg font-semibold text-gray-800">Fee Transactions</h2>
      </div>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($transactions as $tx)
            <tr>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->created_at->format('Y-m-d H:i') }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->user?->name ?? '—' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->order_id ?? '—' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->meta['invoice_id'] ?? '—' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-green-700 font-semibold">+ {{ number_format($tx->amount, 2) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->reference }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-4 text-center text-gray-500">No system fee transactions found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="p-4">{{ $transactions->links() }}</div>
    </div>
  </div>
</div>
