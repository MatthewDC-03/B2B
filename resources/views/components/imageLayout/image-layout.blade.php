@props(['product'])

<section class="relative w-full h-[750px] flex flex-col lg:flex-row rounded-lg lg:overflow-hidden ">
    @php
        $signed = $product->image_signed_url ?? null;
        $mainFallback = isset($product->images[0]) ? $product->images[0]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
        $mainSrc = $signed ?: $mainFallback;
        $thumbSrc = $mainSrc; // Until gallery exists, reuse main signed URL
    @endphp
    <img src="{{ $mainSrc }}"
        class=" w-full h-3/4 lg:h-full lg:w-9/12 object-cover">
    <div class="h-1/4 w-full lg:h-full flex flex-row lg:flex-col">
        <!-- <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ $thumbSrc }}" loading="lazy" decoding="async"
            alt=""> -->
            <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ isset($product->images[1]) ? $product->images[1]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-2.svg' }}"
            alt="">
        <!-- <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ $thumbSrc }}" loading="lazy" decoding="async"
            alt=""> -->
            <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ isset($product->images[2]) ? $product->images[2]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-3.svg' }}"
            alt="">
        <!-- <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ $thumbSrc }}" loading="lazy" decoding="async"
            alt=""> -->
            <img class=" w-1/3 lg:w-full h-full lg:h-1/3 object-cover object-center"
            src="{{ isset($product->images[3]) ? $product->images[3]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-1.svg' }}"
            alt="">
    </div>

    {{-- DESKTOP DEVICE --}}
</section>