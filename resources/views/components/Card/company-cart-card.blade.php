@props(['companyName' => 'Unknown Seller', 'items' => [], 'sellerId' => null, 'sellerLogo' => null])

<div class="rounded-lg h-fit flex flex-col gap-4 mb-8 bg-white p-2 lg:p-4" data-company-name="{{ $companyName }}" @if($sellerId) data-seller-id="{{ $sellerId }}" @endif>
    {{-- Company Name --}}
    <div class="flex flex-row gap-2 justify-start items-center" >
        <label class="relative inline-flex items-center cursor-pointer">
            <!-- Hidden default checkbox -->
            <input 
              type="checkbox" 
              class="company-checkbox peer hidden" 
              data-company="{{ $companyName }}"
            >
          
            <!-- Custom circle -->
            <div class="w-5 h-5 lg:h-10 lg:w-10 rounded-full border-2 border-gray-400 peer-checked:bg-blue-600 peer-checked:border-blue-600 flex items-center justify-center transition">
              <!-- Check icon (shown when checked) -->
              <img src="{{ asset('svg/check.svg')}}" alt="" srcset="">
            </div>
          </label>
          
        <img class="w-12 h-12 lg:w-16 lg:h-16 rounded-full roudned-full object-cover" src="{{ $sellerLogo ?? asset('images/b2b.jpg') }}" alt="{{ $companyName }}">
        <h2 id="company-name" class=" text-lg lg:text-2xl font-semibold text-[#1E1E1E]">{{ $companyName }}</h2>
    </div>

    {{-- Cart Items for this Seller --}}
    <div class="rounded-lg flex gap-4">
        <div class="h-fit w-full">
            <ul class="flex flex-col gap-4">
                {{$slot}}
            </ul>
        </div>
    </div>
</div>