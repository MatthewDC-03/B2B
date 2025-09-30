<!-- filepath: /c:/Program Files/Herd/B2B/resources/views/dashboard/user/buyer/cart.blade.php -->
@extends('layouts.main')
<x-user-navbar :products="$products" />

<div class="container pt-24 w-full">
    <x-text.header placeholder="Your Cart" />

    @if ($groupedItems->isEmpty())
        <p class="text-gray-500 text-center">Your cart is empty.</p>
    @else
        <div class="flex gap-4">
            {{-- YOUR CART --}}
            <div class="w-full lg:w-4/6 h-fit max-lg:p-2">
                @foreach ($groupedItems as $sellerId => $items)
                    @php
                        $seller = $items->first()->product->seller ?? null;
                        $companyName = $seller->companyname ?? 'Unknown Seller';
                        $sellerLogo = $seller?->logo_url;
                    @endphp

                    {{-- Company Cart Card --}}
                    <x-card.company-cart-card :companyName="$companyName" :sellerId="$sellerId" :sellerLogo="$sellerLogo">
                        @foreach ($items as $item)
                            @php
                                $variant = $item->productVariant ?? null;
                                // Compute unit price as base product price plus variant adjustment when provided.
                                if ($variant && !is_null($variant->price_adjustment)) {
                                    $unitPrice = ($item->product->price ?? 0) + ($variant->price_adjustment ?? 0);
                                } elseif ($variant && !is_null($variant->price)) {
                                    // Fallback: if variant has absolute price and no adjustment
                                    $unitPrice = $variant->price;
                                } else {
                                    // Default to base product price
                                    $unitPrice = $item->product->price;
                                }
                                $subTotal = $unitPrice * $item->quantity;
                                $sku = $variant->sku ?? null;
                            @endphp
                            <x-card.cart-card
                                :productName="$item->product->name"
                                :quantity="$item->quantity"
                                :price="$unitPrice"
                                :subTotalPrice="$subTotal"
                                :unitOfMeasure="$item->product->unit_of_measure"
                                :product="$item->product"
                                :cartItemId="$item->id"
                                :sku="$sku"
                                :productVariantId="$variant?->id"
                            />
                        @endforeach
                    </x-card.company-cart-card>
                @endforeach
            </div>

            {{-- ORDER SUMMARY --}}
            <x-section.order-summary />
        </div>


    @endif
