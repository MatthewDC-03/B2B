@extends('layouts.main')

@section('main-content')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 space-y-3 md:space-y-0">
            <h1 class="text-2xl font-bold">Manage Products</h1>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <input id="product-search" type="text" placeholder="Search by SKU, name, or description..." class="w-full md:w-80 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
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
        </div>

        <div id="products-pagination" class="mt-4">
            {{ $products->links() }}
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
  const indexUrl = `{{ route('seller.products.index') }}`;

  let xhr = null; // active AJAX request
  let lastQuery = '';
  // Seed a local cache from SSR page (limited page) for instant filtering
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

  function renderRows(items){
    if (!Array.isArray(items) || items.length === 0){
      tbody.innerHTML = `<tr><td colspan="7" class="p-3 text-center text-gray-500">No products found.</td></tr>`;
      return;
    }
    let html = '';
    items.forEach((p, idx) => {
      const zebra = idx % 2 === 0 ? 'bg-white' : 'bg-gray-50';
      const number = idx + 1;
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
            </div>
          </td>
        </tr>`;
    });
    tbody.innerHTML = html;
  }

  function search(q){
    try{
      // Abort any in-flight request
      if (xhr && xhr.readyState !== 4) {
        xhr.abort();
      }
      const url = new URL(indexUrl, window.location.origin);
      url.searchParams.set('q', q);
      xhr = new XMLHttpRequest();
      xhr.open('GET', url.toString(), true);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.responseType = 'json';
      xhr.onreadystatechange = function(){
        if (xhr.readyState === 4) {
          if (xhr.status >= 200 && xhr.status < 300) {
            const data = xhr.response || [];
            // Update cache with authoritative results and re-render only if query hasn't changed
            if (q === lastQuery) {
              localCache = Array.isArray(data) ? data : [];
              renderRows(localCache);
            }
          }
        }
      };
      xhr.send();
    }catch(e){ /* ignore */ }
  }

  function handleInput(){
    const q = input.value.trim();
    lastQuery = q;
    if (q === ''){
      // show SSR table by reloading page section? Instead, we can fetch no query to get latest first page.
      pagination?.classList.remove('hidden');
      // Instant restore from cache (seeded from SSR)
      renderRows(localCache);
      // Refresh cache in background
      search('');
    }else{
      pagination?.classList.add('hidden');
      // 1) Instant client-side filter from local cache for immediate feedback
      const qlc = q.toLowerCase();
      const instant = localCache.filter(p =>
        String(p.sku || '').toLowerCase().includes(qlc) ||
        String(p.name || '').toLowerCase().includes(qlc)
      );
      renderRows(instant);
      // 2) Background AJAX to get authoritative, larger result set
      search(q);
    }
  }

  // Instant realtime: fire on every keystroke (AJAX is aborted if a newer one starts)
  input.addEventListener('input', handleInput);
});
</script>
@endpush
@endsection
