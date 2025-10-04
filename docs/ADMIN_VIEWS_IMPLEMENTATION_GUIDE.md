# Admin Views Implementation Guide

## Overview
This guide provides the structure and code for all System Admin panel views, designed to work with your existing Blade components and TailwindCSS styling.

## Completed Views

### ✅ 1. Main Layout
**File:** `resources/views/dashboard/admin/admin-main.blade.php`
- Extended `layouts.main`
- Includes `<x-vertical-navbar/>` and `<x-navbar/>`
- Provides `@yield('admin-content')` section
- Mobile-responsive with hamburger menu

### ✅ 2. Dashboard
**File:** `resources/views/dashboard/admin/dashboard.blade.php`
- Real-time statistics cards (users, products, orders, invoices)
- Recent activity feeds
- Recent users list
- Recent orders list
- Recent audit logs table
- Cache refresh button
- Links to filtered views

### ✅ 3. Users Index (Enhanced)
**File:** `resources/views/dashboard/admin/users/index-enhanced.blade.php`
- Statistics cards (total, pending, buyers, suppliers)
- Advanced filters (search, role, status, approval)
- Paginated users table with company logos
- Actions: View, Approve, Activate/Deactivate
- AJAX-powered approve/activate/deactivate
- Company ID modal on approval
- Reuses `<x-status-badge/>` component
- Reuses `components.modal` component

## Views to Create

### 4. User Details View
**File:** `resources/views/dashboard/admin/users/show.blade.php`

```blade
@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header with Back Button --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard.admin.users.index') }}" class="text-indigo-600 hover:text-indigo-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $user->companyname }}</h1>
                <p class="text-gray-600 mt-1">User ID: {{ $user->id }} | Company ID: {{ $user->company_id ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            @if(!$user->is_approved && $user->is_activated)
                <button onclick="approveUser({{ $user->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Approve User
                </button>
            @endif
            @if($user->status === 'active')
                <button onclick="deactivateUser({{ $user->id }})" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                    Deactivate
                </button>
            @else
                <button onclick="activateUser({{ $user->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Activate
                </button>
            @endif
            <button onclick="resetPassword({{ $user->id }})" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                Reset Password
            </button>
        </div>
    </div>

    {{-- User Info Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Company Profile --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Company Profile</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-600">Company Name</label>
                    <p class="text-gray-900 mt-1">{{ $user->companyname }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Role</label>
                    <p class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $user->role === 'buyer' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900 mt-1">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Phone</label>
                    <p class="text-gray-900 mt-1">{{ $user->phone }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Industry</label>
                    <p class="text-gray-900 mt-1">{{ $user->industry }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Status</label>
                    <p class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if($user->status === 'active') bg-green-100 text-green-800
                            @elseif($user->status === 'suspended') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($user->status) }}
                        </span>
                    </p>
                </div>
                <div class="col-span-2">
                    <label class="text-sm font-medium text-gray-600">Address</label>
                    <p class="text-gray-900 mt-1">{{ $user->full_address ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- Status & Wallet --}}
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Account Status</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Approved</span>
                        <span class="font-semibold {{ $user->is_approved ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $user->is_approved ? 'Yes' : 'Pending' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Activated</span>
                        <span class="font-semibold {{ $user->is_activated ? 'text-green-600' : 'text-gray-600' }}">
                            {{ $user->is_activated ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Registered</span>
                        <span class="text-gray-900">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            @if($user->wallet)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Wallet</h2>
                <div class="text-center">
                    <p class="text-3xl font-bold text-indigo-600">${{ number_format($user->wallet->balance, 2) }}</p>
                    <p class="text-sm text-gray-600 mt-1">Current Balance</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Activity Tabs --}}
    <div class="bg-white rounded-lg shadow">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="showTab('products')" id="tab-products" class="tab-button active px-6 py-4 text-sm font-medium border-b-2 border-indigo-600 text-indigo-600">
                    Products ({{ $user->products->count() }})
                </button>
                <button onclick="showTab('orders')" id="tab-orders" class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Orders ({{ $user->buyerOrders->count() + $user->sellerOrders->count() }})
                </button>
            </nav>
        </div>

        {{-- Products Tab --}}
        <div id="content-products" class="tab-content p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($user->products->take(10) as $product)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->sku }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->stock }}</td>
                        <td class="px-6 py-4">
                            <x-status-badge :status="$product->is_approved ? 'approved' : 'pending'" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No products</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Orders Tab --}}
        <div id="content-orders" class="tab-content hidden p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($user->buyerOrders->take(5) as $order)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Purchase</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                    @foreach($user->sellerOrders->take(5) as $order)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Sale</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showTab(tab) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-button').forEach(el => {
        el.classList.remove('border-indigo-600', 'text-indigo-600', 'active');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab
    document.getElementById('content-' + tab).classList.remove('hidden');
    document.getElementById('tab-' + tab).classList.add('border-indigo-600', 'text-indigo-600', 'active');
    document.getElementById('tab-' + tab).classList.remove('border-transparent', 'text-gray-500');
}

function approveUser(userId) {
    if (!confirm('Approve this user?')) return;
    fetch(`/dashboard/admin/users/${userId}/approve`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    }).then(r => r.json()).then(d => {
        if (d.success) { alert('User approved! Company ID: ' + d.companyId); location.reload(); }
        else alert('Error: ' + d.message);
    });
}

function deactivateUser(userId) {
    if (!confirm('Deactivate this user?')) return;
    fetch(`/dashboard/admin/users/${userId}/deactivate`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert('Error: ' + d.message);
    });
}

function activateUser(userId) {
    if (!confirm('Activate this user?')) return;
    fetch(`/dashboard/admin/users/${userId}/activate`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert('Error: ' + d.message);
    });
}

function resetPassword(userId) {
    if (!confirm('Reset password for this user? A temporary password will be generated.')) return;
    fetch(`/dashboard/admin/users/${userId}/reset-password`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    }).then(r => r.json()).then(d => {
        if (d.success) {
            alert('Password reset! Temporary password: ' + d.temporary_password + '\n\nPlease share this with the user securely.');
        } else alert('Error: ' + d.message);
    });
}
</script>
@endpush
@endsection
```

