@props(['name','price','stock'])

<div class="flex flex-col items-start justify-center gap-5 lg:gap-5">
    <h1 class="text-xl lg:text-2xl">{{ $name }}</h1>
    <div class="flex flex-col justify-center items-start gap-1 lg:gap-2">
        <h1 class="text-2xl lg:text-3xl font-semibold text-indigo-500">{{ $price }}</h1>
        <h1 class="text-sm lg:text-base text-[#1E1E1E]">Available stocks: <span
                class="text-indigo-500">{{ $stock }} left</span></h1>
    </div>

    {{-- VARIANTS --}}
    <div class="flex flex-col items-start justify-center gap-2 lg:gap-3 ">
        <x-variants label="Color" />
        <x-variants label="Size" />
    </div>
</div>