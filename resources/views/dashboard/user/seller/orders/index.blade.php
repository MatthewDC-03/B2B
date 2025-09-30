    @extends('layouts.main')

    @section('main-content')
    <div class="w-full flex">
        <x-supplier-vertical-navbar />
        <div class="flex-1 px-4 md:px-6">
            <div class="max-w-7xl mx-auto py-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-3 md:space-y-0">
                    <h1 class="text-2xl font-bold text-indigo-600">Manage Orders</h1>
                    <a href="{{ route('seller.dashboard') }}"
                    class="inline-block px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-500 rounded-lg hover:bg-indigo-50">
                        ← Back to Dashboard
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Advanced Filters Section --}}
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
                    <div class="p-4 border-b border-gray-200">
                        <button id="toggle-filters" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            Advanced Filters
                        </button>
                    </div>
                    <div id="filters-content" class="hidden p-4">
                        <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Status</label>
                                <select name="status" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">All</option>
                                    @foreach(['pending','confirmed','rejected','cancelled'] as $s)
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
                                <label class="block text-sm text-gray-600 mb-1">Sort By</label>
                                <select name="sort" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
                                    <option value="amount_desc" {{ request('sort')==='amount_desc' ? 'selected' : '' }}>Amount (High → Low)</option>
                                    <option value="amount_asc" {{ request('sort')==='amount_asc' ? 'selected' : '' }}>Amount (Low → High)</option>
                                </select>
                            </div>
                            <div class="md:col-span-2 flex items-end gap-2">
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Apply Filters</button>
                                <a href="{{ route('seller.orders.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition">Clear</a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Quick Search Bar --}}
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex-1">
                        <input id="order-search"
                            type="text"
                            placeholder="Quick search by Order ID, Buyer name, or Status..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                    </div>
                    <div class="flex items-center gap-2">
                        <label for="per-page" class="text-sm text-gray-700 whitespace-nowrap">Show:</label>
                        <select id="per-page" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach(($allowedPerPage ?? [10,20,30,50,100]) as $n)
                                <option value="{{ $n }}" {{ (isset($perPage) && (int)$perPage === (int)$n) ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Orders Table --}}
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                    <div class="overflow-x-auto">
                        <div class="max-h-96 overflow-y-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-indigo-500 text-white sticky top-0">
                                    <tr>
                                        <th class="p-3 border-b border-indigo-400 font-medium w-16">#</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium">Order #</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium">Buyer</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium">Date</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium text-right">Total</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium text-center">Status</th>
                                        <th class="p-3 border-b border-indigo-400 font-medium text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="orders-tbody">
                                    @forelse($orders as $order)
                                        <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-indigo-50 transition-colors">
                                            <td class="p-3 border-b border-gray-200">{{ ($orders->firstItem() ?? 0) + $loop->index }}</td>
                                            <td class="p-3 border-b border-gray-200 font-medium">{{ $order->order_number ?? $order->id }}</td>
                                            <td class="p-3 border-b border-gray-200">{{ $order->buyer->companyname ?? $order->buyer->email ?? 'N/A' }}</td>
                                            <td class="p-3 border-b border-gray-200">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                            <td class="p-3 border-b border-gray-200 text-right font-semibold">₱{{ number_format($order->total_amount ?? 0, 2) }}</td>
                                            <td class="p-3 border-b border-gray-200 text-center">
                                                @if(View::exists('components.status-badge'))
                                                    <x-status-badge :status="$order->status" />
                                                @else
                                                    <span class="px-2 py-1 text-xs rounded-full
                                                        @if($order->status === 'confirmed') bg-green-100 text-green-800
                                                        @elseif($order->status === 'rejected') bg-red-100 text-red-800
                                                        @elseif($order->status === 'cancelled') bg-gray-100 text-gray-800
                                                        @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst($order->status ?? 'pending') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="p-3 border-b border-gray-200 text-center">
                                                <div class="flex items-center justify-center gap-1">
                                                    <a href="{{ route('seller.orders.show', $order) }}"
                                                    class="px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                                        View
                                                    </a>
                                                    <button type="button"
                                                            data-toggle="order-details"
                                                            data-target="#order-details-{{ $order->id }}"
                                                            class="px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 hover:underline">
                                                        Details
                                                    </button>
                                                    @if($order->invoice ?? false)
                                                        <a href="{{ route('seller.invoices.show', $order->invoice) }}"
                                                        class="px-2 py-1 text-xs font-medium text-purple-600 hover:text-purple-800 hover:underline">
                                                            Invoice
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- Expandable Details Row --}}
                                        <tr id="order-details-{{ $order->id }}" class="hidden">
                                            <td colspan="7" class="bg-gray-50 px-6 py-4">
                                                <div class="space-y-3">
                                                    <h4 class="text-sm font-medium text-gray-800 mb-2">Order Items:</h4>
                                                    @forelse($order->items ?? [] as $item)
                                                        @php
                                                            $image = null;
                                                            if (!empty($item->productVariant) && !empty($item->productVariant->image_signed_url)) {
                                                                $image = $item->productVariant->image_signed_url;
                                                            } elseif (!empty($item->product) && !empty($item->product->image_signed_url)) {
                                                                $image = $item->product->image_signed_url;
                                                            } else {
                                                                $image = optional(optional($item->product)->images->first())->image_url ?? null;
                                                            }
                                                        @endphp
                                                        <div class="flex items-center justify-between gap-4 py-2 border-b border-gray-200 last:border-b-0">
                                                            <div class="flex items-center gap-3 min-w-0">
                                                                <div class="w-10 h-10 rounded overflow-hidden bg-white border border-gray-200 flex items-center justify-center flex-shrink-0">
                                                                    @if($image)
                                                                        <img src="{{ $image }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                                                                    @else
                                                                        <img src="{{ asset('svg/bag.svg') }}" alt="No Image" class="w-6 h-6 opacity-50"/>
                                                                    @endif
                                                                </div>
                                                                <div class="min-w-0">
                                                                    <div class="text-sm font-medium text-gray-800 truncate">{{ $item->product_name ?? 'Unknown Product' }}</div>
                                                                    <div class="text-xs text-gray-500">Qty: {{ $item->quantity ?? 0 }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="text-right flex-shrink-0">
                                                                <div class="text-sm text-gray-700">₱{{ number_format($item->unit_price ?? 0, 2) }}</div>
                                                                <div class="text-xs text-gray-500">Total: ₱{{ number_format(($item->unit_price ?? 0) * ($item->quantity ?? 0), 2) }}</div>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="text-sm text-gray-500">No items found for this order.</div>
                                                    @endforelse
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="p-6 text-center text-gray-500">No orders found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Table Footer with Info and Per Page Selector --}}
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-t border-gray-200">
                        <div id="table-info" class="text-sm text-gray-700">
                            @if($orders->total() > 0)
                                Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                            @else
                                No orders found
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Pagination --}}
                <div id="orders-pagination" class="mt-4">
                    <!-- Pagination will be dynamically updated by JavaScript, fallback to Laravel pagination -->
                    @if($orders->hasPages())
                        {{ $orders->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    @php
        $ssrSeed = ($orders ?? collect())->map(function($o) {
            return [
                'id' => $o->id,
                'order_number' => $o->order_number ?? $o->id,
                'companyname' => $o->buyer->companyname ?? $o->buyer->email ?? 'N/A',
                'status' => $o->status ?? 'pending',
                'created_at' => $o->created_at->format('Y-m-d H:i'),
                'total_amount' => $o->total_amount ?? 0,
            ];
        })->values()->all();
    @endphp

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Element references
        const input = document.getElementById('order-search');
        const tbody = document.getElementById('orders-tbody');
        const pagination = document.getElementById('orders-pagination');
        const perPageSel = document.getElementById('per-page');
        const tableInfo = document.getElementById('table-info');
        const toggleFiltersBtn = document.getElementById('toggle-filters');
        const filtersContent = document.getElementById('filters-content');
        const indexUrl = `{{ route('seller.orders.index') }}`;

        // State variables
        let xhr = null;
        let searchTimeout = null;
        let lastQuery = '';
        const ssrSeed = @json($ssrSeed);
        let localCache = Array.isArray(ssrSeed) ? ssrSeed : [];
        let allOrders = [...localCache];

        // Toggle filters visibility
        if (toggleFiltersBtn && filtersContent) {
            toggleFiltersBtn.addEventListener('click', () => {
                const isHidden = filtersContent.classList.contains('hidden');
                const arrow = toggleFiltersBtn.querySelector('svg');

                if (isHidden) {
                    filtersContent.classList.remove('hidden');
                    arrow.style.transform = 'rotate(180deg)';
                } else {
                    filtersContent.classList.add('hidden');
                    arrow.style.transform = 'rotate(0deg)';
                }
            });
        }

        // Render table rows with enhanced data
        function renderRows(items, meta = null) {
            if (!Array.isArray(items) || items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="p-6 text-center text-gray-500">No orders found.</td></tr>`;
                return;
            }

            const currentPage = meta?.current_page ? Number(meta.current_page) : 1;
            const perPage = meta?.per_page ? Number(meta.per_page) : Number(perPageSel.value) || items.length;

            let html = '';
            items.forEach((o, idx) => {
                const zebra = idx % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                const number = ((currentPage - 1) * perPage) + idx + 1;
                const statusClass = getStatusClass(o.status);

                html += `
                    <tr class="${zebra} hover:bg-indigo-50 transition-colors">
                        <td class="p-3 border-b border-gray-200">${number}</td>
                        <td class="p-3 border-b border-gray-200 font-medium">${o.order_number ?? o.id ?? ''}</td>
                        <td class="p-3 border-b border-gray-200">${o.companyname ?? 'N/A'}</td>
                        <td class="p-3 border-b border-gray-200">${o.created_at ?? ''}</td>
                        <td class="p-3 border-b border-gray-200 text-right font-semibold">₱${formatNumber(o.total_amount || 0)}</td>
                        <td class="p-3 border-b border-gray-200 text-center">
                            <span class="${statusClass}">${capitalize(o.status || 'pending')}</span>
                        </td>
                        <td class="p-3 border-b border-gray-200 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="${indexUrl}/${o.id}" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">View</a>
                                <button type="button" data-toggle="order-details" data-target="#order-details-${o.id}" class="px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 hover:underline">Details</button>
                            </div>
                        </td>
                    </tr>`;
            });
            tbody.innerHTML = html;
        }

        // Helper functions
        function getStatusClass(status) {
            const baseClasses = 'px-2 py-1 text-xs rounded-full ';
            switch(status) {
                case 'confirmed': return baseClasses + 'bg-green-100 text-green-800';
                case 'rejected': return baseClasses + 'bg-red-100 text-red-800';
                case 'cancelled': return baseClasses + 'bg-gray-100 text-gray-800';
                default: return baseClasses + 'bg-yellow-100 text-yellow-800';
            }
        }

        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(num);
        }

        // Smart pagination function
        function renderPagination(meta) {
            if (!meta || Number(meta.last_page) <= 1) {
                pagination.classList.add('hidden');
                return;
            }

            const currentPage = Number(meta.current_page);
            const lastPage = Number(meta.last_page);

            let html = '<div class="flex items-center justify-center space-x-1">';

            // Previous button
            if (currentPage > 1) {
                html += `<button data-page="${currentPage - 1}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition">‹ Previous</button>`;
            }

            // Smart page number display
            if (lastPage <= 10) {
                for (let i = 1; i <= lastPage; i++) {
                    if (i === currentPage) {
                        html += `<button class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md">${i}</button>`;
                    } else {
                        html += `<button data-page="${i}" class="px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">${i}</button>`;
                    }
                }
            } else {
                const showPages = [];
                showPages.push(1);

                if (currentPage > 4) {
                    showPages.push('...');
                }

                const start = Math.max(2, currentPage - 1);
                const end = Math.min(lastPage - 1, currentPage + 1);

                for (let i = start; i <= end; i++) {
                    if (!showPages.includes(i)) {
                        showPages.push(i);
                    }
                }

                if (currentPage < lastPage - 3) {
                    if (!showPages.includes('...')) showPages.push('...');
                }

                if (!showPages.includes(lastPage)) {
                    showPages.push(lastPage);
                }

                showPages.forEach(page => {
                    if (page === '...') {
                        html += `<span class="px-3 py-2 text-sm text-gray-400">...</span>`;
                    } else if (page === currentPage) {
                        html += `<button class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md">${page}</button>`;
                    } else {
                        html += `<button data-page="${page}" class="px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">${page}</button>`;
                    }
                });
            }

            // Next button
            if (currentPage < lastPage) {
                html += `<button data-page="${currentPage + 1}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition">Next ›</button>`;
            }

            html += '</div>';
            pagination.innerHTML = html;
            pagination.classList.remove('hidden');

            // Bind click events
            pagination.querySelectorAll('button[data-page]').forEach(btn => {
                btn.addEventListener('click', () => {
                    fetchOrders(input.value.trim(), parseInt(btn.dataset.page));
                });
            });
        }

        // Update table info
        function updateTableInfo(meta) {
            if (!tableInfo || !meta) return;

            const fromItem = meta.from || ((meta.current_page - 1) * meta.per_page + 1);
            const toItem = meta.to || Math.min(meta.current_page * meta.per_page, meta.total);

            if (meta.total > 0) {
                tableInfo.textContent = `Showing ${fromItem} to ${toItem} of ${meta.total} orders`;
            } else {
                tableInfo.textContent = 'No orders found';
            }
        }

        // Fetch orders from server
        function fetchOrders(q = '', page = 1) {
            try {
                if (xhr && xhr.readyState !== 4) xhr.abort();

                const url = new URL(indexUrl, window.location.origin);
                if (q) url.searchParams.set('q', q);
                url.searchParams.set('per_page', perPageSel.value);
                if (page) url.searchParams.set('page', page);

                xhr = new XMLHttpRequest();
                xhr.open('GET', url.toString(), true);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.responseType = 'json';

                pagination?.classList.add('opacity-50', 'pointer-events-none');

                xhr.onreadystatechange = function () {
                    if (xhr.readyState !== 4) return;
                    pagination?.classList.remove('opacity-50', 'pointer-events-none');

                    if (xhr.status >= 200 && xhr.status < 300) {
                        const res = xhr.response || {};
                        let items = [];
                        let meta = null;

                        if (Array.isArray(res.data)) {
                            items = res.data;
                            meta = res.meta ?? {
                                current_page: res.current_page ?? page,
                                last_page: res.last_page ?? 1,
                                per_page: res.per_page ?? Number(perPageSel.value),
                                total: res.total ?? items.length,
                            };
                        } else if (Array.isArray(res)) {
                            items = res;
                        }

                        if (q === lastQuery) {
                            localCache = items;
                            if (!q || q.length === 0) {
                                allOrders = [...items];
                            }
                        }

                        renderRows(items, meta);
                        updateTableInfo(meta);
                        renderPagination(meta);
                    } else {
                        console.error("Failed fetching orders:", xhr.status, xhr.statusText);
                    }
                };

                xhr.send();
            } catch (e) {
                console.error(e);
            }
        }

        // Real-time client-side filtering
        function filterOrdersInstantly(query) {
            if (!query || query.length === 0) {
                return allOrders;
            }

            const searchTerms = query.toLowerCase().split(' ').filter(term => term.length > 0);

            return allOrders.filter(order => {
                const searchableText = [
                    order.id?.toString() || '',
                    order.order_number?.toString() || '',
                    order.companyname || '',
                    order.status || ''
                ].join(' ').toLowerCase();

                return searchTerms.every(term => searchableText.includes(term));
            });
        }

        // Handle input with real-time filtering
        function handleInput() {
            const q = input.value.trim();
            lastQuery = q;

            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }

            // Instant client-side filtering
            const filteredOrders = filterOrdersInstantly(q);
            const perPage = Number(perPageSel.value);
            const totalPages = Math.ceil(filteredOrders.length / perPage);
            const currentPageData = filteredOrders.slice(0, perPage);

            const meta = {
                current_page: 1,
                last_page: totalPages,
                per_page: perPage,
                total: filteredOrders.length,
                from: filteredOrders.length > 0 ? 1 : 0,
                to: Math.min(perPage, filteredOrders.length)
            };

            renderRows(currentPageData, meta);
            updateTableInfo(meta);
            renderPagination(meta);

            // Debounced server call
            searchTimeout = setTimeout(() => {
                if (q === input.value.trim()) {
                    fetchOrders(q, 1);
                }
            }, 300);
        }

        // Initialize with current page data
        const initialMeta = {
            current_page: {{ $orders->currentPage() ?? 1 }},
            last_page: {{ $orders->lastPage() ?? 1 }},
            per_page: {{ $perPage ?? 10 }},
            total: {{ $orders->total() ?? 0 }},
            from: {{ $orders->firstItem() ?? 0 }},
            to: {{ $orders->lastItem() ?? 0 }}
        };

        updateTableInfo(initialMeta);
        renderPagination(initialMeta);

        // Event listeners
        input.addEventListener('input', handleInput);

        perPageSel.addEventListener('change', () => {
            const currentQuery = input.value.trim();
            if (currentQuery) {
                handleInput();
            } else {
                fetchOrders('', 1);
            }
        });

        // Order details toggle functionality
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-toggle="order-details"]');
            if (!btn) return;

            const target = btn.getAttribute('data-target');
            if (!target) return;

            const row = document.querySelector(target);
            if (!row) return;

            row.classList.toggle('hidden');
        });
    });
    </script>
    @endpush

    @endsection
