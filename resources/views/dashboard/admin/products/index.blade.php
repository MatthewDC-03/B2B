@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-4">Products</h1>

  <div class="flex items-center gap-3 mb-4">
    <input id="productSearch" type="text" value="{{ $search ?? '' }}" placeholder="Search by name or SKU" class="px-4 py-2.5 border border-gray-300 rounded-md w-full max-w-md text-[15px] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
  </div>

  <div id="productsTableWrap" class="overflow-x-auto bg-white rounded-lg shadow-md">
    <table class="min-w-full text-sm md:text-base">
      <thead class="bg-indigo-500 text-white">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">SKU</th>
          <th class="px-4 py-3 text-left">Name</th>
          <th class="px-4 py-3 text-left">Company</th>
          <th class="px-4 py-3 text-left">Category</th>
          <th class="px-4 py-3 text-left">Price</th>
          <th class="px-4 py-3 text-left">Stock</th>
          <th class="px-4 py-3 text-left">Attributes</th>
          <th class="px-4 py-3 text-left">Created</th>
        </tr>
      </thead>
      <tbody>
        @php $row = ($products->currentPage() - 1) * $products->perPage(); @endphp
        @forelse($products as $product)
          @php $row++; @endphp
          <tr class="border-t even:bg-gray-50 odd:bg-white">
            <td class="px-4 py-3">{{ $row }}</td>
            <td class="px-4 py-3">{{ $product->sku }}</td>
            <td class="px-4 py-3">{{ $product->name }}</td>
            <td class="px-4 py-3">{{ $product->seller->companyname ?? '—' }}</td>
            <td class="px-4 py-3">{{ $product->category->name ?? '—' }}</td>
            <td class="px-4 py-3">{{ number_format((float)$product->price, 2) }}</td>
            <td class="px-4 py-3">{{ $product->stock }}</td>
            <td class="px-4 py-3">
              @php
                $attrs = [];
                foreach ($product->variants as $variant) {
                  foreach ($variant->attributes as $va) {
                    $attrs[] = ($va->attribute->name ?? '') . ':' . ($va->value->value ?? '');
                  }
                }
                $attrs = array_unique($attrs);
              @endphp
              <span class="text-gray-700">{{ implode(', ', $attrs) ?: '—' }}</span>
            </td>
            <td class="px-4 py-3">{{ $product->created_at?->format('Y-m-d') }}</td>
          </tr>
        @empty
          <tr>
            <td class="px-4 py-6 text-center text-gray-500" colspan="9">No products found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4 flex items-center justify-between gap-4 flex-wrap">
    <div>
      {{ $products->links() }}
    </div>
    <div class="flex items-center gap-2">
      <label for="perPageSelect" class="text-sm text-gray-700">Rows per page:</label>
      <select id="perPageSelect" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @foreach([10,25,50,100] as $n)
          <option value="{{ $n }}" {{ (int)request('per_page', $perPage) === $n ? 'selected' : '' }}>{{ $n }}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>

@push('scripts')
<script>
  (function(){
    const wrapId = 'productsTableWrap';
    const searchInput = document.getElementById('productSearch');
    const perPageSelect = document.getElementById('perPageSelect');
    const wrap = document.getElementById(wrapId);
    const baseUrl = "{{ route('dashboard.admin.products.index') }}";

    function buildUrl(params){
      const url = new URL(baseUrl, window.location.origin);
      Object.keys(params).forEach(k => {
        if (params[k] !== undefined && params[k] !== null && params[k] !== ''){
          url.searchParams.set(k, params[k]);
        }
      });
      return url.toString();
    }

    let debounceTimer;
    function debounce(fn, delay=350){
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(fn, delay);
    }

    async function fetchAndReplace(url){
      try{
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
        if (!res.ok) return;
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const newWrap = doc.getElementById(wrapId);
        const newPer = doc.getElementById('perPageSelect');
        if (newWrap && wrap){ wrap.innerHTML = newWrap.innerHTML; }
        if (newPer && perPageSelect){ perPageSelect.innerHTML = newPer.innerHTML; perPageSelect.value = newPer.value; }
        // Re-bind pagination link handler since DOM replaced
        bindPagination();
      }catch(e){ console.error(e); }
    }

    function currentParams(){
      return {
        search: searchInput.value.trim(),
        per_page: perPageSelect.value
      };
    }

    function onSearch(){
      debounce(() => {
        const url = buildUrl({ ...currentParams(), page: 1 });
        fetchAndReplace(url);
      });
    }

    function onPerPage(){
      const url = buildUrl({ ...currentParams(), page: 1 });
      fetchAndReplace(url);
    }

    function bindPagination(){
      const container = document;
      container.querySelectorAll('.pagination a, nav[role="navigation"] a').forEach(a => {
        a.addEventListener('click', function(ev){
          // Laravel's Tailwind pagination typically uses these selectors
          const href = this.getAttribute('href');
          if (!href) return;
          ev.preventDefault();
          const url = new URL(href, window.location.origin);
          // preserve current filters
          url.searchParams.set('search', searchInput.value.trim());
          url.searchParams.set('per_page', perPageSelect.value);
          fetchAndReplace(url.toString());
        });
      });
    }

    // Initial bindings
    if (searchInput) searchInput.addEventListener('input', onSearch);
    if (perPageSelect) perPageSelect.addEventListener('change', onPerPage);
    bindPagination();
  })();
</script>
@endpush
@endsection
