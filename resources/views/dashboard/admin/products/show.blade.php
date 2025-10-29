@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header with Back Button --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard.admin.products.index') }}" class="text-indigo-600 hover:text-indigo-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
                <p class="text-gray-600 mt-1">SKU: {{ $product->sku }} | Product ID: {{ $product->id }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            @if(!$product->is_approved)
                <button onclick="approveProduct({{ $product->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Approve
                </button>
                <button onclick="rejectProduct({{ $product->id }})" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Reject
                </button>
            @endif
            <button onclick="deleteProduct({{ $product->id }})" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                Delete
            </button>
        </div>
    </div>

    {{-- Product Info Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Product Images --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Images</h2>
            @if($product->images && $product->images->count() > 0)
                <div class="grid grid-cols-2 gap-4">
                    @foreach($product->images as $image)
                        <img src="{{ $image->image_url }}" alt="{{ $product->name }}" class="w-full h-32 object-cover rounded-lg">
                    @endforeach
                </div>
            @else
                <div class="bg-gray-100 rounded-lg p-8 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-500 mt-2">No images</p>
                </div>
            @endif
        </div>

        {{-- Product Details --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-600">Product Name</label>
                    <p class="text-gray-900 mt-1">{{ $product->name }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">SKU</label>
                    <p class="text-gray-900 mt-1">{{ $product->sku }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Category</label>
                    <p class="text-gray-900 mt-1">{{ $product->category->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Seller</label>
                    <p class="text-gray-900 mt-1">
                        <a href="{{ route('dashboard.admin.users.show', $product->seller_id) }}" class="text-indigo-600 hover:text-indigo-900">
                            {{ $product->seller->companyname }}
                        </a>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Price</label>
                    <p class="text-gray-900 mt-1 text-2xl font-bold">${{ number_format($product->price, 2) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Stock</label>
                    <p class="text-gray-900 mt-1">
                        <span class="text-xl font-semibold {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Status</label>
                    <p class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_approved ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                            {{ $product->is_approved ? 'Approved' : 'Pending Approval' }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Created</label>
                    <p class="text-gray-900 mt-1">{{ $product->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div class="col-span-2">
                    <label class="text-sm font-medium text-gray-600">Description</label>
                    <p class="text-gray-900 mt-1">{{ $product->description ?? 'No description' }}</p>
                </div>
                @if($product->moderation_notes)
                <div class="col-span-2">
                    <label class="text-sm font-medium text-gray-600">Moderation Notes</label>
                    <p class="text-red-600 mt-1 bg-red-50 p-3 rounded">{{ $product->moderation_notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Product Variants --}}
    @if($product->variants && $product->variants->count() > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Variants ({{ $product->variants->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Variant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attributes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pricing</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($product->variants as $variant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $variant->name ?? 'Variant #' . $variant->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @foreach($variant->attributes as $attr)
                                <span class="inline-block px-2 py-1 text-xs bg-gray-100 rounded mr-1">
                                    {{ $attr->attribute->name }}: {{ $attr->value->value }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $variant->sku }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $variant->stock }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            @if($variant->prices && $variant->prices->count() > 0)
                                @foreach($variant->prices as $price)
                                    <div>{{ $price->min_quantity }}-{{ $price->max_quantity }}: ${{ number_format($price->price, 2) }}</div>
                                @endforeach
                            @else
                                <span class="text-gray-400">No pricing</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

{{-- Reject Modal --}}
@include('components.modal', [
    'id' => 'rejectModal',
    'title' => 'Reject Product',
    'slot' => '
        <form id="rejectForm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Reason for rejection</label>
            <textarea id="rejectNotes" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="Enter moderation notes..."></textarea>
            <div class="mt-4 flex gap-2">
                <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Reject Product</button>
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
            </div>
        </form>
    '
])

@push('scripts')
<script>
function approveProduct(id) {
    if (!confirm('Approve this product?')) return;
    
    fetch(`/dashboard/admin/products/${id}/approve`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) location.reload();
        else alert('Error: ' + d.message);
    });
}

function rejectProduct(id) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectModal').classList.add('flex');
    
    document.getElementById('rejectForm').onsubmit = function(e) {
        e.preventDefault();
        const notes = document.getElementById('rejectNotes').value;
        
        fetch(`/dashboard/admin/products/${id}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ notes })
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                closeRejectModal();
                location.reload();
            } else alert('Error: ' + d.message);
        });
    };
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectModal').classList.remove('flex');
    document.getElementById('rejectNotes').value = '';
}

function deleteProduct(id) {
    if (!confirm('Delete this product? This action cannot be undone.')) return;
    
    fetch(`/dashboard/admin/products/${id}`, {
        method: 'DELETE',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Product deleted successfully');
            window.location.href = '{{ route("dashboard.admin.products.index") }}';
        } else alert('Error: ' + d.message);
    });
}

document.addEventListener('click', function(e) {
    if (e.target.id === 'rejectModal') {
        closeRejectModal();
    }
});
</script>
@endpush
@endsection
