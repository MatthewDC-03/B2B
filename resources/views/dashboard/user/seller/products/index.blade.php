@extends('layouts.main')

@section('main-content')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="flex flex-col md:flex-row p-10 justify-between items-start md:items-center mb-4 space-y-3 md:space-y-0">
            <h1 class="text-2xl font-bold">Manage Products</h1>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <input id="product-search" type="text" placeholder="Search by SKU, name" class="w-full md:w-80 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                <a href="{{ route('seller.products.create') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded transition whitespace-nowrap">
                    + Add Product
                </a>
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
                                <th class="p-3 border-b border-indigo-400 font-medium">SKU</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Name</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Price</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Stock</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Units Sold</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="products-tbody">
                            @forelse($products as $product)
                                <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
                                    <td class="p-3 border-b border-gray-200">{{ ($products->firstItem() ?? 0) + $loop->index }}</td>
                                    <td class="p-3 border-b border-gray-200">{{ $product->sku }}</td>
                                    <td class="p-3 border-b border-gray-200">{{ $product->name }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        @if($product->prices && $product->prices->count() > 0)
                                            <ul class="list-disc pl-5">
                                                @foreach($product->prices as $price)
                                                    <li>
                                                        {{ $price->min_qty }} - {{ $price->max_qty ?? '∞' }}: ${{ number_format($price->price, 2) }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p>${{ number_format($product->price, 2) }} <span class="text-gray-500">(Base Price)</span></p>
                                        @endif
                                    </td>
                                    <td class="p-3 border-b border-gray-200">{{ $product->stock }}</td>
                                    <td class="p-3 border-b border-gray-200">{{ $product->units_sold }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        <div class="flex flex-wrap gap-3">
                                            <a href="{{ route('seller.products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                                            <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline" onclick="return confirm('Delete this product?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-3 text-center text-gray-500">No products yet.</td>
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
                        @foreach(($allowedPerPage ?? [1,10,20,30,40,50,100]) as $n)
                            <option value="{{ $n }}" {{ (isset($perPage) && (int)$perPage === (int)$n) ? 'selected' : '' }}>{{ $n }} per page</option>
                        @endforeach
                    </select>
                </div>
                <div id="table-info" class="text-sm text-gray-700">
                    @if($products->total() > 0)
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                    @else
                        No products found
                    @endif
                </div>
            </div>
        </div>

        <div id="products-pagination" class="mt-4">
            <!-- Pagination will be dynamically generated by JavaScript -->
        </div>

    </div>
 </div>
@php
    $ssrSeed = ($products ?? collect())->map(function($p) {
        return [
            'id' => $p->id,
            'sku' => $p->sku,
            'name' => $p->name,
            'price' => $p->price,
            'stock' => $p->stock,
            'units_sold' => $p->units_sold,
            'prices' => ($p->prices ?? collect())->map(function($r) {
                return [
                    'min_qty' => $r->min_qty,
                    'max_qty' => $r->max_qty,
                    'price'   => $r->price,
                ];
            })->values()->all(),
        ];
    })->values()->all();
@endphp
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('product-search');
  const tbody = document.getElementById('products-tbody');
  const pagination = document.getElementById('products-pagination');
  const perPageSel = document.getElementById('per-page');
  const tableInfo = document.getElementById('table-info');
  const indexUrl = `{{ route('seller.products.index') }}`;

  let xhr = null;
  let searchTimeout = null;
  let lastQuery = '';
  const ssrSeed = @json($ssrSeed);
  let localCache = Array.isArray(ssrSeed) ? ssrSeed : [];
  let allProducts = [...localCache]; // Keep full dataset for client-side filtering

  function tierList(prices){
    if (!Array.isArray(prices) || prices.length === 0) return '';
    return '<ul class="list-disc pl-5">' + prices.map(p => {
      const max = (p.max_qty === null || typeof p.max_qty === 'undefined') ? '∞' : p.max_qty;
      const price = Number(p.price || 0).toFixed(2);
      return `<li>${p.min_qty} - ${max}: $${price}</li>`;
    }).join('') + '</ul>';
  }

  function renderRows(items, meta = null){
    if (!Array.isArray(items) || items.length === 0){
      tbody.innerHTML = `<tr><td colspan="7" class="p-3 text-center text-gray-500">No products found.</td></tr>`;
      return;
    }
    const currentPage = meta?.current_page ? Number(meta.current_page) : 1;
    const perPage = meta?.per_page ? Number(meta.per_page) : Number(perPageSel.value) || items.length;
    let html = '';
    items.forEach((p, idx) => {
      const zebra = idx % 2 === 0 ? 'bg-white' : 'bg-gray-50';
      const number = ((currentPage - 1) * perPage) + idx + 1;
      const priceHtml = (p.prices && p.prices.length > 0)
        ? tierList(p.prices)
        : `<p>$${Number(p.price || 0).toFixed(2)} <span class="text-gray-500">(Base Price)</span></p>`;
      html += `
        <tr class="${zebra} hover:bg-gray-100">
          <td class="p-3 border-b border-gray-200">${number}</td>
          <td class="p-3 border-b border-gray-200">${p.sku ?? ''}</td>
          <td class="p-3 border-b border-gray-200">${p.name ?? ''}</td>
          <td class="p-3 border-b border-gray-200">${priceHtml}</td>
          <td class="p-3 border-b border-gray-200">${p.stock ?? 0}</td>
          <td class="p-3 border-b border-gray-200">${p.units_sold ?? 0}</td>
          <td class="p-3 border-b border-gray-200">
  <div class="flex flex-wrap gap-3">
    <a href="${indexUrl}/${p.id}/edit" class="text-blue-600 hover:underline">Edit</a>
    <form action="${indexUrl}/${p.id}" method="POST" onsubmit="return confirm('Delete this product?')" class="inline">
      <input type="hidden" name="_token" value="{{ csrf_token() }}">
      <input type="hidden" name="_method" value="DELETE">
      <button type="submit" class="text-red-600 hover:underline">Delete</button>
    </form>
  </div>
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
        fetchProducts(input.value.trim(), parseInt(btn.dataset.page));
      });
    });
  }

  // Update table info
  function updateTableInfo(meta) {
    if (!tableInfo || !meta) return;
    
    const fromItem = meta.from || ((meta.current_page - 1) * meta.per_page + 1);
    const toItem = meta.to || Math.min(meta.current_page * meta.per_page, meta.total);
    
    if (meta.total > 0) {
      tableInfo.textContent = `Showing ${fromItem} to ${toItem} of ${meta.total} products`;
    } else {
      tableInfo.textContent = 'No products found';
    }
  }


  function fetchProducts(q = '', page = 1) {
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
            // If this is a search result, don't update allProducts (keep original full dataset)
            // If this is clearing search (empty q), update allProducts with fresh full dataset
            if (!q || q.length === 0) {
              allProducts = [...items];
            }
          }

          renderRows(items, meta);
          updateTableInfo(meta);
          renderPagination(meta);
        } else {
          // network or server error — optionally show SSR pagination fallback
          // keep existing SSR markup if any
          console.error("Failed fetching products:", xhr.status, xhr.statusText);
        }
      };

      xhr.send();
    } catch (e) {
      console.error(e);
    }
  }

  // Real-time client-side filtering for instant results
  function filterProductsInstantly(query) {
    if (!query || query.length === 0) {
      return allProducts;
    }
    
    const searchTerms = query.toLowerCase().split(' ').filter(term => term.length > 0);
    
    return allProducts.filter(product => {
      const searchableText = [
        product.sku || '',
        product.name || '',
        product.id?.toString() || ''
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
    const filteredProducts = filterProductsInstantly(q);
    
    // Calculate pagination for filtered results
    const perPage = Number(perPageSel.value);
    const totalPages = Math.ceil(filteredProducts.length / perPage);
    const currentPageData = filteredProducts.slice(0, perPage); // Show first page of results
    
    const meta = {
      current_page: 1,
      last_page: totalPages,
      per_page: perPage,
      total: filteredProducts.length,
      from: filteredProducts.length > 0 ? 1 : 0,
      to: Math.min(perPage, filteredProducts.length)
    };
    
    // Update UI instantly
    renderRows(currentPageData, meta);
    updateTableInfo(meta);
    renderPagination(meta);
    
    // Debounced server call for authoritative results (300ms delay)
    searchTimeout = setTimeout(() => {
      if (q === input.value.trim()) { // Only if search hasn't changed
        fetchProducts(q, 1);
      }
    }, 300);
  }

  // Initialize with current page data
  const initialMeta = {
    current_page: {{ $products->currentPage() ?? 1 }},
    last_page: {{ $products->lastPage() ?? 1 }},
    per_page: {{ $perPage ?? 10 }},
    total: {{ $products->total() ?? 0 }},
    from: {{ $products->firstItem() ?? 0 }},
    to: {{ $products->lastItem() ?? 0 }}
  };
  
  // Show initial pagination and table info
  updateTableInfo(initialMeta);
  renderPagination(initialMeta);

  // Event listeners
  input.addEventListener('input', handleInput);
  perPageSel.addEventListener('change', () => {
    fetchProducts(input.value.trim(), 1);
  });
});
</script>
@endpush

@endsection
