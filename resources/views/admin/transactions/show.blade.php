@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <nav class="mb-4 text-sm" aria-label="Breadcrumb">
        <ol class="list-reset flex text-gray-500">
            <li><a href="{{ route('dashboard.admin.page') }}" class="hover:text-gray-700">Admin Dashboard</a></li>
            <li class="mx-2">/</li>
            <li><a href="{{ route('dashboard.admin.transactions.page') }}" class="hover:text-gray-700">Transactions</a></li>
            <li class="mx-2">/</li>
            <li class="text-gray-700 font-medium">Transaction #{{ $transaction->id }}</li>
        </ol>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-indigo-600">Transaction Details</h1>
        <a href="{{ route('dashboard.admin.transactions.page') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-lg shadow hover:bg-gray-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to List
        </a>
    </div>

    <!-- Transaction Information Card -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold">Transaction Information</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">#{{ $transaction->id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Tracking ID</label>
                        <p class="mt-1 text-base font-mono text-gray-900">{{ $transaction->reference ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Type</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($transaction->type === 'topup') bg-green-100 text-green-800
                                @elseif($transaction->type === 'payment') bg-blue-100 text-blue-800
                                @elseif($transaction->type === 'refund') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($transaction->type) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($transaction->status === 'success') bg-green-100 text-green-800
                                @elseif($transaction->status === 'failed') bg-red-100 text-red-800
                                @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Amount</label>
                        <p class="mt-1 text-2xl font-bold
                            @if($transaction->type === 'payment') text-red-600
                            @else text-green-600
                            @endif">
                            {{ $transaction->type === 'payment' ? '-' : '+' }} ₱ {{ number_format($transaction->amount, 2) }}
                        </p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">User</label>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $transaction->user->companyname ?? 'N/A' }}
                            <span class="text-sm text-gray-500">({{ $transaction->user->company_id ?? '-' }})</span>
                        </p>
                        <p class="text-sm text-gray-500">{{ $transaction->user->email ?? '-' }}</p>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800 mt-1">
                            {{ ucfirst($transaction->user->role ?? 'buyer') }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Balance Change</label>
                        <p class="mt-1 text-sm text-gray-700">
                            <span class="font-mono">₱ {{ number_format($transaction->old_balance ?? 0, 2) }}</span>
                            <svg class="inline w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                            <span class="font-mono font-semibold">₱ {{ number_format($transaction->new_balance ?? 0, 2) }}</span>
                        </p>
                    </div>

                    @if($transaction->order_id)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Related Order</label>
                        <p class="mt-1">
                            <a href="{{ route('dashboard.admin.orders.show', $transaction->order_id) }}" 
                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Order #{{ $transaction->order->order_number ?? $transaction->order_id }}
                            </a>
                        </p>
                        @if($transaction->order)
                        <p class="text-sm text-gray-500">
                            Amount: ₱ {{ number_format($transaction->order->total_amount, 2) }} | 
                            Status: {{ ucfirst($transaction->order->status) }}
                        </p>
                        @endif
                    </div>
                    @endif

                    @if($transaction->admin)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Processed By</label>
                        <p class="mt-1 text-base text-gray-900">{{ $transaction->admin->user ?? $transaction->admin->email }}</p>
                        <p class="text-sm text-gray-500">Admin ({{ $transaction->admin->role ?? 'admin' }})</p>
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Created At</label>
                        <p class="mt-1 text-base text-gray-900">{{ $transaction->created_at->format('M d, Y h:i A') }}</p>
                        <p class="text-sm text-gray-500">{{ $transaction->created_at->diffForHumans() }}</p>
                    </div>

                    @if($transaction->updated_at && $transaction->updated_at != $transaction->created_at)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Updated At</label>
                        <p class="mt-1 text-base text-gray-900">{{ $transaction->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            @if($transaction->remarks)
            <div class="mt-6 pt-6 border-t">
                <label class="block text-sm font-medium text-gray-500">Remarks</label>
                <p class="mt-2 text-base text-gray-900 whitespace-pre-wrap">{{ $transaction->remarks }}</p>
            </div>
            @endif

            @if($transaction->meta && count($transaction->meta) > 0)
            <div class="mt-6 pt-6 border-t">
                <label class="block text-sm font-medium text-gray-500 mb-2">Metadata</label>
                <div class="bg-gray-50 rounded-lg p-4">
                    <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($transaction->meta, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Top-Up Request Details (if applicable) -->
    @if($topup)
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold">Related Top-Up Request</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Top-Up ID</label>
                        <p class="mt-1 text-base font-semibold text-gray-900">#{{ $topup->id }}</p>
                    </div>

                    @if($topup->reference_number)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Payment Reference</label>
                        <p class="mt-1 text-base font-mono font-semibold text-gray-900">{{ $topup->reference_number }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Payment Mode</label>
                        <p class="mt-1 text-base text-gray-900">{{ ucwords(str_replace(['_', '-'], ' ', $topup->mode ?? '-')) }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Requested At</label>
                        <p class="mt-1 text-base text-gray-900">{{ $topup->requested_at ? $topup->requested_at->format('M d, Y h:i A') : '-' }}</p>
                    </div>

                    @if($topup->processed_at)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Processed At</label>
                        <p class="mt-1 text-base text-gray-900">{{ $topup->processed_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @endif

                    @if($topupSignedUrl)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Receipt</label>
                        <p class="mt-2">
                            <a href="{{ $topupSignedUrl }}" 
                               target="_blank" 
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                View Receipt
                            </a>
                            <span class="ml-2 text-xs text-gray-500">(Expires in 1 hour)</span>
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            @if($topup->notes)
            <div class="mt-6 pt-6 border-t">
                <label class="block text-sm font-medium text-gray-500">Notes</label>
                <p class="mt-2 text-base text-gray-900 whitespace-pre-wrap">{{ $topup->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif


    <!-- Transaction Receipt (if available) -->
    @if($receiptSignedUrl && $transaction->receipts->isNotEmpty())
    <div class="bg-white shadow rounded-lg mt-6">
        <div class="border-b px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold">Transaction Receipt</h2>
            <a href="{{ $receiptSignedUrl }}" 
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                View Receipt
            </a>
        </div>
        <div class="p-6">
            @php
                $receipt = $transaction->receipts->first();
                $extension = pathinfo($receipt->file_path, PATHINFO_EXTENSION);
                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                $isPdf = strtolower($extension) === 'pdf';
            @endphp

            <div class="mb-4 text-sm text-gray-600">
                <p><strong>File:</strong> {{ $receipt->file_name }}</p>
                <p><strong>Size:</strong> {{ $receipt->formatted_size }}</p>
                <p><strong>Uploaded:</strong> {{ $receipt->uploaded_at->format('M d, Y h:i A') }}</p>
                @if($receipt->uploader)
                <p><strong>Uploaded by:</strong> {{ $receipt->uploader->companyname ?? $receipt->uploader->email }}</p>
                @endif
            </div>

            @if($isImage)
                <div class="flex justify-center">
                    <img src="{{ $receiptSignedUrl }}" 
                         alt="Transaction Receipt" 
                         class="max-w-full h-auto rounded-lg border border-gray-300 shadow-sm">
                </div>
            @elseif($isPdf)
                <div class="aspect-[8.5/11] w-full">
                    <iframe src="{{ $receiptSignedUrl }}" 
                            class="w-full h-full rounded-lg border border-gray-300"
                            frameborder="0"></iframe>
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Preview not available for this file type</p>
                    <a href="{{ $receiptSignedUrl }}" 
                       download 
                       class="mt-4 inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200">
                        Download File
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
