@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full p-6">
  <h1 class="text-2xl font-bold text-gray-800 mb-4">Orders</h1>

  <div class="flex items-center gap-3 mb-4">
    <input id="ordersSearch" type="text" value="{{ $search ?? '' }}" placeholder="Search by order no., status, buyer or seller company" class="px-4 py-2.5 border border-gray-300 rounded-md w-full max-w-md text-[15px] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
  </div>

  <div id="ordersTableWrap" class="overflow-x-auto bg-white rounded-lg shadow-md">
    <table class="min-w-full text-sm md:text-base">
      <thead class="bg-indigo-500 text-white">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">Order No.</th>
          <th class="px-4 py-3 text-left">Buyer</th>
          <th class="px-4 py-3 text-left">Seller</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-left">Total</th>
          <th class="px-4 py-3 text-left">Created</th>
        </tr>
      </thead>
      <tbody>
        @php $row = ($orders->currentPage() - 1) * $orders->perPage(); @endphp
        @forelse($orders as $order)
          @php $row++; @endphp
          <tr class="border-t even:bg-gray-50 odd:bg-white">
            <td class="px-4 py-3">{{ $row }}</td>
            <td class="px-4 py-3">{{ $order->order_number }}</td>
            <td class="px-4 py-3">{{ $order->buyer->companyname ?? '—' }}</td>
            <td class="px-4 py-3">{{ $order->seller->companyname ?? '—' }}</td>
            <td class="px-4 py-3">{{ ucfirst($order->status) }}</td>
            <td class="px-4 py-3">{{ number_format((float)$order->total_amount, 2) }}</td>
            <td class="px-4 py-3">{{ $order->created_at?->format('Y-m-d') }}</td>
          </tr>
        @empty
          <tr>
            <td class="px-4 py-6 text-center text-gray-500" colspan="7">No orders found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4 flex items-center justify-between gap-4 flex-wrap">
    <div>
      {{ $orders->links() }}
    </div>
    <div class="flex items-center gap-2">
      <label for="ordersPerPageSelect" class="text-sm text-gray-700">Rows per page:</label>
      <select id="ordersPerPageSelect" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
    const wrapId = 'ordersTableWrap';
    const searchInput = document.getElementById('ordersSearch');
    const perPageSelect = document.getElementById('ordersPerPageSelect');
    const wrap = document.getElementById(wrapId);
    const baseUrl = "{{ route('dashboard.admin.orders.index') }}";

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
        const newPer = doc.getElementById('ordersPerPageSelect');
        if (newWrap && wrap){ wrap.innerHTML = newWrap.innerHTML; }
        if (newPer && perPageSelect){ perPageSelect.innerHTML = newPer.innerHTML; perPageSelect.value = newPer.value; }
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
          const href = this.getAttribute('href');
          if (!href) return;
          ev.preventDefault();
          const url = new URL(href, window.location.origin);
          url.searchParams.set('search', searchInput.value.trim());
          url.searchParams.set('per_page', perPageSelect.value);
          fetchAndReplace(url.toString());
        });
      });
    }

    if (searchInput) searchInput.addEventListener('input', onSearch);
    if (perPageSelect) perPageSelect.addEventListener('change', onPerPage);
    bindPagination();
  })();
</script>
@endpush
@endsection
