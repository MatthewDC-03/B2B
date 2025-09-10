@props([
    'productName' => 'No Product Name',
    'quantity' => 0,
    'price' => 'No Product Price',
    'subTotalPrice' => 'No Sub Total',
    'unitOfMeasure' => 'Piece',
    'product' => null
])

<li class="py-4 flex items-center justify-between bg-[#F1F5F9] rounded-md p-4">
    <div>
        
        <div class="w-fit h-26 flex gap-4" >
            <img class="rounded-md border-2 border-[#1E1E1E]" src="https://flowbite.com/docs/images/carousel/carousel-1.svg" alt="">
        <div class="flex flex-col justify-between h-full" >
            <h1 class="text-xl font-base text-[#1E1E1E]">Product Name: {{ $productName }}</h1>
            <h1 class=" text-lg font-semibold text-[#1E1E1E]">{{ $price }}<span class=" font-normal text-base" > /{{$unitOfMeasure}}</span></h1>

            <h1 class="text-sm text-gray-500">Quantity: <span class="quantitySpanForCart" ></span></h1>
        </div>
        </div>
    </div>
    <div>
        <x-buttons.quantity :product="$product" minusSize="13" plusSize="13" inputWidth="w-8" fontSize="text-base" :quantity="$quantity" isCart={{true}} />
        
    </div>
</li>
