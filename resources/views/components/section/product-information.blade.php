@props(['product','average_rating','units_sold','name','price', 'stock', 'variantAttributes' => [], 'variantCombinations' => []])

<section
    class="relative w-full lg:w-8/12 bg-white rounded-none lg:rounded-md h-fit lg:h-full flex flex-col items-start justify-between lg:pb-0">
    <div class="p-4 lg:p-4 h-full w-full flex lg:h-full flex-col items-start justify-start gap-10">
        <div class="w-full h-fit flex items-center justify-between">
            {{-- REVIEWS --}}
            <x-reviews.average-review :average_rating="$average_rating" />
            <x-reviews.total-rates/>
            <x-reviews.units-sold :units_sold="$units_sold" />
        </div>
        {{-- ITEM NAME, PRICE, STOCKS --}}
            <x-reviews.product-info :name="$name" :price="$price" :stock="$stock" :variantAttributes="$variantAttributes" :variantCombinations="$variantCombinations" />

    </div>
    {{-- QUANTITY --}}
    <form class="w-fit h-fit hidden lg:inline-block">

    <x-buttons.quantity :product="$product" minusSize="13" plusSize="13" inputWidth="w-8" fontSize="text-base"
    :quantity="1" />
    </form>
    {{-- ACTIONS --}}


    <div
        class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
        <div class="flex items-center gap-2">
            <x-buttons.cart 
    :product="$product" 
    action="{{ route('carts.store', ['id' => auth()->id(), 'product_id' => $product->id]) }}" 
    method="POST" 
    mobileText="Cart" 
    desktopText="Add to Cart" 
    fontSize="text-lg"
    height="h-full " width="lg:w-20 xl:w-40 add-to-cart-form"
/>

            <x-buttons.buy action="#" method="POST" mobileText="Buy" desktopText="Buy now" fontSize="text-lg"
                height="h-full" width="lg:w-20 xl:w-34" />
        </div>
    </div>
</section>
