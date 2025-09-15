@props([
    'productName' => 'No Product Name',
    'quantity' => 0,
    'price' => 'No Product Price',
    'subTotalPrice' => 'No Sub Total',
    'unitOfMeasure' => 'Piece',
    'product' => null,
    'cartItemId' => null,
    'sku' => null,
])

<li class="relative p-4 flex items-center justify-between bg-[#F1F5F9] rounded-md pr-12" @if($cartItemId) data-item-id="{{ $cartItemId }}" data-user-id="{{ auth()->id() }}" @endif>
    <div class="flex items-center gap-4">
        {{-- Checkbox --}}
        <label class="relative inline-flex items-center cursor-pointer">
            <input 
              type="checkbox" 
              class="peer hidden item-checkbox" 
              data-price="{{ $subTotalPrice }}"
            >
            <input type="hidden" id="hidden-sub-total">
          
            <div class="h-7 w-7 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-blue-600 peer-checked:border-blue-600 flex items-center justify-center transition">
                <img width="13" height="13" src="{{ asset('svg/check.svg')}}" alt="" srcset="">
            </div>
          </label>

        <div class="w-fit h-26 flex gap-4">
            <img class="rounded-md " src="https://flowbite.com/docs/images/carousel/carousel-1.svg" alt="">
            <div class="flex flex-col justify-between h-full">
                <h1 class="text-xl font-base text-[#1E1E1E]">{{ $productName }}</h1>
                @if(!empty($sku))
                    <div class="text-sm text-gray-600">{{ $sku }}</div>
                @endif
                <h1 class=" text-lg font-semibold text-[#1E1E1E]">{{ $price }}<span
                        class=" font-normal text-base"> /{{ $unitOfMeasure }}</span></h1>

                <h1 class="text-sm text-gray-500">Quantity: <span class="quantitySpanForCart"></span></h1>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <x-buttons.quantity :product="$product" minusSize="13" plusSize="13" inputWidth="w-8" fontSize="text-base"
            :quantity="$quantity" :unitPrice="$price" isCart={{ true }} />
    </div>
    <form method="POST" action="{{ route('cart.items.destroy', ['id' => auth()->id(), 'itemId' => $cartItemId]) }}" class="absolute top-1/2 -right-3 transform -translate-y-1/2">
            @csrf
            <button type="submit" class="h-12 w-12 flex justify-center items-center text-sm rounded-full bg-[#D9D9D9] cursor-pointer text-white">
                <img  src="{{ asset('svg/delete.svg') }}" alt="" srcset="">
            </button>
        </form>
</li>
