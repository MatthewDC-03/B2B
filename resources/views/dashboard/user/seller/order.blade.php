@extends('layouts.main')

@section('main-content')

<div class="w-full flex">
    <x-supplier-vertical-navbar />

    <div class="flex-1 px-4 md:px-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 space-y-3 md:space-y-0">
            <h1 class="text-2xl font-bold">Manage Orders</h1>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <input id="order-search" type="text" placeholder="Search by Order ID or Buyer..."
                    class="w-full md:w-80 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                <select id="order-per-page"
                    class="px-2 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @foreach($allowedPerPage as $n)
                        <option value="{{ $n }}" {{ $perPage==$n ? 'selected' : '' }}>{{ $n }} / page</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Scrollable Table -->
        <div class="overflow-y-auto max-h-[500px] border rounded-lg">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-indigo-500 text-white sticky top-0">
                    <tr>
                        <th class="p-3 border w-16">#</th>
                        <th class="p-3 border">Order ID</th>
                        <th class="p-3 border">Buyer</th>
                        <th class="p-3 border">Status</th>
                        <th class="p-3 border">Created</th>
                        <th class="p-3 border">Actions</th>
                    </tr>
                </thead>
                <tbody id="orders-tbody">
    @foreach($orders as $order)
        <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
            <td class="p-3 border">{{ $orders->firstItem() + $loop->index }}</td>
            <td class="p-3 border">{{ $order->id }}</td>
            <td class="p-3 border">{{ $order->buyer->companyname ?? 'N/A' }}</td> <!-- 👈 updated -->
            <td class="p-3 border">{{ ucfirst($order->status ?? 'pending') }}</td>
            <td class="p-3 border">{{ $order->created_at->format('Y-m-d H:i') }}</td>
            <td class="p-3 border">
                <a href="{{ route('seller.orders.show',$order) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
    @endforeach
</tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div id="orders-pagination" class="mt-4">
            {{ $orders->appends(['per_page'=>$perPage])->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("order-search");
    const perPageSelect = document.getElementById("order-per-page");
    const tbody = document.getElementById("orders-tbody");
    const pagination = document.getElementById("orders-pagination");
    const baseUrl = `{{ route('seller.orders.index') }}`;

    async function fetchOrders(page = 1) {
        const q = searchInput.value.trim();
        const perPage = perPageSelect.value;
        const url = new URL(baseUrl, window.location.origin);
        url.searchParams.set("page", page);
        url.searchParams.set("per_page", perPage);
        if (q) url.searchParams.set("q", q);

        const res = await fetch(url, { headers: { "Accept": "application/json" } });
        const data = await res.json();

        renderRows(data);
        renderPagination(data);
    }

    function renderRows(data) {
    if (!data.data.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="p-3 text-center text-gray-500">No orders found.</td></tr>`;
        return;
    }
    tbody.innerHTML = data.data.map((o, idx) => {
        const rowNum = data.meta.from + idx;
        const zebra = idx % 2 === 0 ? "bg-white" : "bg-gray-50";
        return `
            <tr class="${zebra} hover:bg-gray-100">
                <td class="p-3 border">${rowNum}</td>
                <td class="p-3 border">${o.id}</td>
                <td class="p-3 border">${o.companyname ?? "N/A"}</td> <!-- 👈 updated -->
                <td class="p-3 border">${o.status ?? "pending"}</td>
                <td class="p-3 border">${o.created_at}</td>
                <td class="p-3 border">
                    <a href="/seller/orders/${o.id}" class="text-blue-600 hover:underline">View</a>
                </td>
            </tr>
        `;
    }).join("");
}


    function renderPagination(data) {
        let html = `<div class="flex flex-wrap gap-2">`;

        // Previous
        if (data.links.prev) {
            html += `<button data-page="${data.meta.current_page - 1}" class="px-3 py-1 rounded border text-gray-700 hover:bg-gray-100">&laquo; Prev</button>`;
        } else {
            html += `<span class="px-3 py-1 rounded border text-gray-400">&laquo; Prev</span>`;
        }

        // Pages
        for (let i = 1; i <= data.meta.last_page; i++) {
            if (i === data.meta.current_page) {
                html += `<span class="px-3 py-1 rounded bg-indigo-600 text-white font-semibold shadow-sm">${i}</span>`;
            } else {
                html += `<button data-page="${i}" class="px-3 py-1 rounded border text-gray-700 hover:bg-gray-100">${i}</button>`;
            }
        }

        // Next
        if (data.links.next) {
            html += `<button data-page="${data.meta.current_page + 1}" class="px-3 py-1 rounded border text-gray-700 hover:bg-gray-100">Next &raquo;</button>`;
        } else {
            html += `<span class="px-3 py-1 rounded border text-gray-400">Next &raquo;</span>`;
        }

        html += `</div>`;
        pagination.innerHTML = html;

        pagination.querySelectorAll("button[data-page]").forEach(btn => {
            btn.addEventListener("click", () => fetchOrders(parseInt(btn.dataset.page)));
        });
    }

    searchInput.addEventListener("input", () => fetchOrders(1));
    perPageSelect.addEventListener("change", () => fetchOrders(1));
});
</script>
@endpush
