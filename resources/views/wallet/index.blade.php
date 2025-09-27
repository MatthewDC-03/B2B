@extends('layouts.main')

@section('main-content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">My Wallet</h1>

    @if(session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-gray-500">Current Balance</div>
                <div class="text-3xl font-bold">₱ {{ number_format($wallet->balance, 2) }}</div>
            </div>
            <div class="space-x-2">
                {{-- [B2B Wallet Top-Up] Deprecated immediate top-up buttons replaced with link to request-based flow --}}
                <a href="{{ route('wallet.topups.page') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block">
                    Submit Top-Up Request
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-3">Transaction History</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2 text-sm capitalize">{{ $tx->type }}</td>
                            <td class="px-4 py-2 text-sm">{{ $tx->status }}</td>
                            <td class="px-4 py-2 text-sm {{ $tx->type === 'payment' ? 'text-red-600' : 'text-green-600' }}">
                                {{ $tx->type === 'payment' ? '-' : '+' }} ₱ {{ number_format($tx->amount, 2) }}
                            </td>
                            <td class="px-4 py-2 text-sm">
                                @if($tx->order_id)
                                    #{{ $tx->order_id }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-center text-gray-500">No transactions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
