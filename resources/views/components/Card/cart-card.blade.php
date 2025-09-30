@props([
    'productName' => 'No Product Name',
    'quantity' => 0,
    'price' => 'No Product Price',
    'subTotalPrice' => 'No Sub Total',
    'unitOfMeasure' => 'Piece',
    'product' => null,
    'cartItemId' => null,
    'sku' => null,
    'productVariantId' => null,
])

<li class="relative h-fit p-2 lg:p-4 flex items-center justify-between bg-[#F1F5F9] rounded-md pr-9 lg:pr-12" @if($cartItemId) data-item-id="{{ $cartItemId }}" data-user-id="{{ auth()->id() }}" data-product-id="{{ $product->id ?? '' }}" data-product-variant-id="{{ $productVariantId ?? '' }}" data-unit-price="{{ $price }}" @endif>
    <div class="flex justify-center items-center gap-1 lg:gap-4">
        {{-- Checkbox --}}
        <label class="relative inline-flex items-center cursor-pointer">
            <input
              type="checkbox"
              class="peer hidden item-checkbox"
              data-price="{{ $price }}"
            >
            <input type="hidden" id="hidden-sub-total">

            <div class="w-5 h-5 lg:h-7 lg:w-7 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-blue-600 peer-checked:border-blue-600 flex items-center justify-center transition">
                <img class="w-2 h-2 lg:w-4 lg:h-4" src="{{ asset('svg/check.svg')}}" alt="" srcset="">
            </div>
        </label>

        <div class="w-fit flex justify-center items-center h-fit lg:h-26 flex gap-1 lg:gap-4">
            @php
                $placeholder = 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                $imgSrc = $placeholder;
                if ($product) {
                    // Prefer variant image if productVariantId is provided and relation is loaded
                    if (!empty($productVariantId) && method_exists($product, 'relationLoaded') && $product->relationLoaded('variants')) {
                        $variant = $product->variants->firstWhere('id', $productVariantId);
                        if ($variant && !empty($variant->image_signed_url)) {
                            $imgSrc = $variant->image_signed_url;
                        }
                    }
                    // Fallback to product image
                    if ($imgSrc === $placeholder && !empty($product->image_signed_url)) {
                        $imgSrc = $product->image_signed_url;
                    }
                }
            @endphp
            <img class="h-16 w-16 lg:h-26 lg:w-26 rounded-md " src="{{ $imgSrc }}" alt="" loading="lazy" decoding="async">
            <div class="flex flex-col justify-between h-fit">
                <h1 class="text-base lg:text-xl font-base text-[#1E1E1E]">{{ $productName }}</h1>
                @if(!empty($sku))
                    <div class="text-xs lg:text-sm text-gray-600">{{ $sku }}</div>
                @endif
                <h1 class="text-base lg:text-lg font-semibold text-[#1E1E1E]">{{ $price }}<span
                        class=" font-normal text-xs lg:text-base"> /{{ $unitOfMeasure }}</span></h1>

                <h1 class="text-xs lg:text-sm text-gray-500">Quantity: <span class="quantitySpanForCart"></span></h1>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-1 lg:gap-3">
        <!-- Mobile/Tablet: compact quantity control -->
        <div class="flex lg:hidden">
            <x-buttons.quantity :product="$product" minusSize="12" plusSize="12" inputWidth="w-4" fontSize="text-sm"
                :quantity="$quantity" :unitPrice="$price" isCart={{ true }} />
        </div>
        <!-- Desktop: larger quantity control -->
        <div class="hidden lg:flex">
            <x-buttons.quantity :product="$product" minusSize="16" plusSize="16" inputWidth="w-12" fontSize="text-base"
                :quantity="$quantity" :unitPrice="$price" isCart={{ true }} />
        </div>
    </div>
    <form method="POST" action="{{ route('cart.items.destroy', ['id' => auth()->id(), 'itemId' => $cartItemId]) }}" class="absolute top-1/2 -right-2 lg:-right-3 transform -translate-y-1/2">
            @csrf
            <button type="submit" class="h-8 w-8 lg:h-12 lg:w-12 flex justify-center items-center text-sm rounded-full bg-[#D9D9D9] cursor-pointer text-white">
                <img class="w-4 h-4 lg:w-5 lg:h-5" src="{{ asset('svg/delete.svg') }}" alt="" srcset="">
            </button>
        </form>
</li>
