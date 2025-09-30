@props(['orders' => collect()])

<div class="w-full">
    <h2 class="text-lg lg:text-2xl font-semibold mb-3">Your Recent Orders</h2>
    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="border rounded-md p-3">
                <div class="flex items-center justify-between mb-2">
                    <div class="font-semibold">PO {{ $order->order_number }}</div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">{{ ucfirst($order->status) }}</span>
                    </div>
                </div>
                <div class="text-sm text-gray-600 mb-2">Date: {{ $order->created_at?->format('Y-m-d H:i') }}</div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="py-1 w-14">Image</th>
                            <th class="py-1">Product</th>
                            <th class="py-1">Qty</th>
                            <th class="py-1">Unit Price</th>
                            <th class="py-1">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $it)
                            <tr class="border-t">
                                <td class="py-1">
                                    @php
                                        $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                                        $src = $placeholder;
                                        // Prefer variant image if relation loaded
                                        if (!empty($it->productVariant) && !empty($it->productVariant->image_signed_url)) {
                                            $src = $it->productVariant->image_signed_url;
                                        } elseif (!empty($it->product) && !empty($it->product->image_signed_url)) {
                                            $src = $it->product->image_signed_url;
                                        }
                                    @endphp
                                    <img src="{{ $src }}" class="w-10 h-10 object-cover rounded border" alt="" loading="lazy" decoding="async">
                                </td>
                                <td class="py-1">{{ $it->product_name ?? ($it->product->name ?? 'N/A') }}</td>
                                <td class="py-1">{{ $it->quantity }}</td>
                                <td class="py-1">₱{{ number_format($it->unit_price, 2) }}</td>
                                <td class="py-1">₱{{ number_format($it->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-2 text-right font-semibold">Total: ₱{{ number_format($order->total_amount, 2) }}</div>
            </div>
        @empty
            <div class="text-gray-500">No orders yet.</div>
        @endforelse
    </div>
</div>