### 5. Products Index View
**File:** `resources/views/dashboard/admin/products/index.blade.php`

**Key Features:**
- Statistics cards (total, approved, pending, in/out of stock)
- Filters: search, category, seller, approval status
- Paginated products table
- Actions: View, Approve, Reject, Delete
- Reuses `<x-status-badge/>` component

**Controller:** `ProductAdminController@index` already implemented

### 6. Orders Index View
**File:** `resources/views/dashboard/admin/orders/index.blade.php`

**Key Features:**
- Statistics cards (total, by status, total value)
- Filters: search, status, buyer, seller, date range
- Paginated orders table
- Action: View details
- Reuses `<x-status-badge/>` component

**Controller:** `OrderAdminController@index` already implemented

### 7. Invoices Index View
**File:** `resources/views/dashboard/admin/invoices/index.blade.php`

**Key Features:**
- Statistics cards (total, unpaid/paid amounts, overdue)
- Filters: search, status, date range
- Paginated invoices table
- Actions: View, Mark Paid, Void, Regenerate
- Reuses `<x-status-badge/>` component

**Controller:** `InvoiceAdminController@index` already implemented

### 8. System Settings View
**File:** `resources/views/dashboard/admin/settings/system.blade.php`

**Key Features:**
- Grouped settings (branding, general, storage)
- Editable form fields
- Save button with AJAX
- Settings cached for performance

**Controller:** `SystemSettingsController@index` already implemented

### 9. Audit Logs View
**File:** `resources/views/dashboard/admin/audit-logs/index.blade.php`

**Key Features:**
- Filters: admin, action, entity type, date range
- Paginated logs table
- Shows old/new values
- IP address and user agent display
- Action: View details

**Controller:** `AuditLogController@index` already implemented

## Component Reuse Strategy

### Existing Components to Reuse:
1. **`<x-status-badge :status="$status" />`** - For order/invoice/product status
2. **`<x-modal id="..." title="..." />`** - For confirmation dialogs
3. **`<x-vertical-navbar/>`** - Admin sidebar navigation
4. **`<x-navbar/>`** - Top navigation bar

### Layout Structure:
```blade
@extends('dashboard.admin.admin-main')

@section('admin-content')
    <!-- Your content here -->
@endsection

@push('scripts')
    <!-- Your JavaScript here -->
@endpush
```

## JavaScript Patterns

### AJAX Action Pattern:
```javascript
function performAction(id, action) {
    if (!confirm(`Are you sure you want to ${action}?`)) return;
    
    fetch(`/dashboard/admin/resource/${id}/${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
        console.error('Error:', error);
    });
}
```

## Styling Conventions

### Card:
```html
<div class="bg-white rounded-lg shadow p-6">
    <!-- Content -->
</div>
```

### Table:
```html
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <!-- Headers -->
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <!-- Rows -->
        </tbody>
    </table>
</div>
```

### Button Primary:
```html
<button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
    Action
</button>
```

### Button Secondary:
```html
<button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
    Cancel
</button>
```

## Next Steps

1. ✅ Dashboard view - COMPLETED
2. ✅ Users index view - COMPLETED  
3. ⏳ User details view - CREATE USING TEMPLATE ABOVE
4. ⏳ Products index view - ENHANCE EXISTING
5. ⏳ Orders index view - ENHANCE EXISTING
6. ⏳ Invoices index view - CREATE NEW
7. ⏳ System settings view - CREATE NEW
8. ⏳ Audit logs view - CREATE NEW

All views follow the same pattern and reuse existing components for consistency.
