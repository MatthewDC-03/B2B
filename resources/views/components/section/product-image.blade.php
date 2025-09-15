@props(['product','average_rating'=>0,'units_sold'=>0,'name'=>'n/a','price'=>'n/a','stock'=>0, 'variantAttributes' => [], 'variantCombinations' => []])

<div class="h-fit w-full flex gap-2 flex-col lg:flex-row pt-24 lg:mb-0">
    <div class="h-full bg-[#F1F5F9] flex gap-2 flex-col lg:flex-row w-full ">

        <x-imageLayout.image-layout :product="$product" />
        <x-section.product-information 
        :product="$product" 
        :average_rating="$average_rating"
        :units_sold="$units_sold"
        :name="$product->name"
        :price="$product->price"
        :stock="$product->stock"
        :variantAttributes="$variantAttributes"
        :variantCombinations="$variantCombinations"
        />

    </div>

</div>