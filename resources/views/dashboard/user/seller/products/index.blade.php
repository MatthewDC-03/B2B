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

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 text-left text-sm rounded-lg overflow-hidden">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="p-3 border font-medium w-16">#</th>
                        <th class="p-3 border font-medium">SKU</th>
                        <th class="p-3 border font-medium">Name</th>
                        <th class="p-3 border font-medium">Price</th>
                        <th class="p-3 border font-medium">Stock</th>
                        <th class="p-3 border font-medium">Units Sold</th>
                        <th class="p-3 border font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody id="products-tbody">
                    @forelse($products as $product)
                        <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
                            <td class="p-3 border">{{ ($products->firstItem() ?? 0) + $loop->index }}</td>
                            <td class="p-3 border">{{ $product->sku }}</td>
                            <td class="p-3 border">{{ $product->name }}</td>
                            <td class="p-3 border">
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
                            <td class="p-3 border">{{ $product->stock }}</td>
                            <td class="p-3 border">{{ $product->units_sold }}</td>
                            <td class="p-3 border">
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
            <select id="per-page" class="px-2 mt-3 py-2 border-2 border-[#1E1E1E] px-2 rounded outline-none">
                    @foreach(($allowedPerPage ?? [1,10,20,30,40,50,100]) as $n)
                        <option value="{{ $n }}" {{ (isset($perPage) && (int)$perPage === (int)$n) ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
        </div>

        <div id="products-pagination" class="mt-4 {{ (int)$perPage !== 1 ? 'hidden' : '' }}">
    @if ($products->hasPages() && (int)$perPage === 1)
        {!! $products->appends(['per_page' => $perPage])->links() !!}
    @endif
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
  const indexUrl = `{{ route('seller.products.index') }}`;

  let xhr = null;
  let lastQuery = '';
  const ssrSeed = @json($ssrSeed);
  let localCache = Array.isArray(ssrSeed) ? ssrSeed : [];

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
          <td class="p-3 border">${number}</td>
          <td class="p-3 border">${p.sku ?? ''}</td>
          <td class="p-3 border">${p.name ?? ''}</td>
          <td class="p-3 border">${priceHtml}</td>
          <td class="p-3 border">${p.stock ?? 0}</td>
          <td class="p-3 border">${p.units_sold ?? 0}</td>
          <td class="p-3 border">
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

  // bind anchors inside pagination so clicks are AJAX-handled
  function bindPaginationLinks() {
    if (!pagination) return;
    pagination.querySelectorAll('a').forEach(a => {
      // ignore if anchor has a hash-only or javascript:
      const href = a.getAttribute('href') || '';
      if (!href || href.startsWith('javascript:') || href === '#') return;
      a.addEventListener('click', function (e) {
        e.preventDefault();
        // extract page param safely
        const u = new URL(href, window.location.origin);
        const page = u.searchParams.get('page') || u.searchParams.get('p') || 1;
        fetchProducts(input.value.trim(), page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });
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

          // update cache only when query matches lastQuery to avoid race updates
          if (q === lastQuery) {
            localCache = items;
          }

          renderRows(items, meta);

          // Decide whether to show pagination:
          const showPagination = (Number(perPageSel.value) === 1) && meta && Number(meta.last_page) > 1;

          if (showPagination) {
            // use server-provided HTML links if available, otherwise build minimal nav from meta
            if (res.links && typeof res.links === 'string' && res.links.trim() !== '') {
              pagination.innerHTML = res.links;
            } else {
              // build a small nav from meta
              let paginationHtml = '<nav class="flex items-center space-x-2">';
              // prev
              if (meta.current_page > 1) {
                paginationHtml += `<a href="?page=${meta.current_page - 1}&per_page=${meta.per_page}" data-page="${meta.current_page - 1}" class="px-3 py-1 rounded border hover:bg-gray-100">Previous</a>`;
              } else {
                paginationHtml += '<span class="px-3 py-1 text-gray-400">Previous</span>';
              }
              // pages (limit the number of page buttons to avoid very long lists)
              const maxButtons = 7;
              let start = Math.max(1, meta.current_page - Math.floor(maxButtons / 2));
              let end = Math.min(meta.last_page, start + maxButtons - 1);
              if (end - start + 1 < maxButtons) start = Math.max(1, end - maxButtons + 1);

              for (let i = start; i <= end; i++) {
                if (i === data.meta.current_page) {
  paginationHtml += `<span class="px-3 py-1 rounded bg-indigo-600 text-white font-semibold shadow-sm">${i}</span>`;
} else {
  paginationHtml += `<a href="#" data-page="${i}" class="px-3 py-1 rounded border text-gray-700 hover:bg-gray-100">${i}</a>`;
}
              }

              // next
              if (meta.current_page < meta.last_page) {
                paginationHtml += `<a href="?page=${meta.current_page + 1}&per_page=${meta.per_page}" data-page="${meta.current_page + 1}" class="px-3 py-1 rounded border hover:bg-gray-100">Next</a>`;
              } else {
                paginationHtml += '<span class="px-3 py-1 text-gray-400">Next</span>';
              }
              paginationHtml += '</nav>';
              pagination.innerHTML = paginationHtml;
            }

            // bind anchors produced by server or by our builder
            bindPaginationLinks();
            pagination.classList.remove('hidden');
          } else {
            pagination.classList.add('hidden');
          }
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

  // handle input typing
  function handleInput() {
    const q = input.value.trim();
    lastQuery = q;

    if (q === '') {
      // show SSR rows first quickly
      renderRows(localCache, { current_page: 1, per_page: Number(perPageSel.value), last_page: 1 });
      // refresh authoritative first page
      fetchProducts('', 1);
    } else {
      // quick client-side filter for instant results
      const qlc = q.toLowerCase();
      const instant = localCache.filter(p =>
        String(p.sku || '').toLowerCase().includes(qlc) ||
        String(p.name || '').toLowerCase().includes(qlc)
      );
      renderRows(instant, { current_page: 1, per_page: instant.length, last_page: 1 });
      // authoritative results (this may include pagination meta)
      fetchProducts(q, 1);
    }
  }

  // bind initial SSR pagination anchors so SSR links work without JS reload
  bindPaginationLinks();

  // events
  input.addEventListener('input', handleInput);
  perPageSel.addEventListener('change', () => {
    // reset to first page and re-fetch
    fetchProducts(input.value.trim(), 1);
  });
});
</script>
@endpush

@endsection
