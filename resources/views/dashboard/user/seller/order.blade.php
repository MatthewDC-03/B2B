@extends('layouts.main')

@section('main-content')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="flex flex-col md:flex-row p-10 justify-between items-start md:items-center mb-4 space-y-3 md:space-y-0">
            <h1 class="text-2xl font-bold">Manage Orders</h1>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <input id="order-search" type="text" placeholder="Search by Order ID or Buyer..." class="w-full md:w-80 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>
        </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <!-- Table container with fixed height and scroll -->
            <div class="overflow-x-auto">
                <div class="max-h-96 overflow-y-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-indigo-500 text-white sticky top-0">
                            <tr>
                                <th class="p-3 border-b border-indigo-400 font-medium w-16">#</th>
                                <th class="p-3 border-b border-indigo-400 font-medium w-20">Image</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Order ID</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Buyer</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Status</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Created</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="orders-tbody">
                            @forelse($orders as $order)
                                <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
                                    <td class="p-3 border-b border-gray-200">{{ ($orders->firstItem() ?? 0) + $loop->index }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        @php
                                            $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                                            $firstItem = $order->items->first() ?? null;
                                            $img = $placeholder;
                                            if ($firstItem) {
                                                if (!empty($firstItem->productVariant?->image_signed_url)) {
                                                    $img = $firstItem->productVariant->image_signed_url;
                                                } elseif (!empty($firstItem->product?->image_signed_url)) {
                                                    $img = $firstItem->product->image_signed_url;
                                                }
                                            }
                                        @endphp
                                        <img src="{{ $img }}" class="w-12 h-12 object-cover rounded border" alt="" loading="lazy" decoding="async" />
                                    </td>
                                    <td class="p-3 border-b border-gray-200">{{ $order->id }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        <div class="flex items-center gap-2 min-w-0">
                                            @php $bLogo = $order->buyer?->logo_url; @endphp
                                            <img src="{{ $bLogo ?? asset('images/b2b.jpg') }}" alt="Buyer Logo" class="w-8 h-8 rounded-full object-cover border border-gray-200" loading="lazy" decoding="async" width="32" height="32">
                                            <span class="truncate">{{ $order->buyer->companyname ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="p-3 border-b border-gray-200">{{ ucfirst($order->status ?? 'pending') }}</td>
                                    <td class="p-3 border-b border-gray-200">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        <a href="{{ route('seller.orders.show', $order) }}" class="text-blue-600 hover:underline">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-3 text-center text-gray-500">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-t border-gray-200">
                <div class="flex items-center gap-2">
                    <label for="per-page" class="text-sm text-gray-700">Show:</label>
                    <select id="per-page" class="px-3 py-2 border border-gray-300 rounded outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach(($allowedPerPage ?? [1,10,20,30,50,100]) as $n)
                            <option value="{{ $n }}" {{ (isset($perPage) && (int)$perPage === (int)$n) ? 'selected' : '' }}>{{ $n }} per page</option>
                        @endforeach
                    </select>
                </div>
                <div id="table-info" class="text-sm text-gray-700">
                    @if($orders->total() > 0)
                        Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                    @else
                        No orders found
                    @endif
                </div>
            </div>
        </div>

        <div id="orders-pagination" class="mt-4">
            <!-- Pagination will be dynamically generated by JavaScript -->
        </div>

    </div>
 </div>
@php
    $ssrSeed = ($orders ?? collect())->map(function($o) {
        $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
        $img = $placeholder;
        try {
            $first = $o->items->first() ?? null;
            if ($first) {
                if (!empty($first->productVariant?->image_signed_url)) {
                    $img = $first->productVariant->image_signed_url;
                } elseif (!empty($first->product?->image_signed_url)) {
                    $img = $first->product->image_signed_url;
                }
            }
        } catch (\Throwable $e) {}
        return [
            'id' => $o->id,
            'companyname' => $o->buyer->companyname ?? 'N/A',
            'status' => $o->status ?? 'pending',
            'created_at' => $o->created_at->format('Y-m-d H:i'),
            'image_url' => $img,
        ];
    })->values()->all();
@endphp
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('order-search');
  const tbody = document.getElementById('orders-tbody');
  const pagination = document.getElementById('orders-pagination');
  const perPageSel = document.getElementById('per-page');
  const tableInfo = document.getElementById('table-info');
  const indexUrl = `{{ route('seller.orders.index') }}`;

  let xhr = null;
  let searchTimeout = null;
  let lastQuery = '';
  const ssrSeed = @json($ssrSeed);
  let localCache = Array.isArray(ssrSeed) ? ssrSeed : [];
  let allOrders = [...localCache]; // Keep full dataset for client-side filtering

  function renderRows(items, meta = null){
    if (!Array.isArray(items) || items.length === 0){
      tbody.innerHTML = `<tr><td colspan="6" class="p-3 text-center text-gray-500">No orders found.</td></tr>`;
      return;
    }
    const currentPage = meta?.current_page ? Number(meta.current_page) : 1;
    const perPage = meta?.per_page ? Number(meta.per_page) : Number(perPageSel.value) || items.length;
    let html = '';
    items.forEach((o, idx) => {
      const zebra = idx % 2 === 0 ? 'bg-white' : 'bg-gray-50';
      const number = ((currentPage - 1) * perPage) + idx + 1;
      const placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
      html += `
        <tr class="${zebra} hover:bg-gray-100">
          <td class="p-3 border-b border-gray-200">${number}</td>
          <td class="p-3 border-b border-gray-200">
            <img src="${o.image_url || placeholder}" class="w-12 h-12 object-cover rounded border" alt="" loading="lazy" decoding="async" />
          </td>
          <td class="p-3 border-b border-gray-200">${o.id ?? ''}</td>
          <td class="p-3 border-b border-gray-200">${o.companyname ?? 'N/A'}</td>
          <td class="p-3 border-b border-gray-200">${o.status ?? 'pending'}</td>
          <td class="p-3 border-b border-gray-200">${o.created_at ?? ''}</td>
          <td class="p-3 border-b border-gray-200">
            <a href="${indexUrl}/${o.id}" class="text-blue-600 hover:underline">View</a>
          </td>
        </tr>`;
    });
    tbody.innerHTML = html;
  }

  // Smart pagination function - shows for any number of pages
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
      // Show all pages if 10 or fewer
      for (let i = 1; i <= lastPage; i++) {
        if (i === currentPage) {
          html += `<button class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md">${i}</button>`;
        } else {
          html += `<button data-page="${i}" class="px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">${i}</button>`;
        }
      }
    } else {
      // Smart truncation for many pages
      const showPages = [];
      
      // Always show first page
      showPages.push(1);
      
      // Add ellipsis if needed
      if (currentPage > 4) {
        showPages.push('...');
      }
      
      // Show pages around current page
      const start = Math.max(2, currentPage - 1);
      const end = Math.min(lastPage - 1, currentPage + 1);
      
      for (let i = start; i <= end; i++) {
        if (!showPages.includes(i)) {
          showPages.push(i);
        }
      }
      
      // Add ellipsis if needed
      if (currentPage < lastPage - 3) {
        if (!showPages.includes('...')) showPages.push('...');
      }
      
      // Always show last page
      if (!showPages.includes(lastPage)) {
        showPages.push(lastPage);
      }
      
      // Render the pages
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

      // loading state on pagination area
      pagination?.classList.add('opacity-50', 'pointer-events-none');

      xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4) return;
        pagination?.classList.remove('opacity-50', 'pointer-events-none');

        if (xhr.status >= 200 && xhr.status < 300) {
          const res = xhr.response || {};
          // support two shapes:
          // 1) { data: [...], meta: {...}, links: '<nav>...</nav>' }
          // 2) Laravel paginator toArray shape: { current_page, data: [...], last_page, per_page, total ... }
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

          // Update cache only when query matches lastQuery to avoid race updates
          if (q === lastQuery) {
            localCache = items;
            // If this is a search result, don't update allOrders (keep original full dataset)
            // If this is clearing search (empty q), update allOrders with fresh full dataset
            if (!q || q.length === 0) {
              allOrders = [...items];
            }
          }

          renderRows(items, meta);
          updateTableInfo(meta);
          renderPagination(meta);
        } else {
          // network or server error — optionally show SSR pagination fallback
          // keep existing SSR markup if any
          console.error("Failed fetching orders:", xhr.status, xhr.statusText);
        }
      };

      xhr.send();
    } catch (e) {
      console.error(e);
    }
  }

  // Real-time client-side filtering for instant results
  function filterOrdersInstantly(query) {
    if (!query || query.length === 0) {
      return allOrders;
    }
    
    const searchTerms = query.toLowerCase().split(' ').filter(term => term.length > 0);
    
    return allOrders.filter(order => {
      const searchableText = [
        order.id?.toString() || '',
        order.companyname || '',
        order.status || ''
      ].join(' ').toLowerCase();
      
      return searchTerms.every(term => searchableText.includes(term));
    });
  }
  
  // Handle input typing with real-time filtering
  function handleInput() {
    const q = input.value.trim();
    lastQuery = q;
    
    // Clear previous timeout
    if (searchTimeout) {
      clearTimeout(searchTimeout);
    }
    
    // Instant client-side filtering
    const filteredOrders = filterOrdersInstantly(q);
    
    // Calculate pagination for filtered results
    const perPage = Number(perPageSel.value);
    const totalPages = Math.ceil(filteredOrders.length / perPage);
    const currentPageData = filteredOrders.slice(0, perPage); // Show first page of results
    
    const meta = {
      current_page: 1,
      last_page: totalPages,
      per_page: perPage,
      total: filteredOrders.length,
      from: filteredOrders.length > 0 ? 1 : 0,
      to: Math.min(perPage, filteredOrders.length)
    };
    
    // Update UI instantly
    renderRows(currentPageData, meta);
    updateTableInfo(meta);
    renderPagination(meta);
    
    // Debounced server call for authoritative results (300ms delay)
    searchTimeout = setTimeout(() => {
      if (q === input.value.trim()) { // Only if search hasn't changed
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
  
  // Show initial pagination and table info
  updateTableInfo(initialMeta);
  renderPagination(initialMeta);

  // Event listeners
  input.addEventListener('input', handleInput);
  
  perPageSel.addEventListener('change', () => {
    const currentQuery = input.value.trim();
    if (currentQuery) {
      // If searching, re-apply the current search with new per-page setting
      handleInput();
    } else {
      // If not searching, fetch fresh data with new per-page setting
      fetchOrders('', 1);
    }
  });
});
</script>
@endpush

@endsection
