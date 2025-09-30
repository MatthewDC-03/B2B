@extends('layouts.main')

@section('main-content')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="flex flex-col md:flex-row p-10 justify-between items-start md:items-center mb-4 space-y-3 md:space-y-0">
            <h1 class="text-2xl text-indigo-500 font-bold">Manage Products</h1>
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
                                <th class="p-3 border-b border-indigo-400 font-medium w-20">Image</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">SKU</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Name</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Price</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Stock</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Variants</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Units Sold</th>
                                <th class="p-3 border-b border-indigo-400 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="products-tbody">
                            @forelse($products as $product)
                                <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
                                    <td class="p-3 border-b border-gray-200">{{ ($products->firstItem() ?? 0) + $loop->index }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        @php $thumb = $product->image_signed_url ?? null; @endphp
                                        <img src="{{ $thumb ?: 'https://flowbite.com/docs/images/carousel/carousel-1.svg' }}" class="w-12 h-12 object-cover rounded border" alt="" loading="lazy" decoding="async"/>
                                    </td>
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
                                    <td class="p-3 border-b border-gray-200">
                                        <button type="button" class="inline-flex items-center gap-2 text-indigo-600 hover:underline toggle-variants" data-product-id="{{ $product->id }}">
                                            <span class="chev">▸</span>
                                            <span class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded">
                                                Variants
                                                <span class="font-semibold">{{ (int) ($product->variants_count ?? $product->variants?->count() ?? 0) }}</span>
                                            </span>
                                        </button>
                                    </td>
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
                                <tr id="variants-row-{{ $product->id }}" class="hidden">
                                    <td colspan="9" class="p-0">
                                        <div class="px-3 py-2 bg-gray-50 border-t">
                                            <div class="text-sm text-gray-600" id="variants-container-{{ $product->id }}">
                                                <div class="animate-pulse">
                                                    <div class="h-4 bg-gray-200 rounded w-1/3 mb-2"></div>
                                                    <div class="h-8 bg-gray-200 rounded mb-2"></div>
                                                    <div class="h-8 bg-gray-200 rounded mb-2"></div>
                                                </div>
                                            </div>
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
            'variants_count' => (int) ($p->variants_count ?? $p->variants?->count() ?? 0),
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
  const variantsUrlTemplate = `{{ route('seller.products.variants.index', ['product' => '__ID__']) }}`;
  const variantUpdateUrlTemplate = `{{ route('seller.products.variants.update', ['variant' => '__VID__']) }}`;
  const variantDeleteUrlTemplate = `{{ route('seller.products.variants.destroy', ['variant' => '__VID__']) }}`;
  const CSRF = `{{ csrf_token() }}`;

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

  // ------- Toast Utilities -------
  (function ensureToastRoot(){
    if (document.getElementById('toast-container')) return;
    const d = document.createElement('div');
    d.id = 'toast-container';
    d.className = 'fixed top-4 right-4 z-50 space-y-2';
    document.body.appendChild(d);
  })();

  window.showToast = function(message, type = 'info'){
    const colors = {
      info: 'bg-gray-900 text-white',
      success: 'bg-green-600 text-white',
      error: 'bg-red-600 text-white',
      warning: 'bg-yellow-500 text-white'
    };
    const el = document.createElement('div');
    el.className = `${colors[type] || colors.info} shadow-lg rounded-lg px-4 py-3 text-sm flex items-start gap-3`; 
    el.innerHTML = `<div class="flex-1">${message}</div><button class="opacity-80 hover:opacity-100" onclick="this.parentElement.remove()">&times;</button>`;
    const container = document.getElementById('toast-container');
    container.appendChild(el);
    setTimeout(()=>{
      el.classList.add('opacity-0','transition');
      setTimeout(()=> el.remove(), 300);
    }, 2500);
  }

  // Variants loading and toggle
  function toggleVariantsRow(productId, buttonEl) {
    const row = document.getElementById(`variants-row-${productId}`);
    if (!row) return;
    const chev = buttonEl?.querySelector?.('.chev');
    const isHidden = row.classList.contains('hidden');
    row.classList.toggle('hidden');
    if (chev) chev.textContent = isHidden ? '▾' : '▸';
    if (isHidden) {
      // Load variants on first expand
      const container = document.getElementById(`variants-container-${productId}`);
      const url = variantsUrlTemplate.replace('__ID__', productId);
      fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(r => r.json())
        .then(json => renderVariants(container, json.data || []))
        .catch(e => {
          container.innerHTML = `<p class="text-red-600 text-xs">Failed to load variants: ${e?.message || 'Error'}</p>`;
        });
    }
  }

  function renderVariants(container, items) {
    if (!Array.isArray(items) || items.length === 0) {
      container.innerHTML = '<p class="text-sm text-gray-500">No variants for this product.</p>';
      return;
    }
    let html = `
      <div class="overflow-x-auto max-h-64 overflow-y-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 text-left font-medium text-gray-700">SKU</th>
              <th class="px-3 py-2 text-left font-medium text-gray-700">Attributes</th>
              <th class="px-3 py-2 text-left font-medium text-gray-700">Stock</th>
              <th class="px-3 py-2 text-left font-medium text-gray-700">Adj. Price</th>
              <th class="px-3 py-2 text-left font-medium text-gray-700">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">`;
    for (const v of items) {
      html += `
        <tr>
          <td class="px-3 py-2">${v.sku}</td>
          <td class="px-3 py-2">${v.combination || '-'}</td>
          <td class="px-3 py-2">${v.stock ?? 0}</td>
          <td class="px-3 py-2">${Number(v.price_adjustment || 0).toFixed(2)}</td>
          <td class="px-3 py-2">
            <button type="button" class="text-indigo-600 hover:underline mr-3" onclick='openVariantModal(${JSON.stringify(v)})'>Edit</button>
            <button type="button" class="text-red-600 hover:underline" onclick='deleteVariant(${JSON.stringify(v)})'>Delete</button>
          </td>
        </tr>`;
    }
    html += `</tbody></table></div>`;
    container.innerHTML = html;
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
          <td class="p-3 border-b border-gray-200">
            <img src="${p.image_url || 'https://flowbite.com/docs/images/carousel/carousel-1.svg'}" class="w-12 h-12 object-cover rounded border" alt="" loading="lazy" decoding="async" />
          </td>
          <td class="p-3 border-b border-gray-200">${p.sku ?? ''}</td>
          <td class="p-3 border-b border-gray-200">${p.name ?? ''}</td>
          <td class="p-3 border-b border-gray-200">${priceHtml}</td>
          <td class="p-3 border-b border-gray-200">${p.stock ?? 0}</td>
          <td class="p-3 border-b border-gray-200">
            <button type="button" class="inline-flex items-center gap-2 text-indigo-600 hover:underline toggle-variants" data-product-id="${p.id}">
              <span class="chev">▸</span>
              <span class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded">
                Variants <span class="font-semibold">${Number(p.variants_count || 0)}</span>
              </span>
            </button>
          </td>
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
      // Variants hidden row
      html += `
        <tr id="variants-row-${p.id}" class="hidden">
          <td colspan="9" class="p-0">
            <div class="px-3 py-2 bg-gray-50 border-t">
              <div class="text-sm text-gray-600" id="variants-container-${p.id}">
                <div class="animate-pulse">
                  <div class="h-4 bg-gray-200 rounded w-1/3 mb-2"></div>
                  <div class="h-8 bg-gray-200 rounded mb-2"></div>
                  <div class="h-8 bg-gray-200 rounded mb-2"></div>
                </div>
              </div>
            </div>
          </td>
        </tr>`;
    });
    tbody.innerHTML = html;

    // Bind expand/collapse after rendering
    tbody.querySelectorAll('.toggle-variants').forEach(btn => {
      btn.addEventListener('click', () => toggleVariantsRow(btn.dataset.productId, btn));
    });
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

  // Bind SSR toggles
  document.querySelectorAll('.toggle-variants').forEach(btn => {
    btn.addEventListener('click', () => toggleVariantsRow(btn.dataset.productId, btn));
  });

  // ------- Variant Quick Edit Modal -------
  // Inject modal root once
  (function ensureModalRoot(){
    if (document.getElementById('variant-modal-overlay')) return;
    const wrap = document.createElement('div');
    wrap.innerHTML = `
    <div id="variant-modal-overlay" class="fixed inset-0 hidden items-center justify-center z-40">
      <div class="absolute inset-0 bg-black/40" onclick="closeVariantModal()"></div>
      <div class="relative bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-5 z-50">
        <div class="flex items-center justify-between mb-3">
          <h3 class="text-lg font-semibold">Edit Variant</h3>
          <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeVariantModal()">&times;</button>
        </div>
        <form id="variant-edit-form" class="space-y-3" onsubmit="return submitVariantUpdate(event)">
          <input type="hidden" name="_token" value="${CSRF}">
          <input type="hidden" id="variant-id" />
          <div>
            <label class="block text-sm font-medium text-gray-700">SKU</label>
            <input id="variant-sku" type="text" class="w-full border rounded px-3 py-2 bg-gray-50" readonly />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Attributes</label>
            <input id="variant-combination" type="text" class="w-full border rounded px-3 py-2 bg-gray-50" readonly />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-sm font-medium text-gray-700">Stock</label>
              <input id="variant-stock" type="number" min="0" class="w-full border rounded px-3 py-2" required />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Price Adjustment</label>
              <input id="variant-price" type="number" step="0.01" min="0" class="w-full border rounded px-3 py-2" required />
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Variant Image (JPG/PNG, max 2MB)</label>
            <input id="variant-image" type="file" accept="image/jpeg,image/png" class="w-full border rounded px-3 py-2" />
            <label class="inline-flex items-center gap-2 mt-2">
              <input id="variant-delete-image" type="checkbox" class="rounded" />
              <span class="text-sm text-gray-700">Remove existing image</span>
            </label>
          </div>
          <div id="variant-modal-error" class="text-sm text-red-600 hidden"></div>
          <div class="flex items-center justify-end gap-2">
            <button type="button" class="px-4 py-2 rounded border" onclick="closeVariantModal()">Cancel</button>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Save</button>
          </div>
        </form>
      </div>
    </div>`;
    document.body.appendChild(wrap);
  })();

  window.openVariantModal = function(v){
    document.getElementById('variant-id').value = v.id;
    document.getElementById('variant-sku').value = v.sku || '';
    document.getElementById('variant-combination').value = v.combination || '';
    document.getElementById('variant-stock').value = v.stock ?? 0;
    document.getElementById('variant-price').value = (Number(v.price_adjustment || 0)).toFixed(2);
    document.getElementById('variant-modal-error').classList.add('hidden');
    document.getElementById('variant-modal-overlay').classList.remove('hidden');
    document.getElementById('variant-modal-overlay').classList.add('flex');
  }

  window.closeVariantModal = function(){
    const overlay = document.getElementById('variant-modal-overlay');
    overlay.classList.add('hidden');
    overlay.classList.remove('flex');
  }

  window.submitVariantUpdate = async function(e){
    e.preventDefault();
    const id = document.getElementById('variant-id').value;
    const stock = document.getElementById('variant-stock').value;
    const price = document.getElementById('variant-price').value;
    const imageInput = document.getElementById('variant-image');
    const deleteImage = document.getElementById('variant-delete-image').checked;
    const url = variantUpdateUrlTemplate.replace('__VID__', id);
    const err = document.getElementById('variant-modal-error');
    err.classList.add('hidden');
    try {
      const form = new FormData();
      form.append('stock', Number(stock));
      form.append('price_adjustment', Number(price));
      if (deleteImage) { form.append('delete_image', '1'); }
      if (imageInput && imageInput.files && imageInput.files[0]) {
        form.append('image', imageInput.files[0]);
      }
      const res = await fetch(url, {
        method: 'POST', // method spoofing for PATCH
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF,
          'X-HTTP-Method-Override': 'PATCH'
        },
        credentials: 'same-origin',
        body: form
      });
      if (!res.ok) {
        const t = await res.text();
        throw new Error(t);
      }
      closeVariantModal();
      showToast('Variant updated successfully', 'success');
      // Refresh the variants list for the expanded product
      const expandedBtn = document.querySelector('.toggle-variants .chev')?.closest('.toggle-variants');
      // safer: find any visible variants-row and refresh that product
      const visibleRow = Array.from(document.querySelectorAll('[id^="variants-row-"]')).find(r => !r.classList.contains('hidden'));
      if (visibleRow) {
        const productId = visibleRow.id.replace('variants-row-','');
        const container = document.getElementById(`variants-container-${productId}`);
        const url2 = variantsUrlTemplate.replace('__ID__', productId);
        const json = await fetch(url2, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }).then(r=>r.json());
        renderVariants(container, json.data || []);
      }
    } catch (e) {
      err.textContent = (e?.message || 'Update failed').toString().substring(0, 5000);
      err.classList.remove('hidden');
    }
    return false;
  }

  window.deleteVariant = async function(v){
    if (!confirm('Delete this variant?')) return;
    const url = variantDeleteUrlTemplate.replace('__VID__', v.id);
    // Find current expanded product to refresh after delete
    const visibleRow = Array.from(document.querySelectorAll('[id^="variants-row-"]')).find(r => !r.classList.contains('hidden'));
    try {
      const res = await fetch(url, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        credentials: 'same-origin'
      });
      if (!res.ok) throw new Error(await res.text());
      showToast('Variant deleted', 'success');
      if (visibleRow) {
        const productId = visibleRow.id.replace('variants-row-','');
        const container = document.getElementById(`variants-container-${productId}`);
        const url2 = variantsUrlTemplate.replace('__ID__', productId);
        const json = await fetch(url2, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }).then(r=>r.json());
        renderVariants(container, json.data || []);
      }
    } catch (e) {
      alert((e?.message || 'Delete failed').toString().substring(0, 5000));
    }
  }
});
</script>
@endpush

@endsection