</div>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const companyCheckboxes = document.querySelectorAll('.company-checkbox');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const subtotalEl = document.getElementById('total-subtotal');
    const grandTotalEl = document.getElementById('total-grand');
    const summaryCountEl = document.getElementById('summary-count');
    const summaryGroupsEl = document.getElementById('summary-groups');

    const formatCurrency = (value) => `₱${Number(value).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')}`;

    // If redirected after order, decorate ordered items with status badges and lock them
    try {
        const ordered = @json(session('ordered_product_ids', []));
        const orderStatus = @json(session('order_status'));
        const orderNumber = @json(session('order_number'));
        if (Array.isArray(ordered) && ordered.length) {
            document.querySelectorAll('li[data-product-id]')
            .forEach(li => {
                const pid = Number(li.getAttribute('data-product-id'));
                if (ordered.includes(pid)) {
                    const cb = li.querySelector('.item-checkbox');
                    if (cb) { cb.checked = true; cb.disabled = true; }
                    const qtyInput = li.querySelector('.quantityField');
                    if (qtyInput) qtyInput.setAttribute('disabled', 'disabled');
                    li.classList.add('opacity-60');
                    let badge = li.querySelector('.order-status-badge');
                    if (!badge) {
                        badge = document.createElement('span');
                        badge.className = 'order-status-badge absolute top-2 right-10 inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800';
                        li.appendChild(badge);
                    }
                    badge.textContent = `PO ${orderNumber || ''} - ${String(orderStatus || 'pending').toUpperCase()}`.trim();
                }
            });
        }
    } catch (e) { console.debug('[Cart] decorate ordered items failed', e); }

    // Build Order Summary: count, total, grouped thumbnails by company (checked items only)
    const rebuildSummary = () => {
        console.debug('[Cart] rebuildSummary: start');
        let total = 0;
        let totalQty = 0;
        const groups = {};

        const toProcess = Array.from(itemCheckboxes).filter(cb => cb.checked);
        console.debug('[Cart] checked items', toProcess.length);

        toProcess.forEach(checkbox => {
            const row = checkbox.closest('li');
            if (!row) return;

            // Prefer visible quantity input (mobile/desktop)
            const qtyInput = Array.from(row.querySelectorAll('.quantityField'))
                .find(el => el.offsetParent !== null) || row.querySelector('.quantityField');
            const qty = parseInt(qtyInput?.value) || 1;
            totalQty += qty;

            // Row total comes from dataset.price (qty * unit price)
            const rowTotal = parseFloat(checkbox.dataset.price) || 0;
            total += rowTotal;

            // Company grouping
            const companyCard = row.closest('[data-company-name]');
            if (!companyCard) return;

            const companyNameEl = companyCard.querySelector('#company-name');
            const companyName = (companyNameEl?.textContent?.trim()) || companyCard.dataset.companyName || '';

            const productImg = row.querySelector('.w-fit img.rounded-md');
            const imgSrc = productImg?.getAttribute('src') || '';
            const name = row.querySelector('h1')?.textContent?.trim() || '';

            if (!groups[companyName]) groups[companyName] = [];
            groups[companyName].push({ imgSrc, qty, name });
        });

        // Update header count and totals
        if (summaryCountEl) summaryCountEl.textContent = String(totalQty);
        if (subtotalEl) subtotalEl.textContent = formatCurrency(total);
        if (grandTotalEl) grandTotalEl.textContent = formatCurrency(total);

        // Rebuild summary groups
        if (summaryGroupsEl) {
            summaryGroupsEl.innerHTML = '';
            Object.keys(groups).forEach(company => {
                const items = groups[company];
                const groupEl = document.createElement('div');
                groupEl.className = 'rounded-md p-3';

                const headerEl = document.createElement('div');
                headerEl.className = 'mb-2 font-semibold text-xl text-[#1E1E1E]';
                headerEl.textContent = company;
                groupEl.appendChild(headerEl);

                const listEl = document.createElement('div');
                listEl.className = 'flex flex-wrap gap-2';

                items.forEach(it => {
                    const thumbWrap = document.createElement('div');
                    thumbWrap.className = 'relative w-fit h-fit';

                    const img = document.createElement('img');
                    img.src = it.imgSrc || '{{ asset('svg/bag.svg') }}';
                    img.alt = it.name || 'Product';
                    img.className = 'w-22 h-22 object-cover rounded';

                    const badge = document.createElement('span');
                    badge.className = 'absolute -top-1 -right-1 bg-indigo-500 text-white text-lg rounded-full h-7 min-w-7 px-1 text-center flex justify-center items-center';
                    badge.textContent = String(it.qty);

                    thumbWrap.appendChild(img);
                    thumbWrap.appendChild(badge);
                    listEl.appendChild(thumbWrap);
                });

                groupEl.appendChild(listEl);
                summaryGroupsEl.appendChild(groupEl);
            });
        }
    };

    // Update summary when quantities change
    const qtyInputs = document.querySelectorAll('.quantityField');
    qtyInputs.forEach(input => {
        input.addEventListener('input', rebuildSummary);
        input.addEventListener('change', rebuildSummary);
    });

    companyCheckboxes.forEach(companyCheckbox => {
        companyCheckbox.addEventListener('change', (e) => {
            const isChecked = e.target.checked;
            const parent = e.target.closest('.rounded-lg');
            const childCheckboxes = parent.querySelectorAll('.item-checkbox');
            childCheckboxes.forEach(childCheckbox => childCheckbox.checked = isChecked);
            rebuildSummary();
        });
    });

    itemCheckboxes.forEach(itemCheckbox => {
        itemCheckbox.addEventListener('change', rebuildSummary);
    });

    // Initial render
    rebuildSummary();
});
</script>
