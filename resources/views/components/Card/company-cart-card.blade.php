@props(['companyName' => "Unkown Seller"])

<div class="rounded-lg flex flex-col gap-4 mb-8 bg-white p-4">
    {{-- Company Name --}}
    <div class="flex flex-row gap-2 justify-start items-center" >
        <img class="w-16 h-16 rounded-full border-2 border-[#1e1e1e] roudned-full" src="https://flowbite.com/docs/images/carousel/carousel-1.svg" alt="">
        <h2 class="text-2xl font-semibold text-[#1E1E1E]">{{ $companyName }}</h2>
    </div>

    {{-- Cart Items for this Seller --}}
    <div class="rounded-lg flex gap-4">
        <div class="h-fit w-full">
            <ul class="divide-y">
                {{$slot}}
            </ul>
        </div>
    </div>
</div>