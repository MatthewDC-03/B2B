<form class="{{$width}} {{$height}}" action="{{$action}}" method="{{$method}}">
    @csrf
    <button type="submit" class="{{$fontSize}} bg-white w-full h-full font-semibold shadow-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
       <span class="hidden md:inline-block lg:hidden xl:inline-block" > {{$desktopText}}</span>
       <span class="max-sm:inline-block md:hidden lg:inline-block xl:hidden" > {{$mobileText}}</span>
    </button>
    <input type="hidden" name="quantity" class="quantityInput" value="1">
    <input type="hidden" name="product_variant_id" class="hiddenVariantId" value="">
    <input type="hidden" name="selected_attributes" class="selectedAttributesJson" value="">
</form>