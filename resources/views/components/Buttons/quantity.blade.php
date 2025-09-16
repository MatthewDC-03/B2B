@props(['product','minusSize','plusSize','inputWidth','fontSize','quantity' => 1,'isCart' => false, 'unitPrice' => null])
<div class="quantity-container w-fit {{ $isCart ? 'flex-col' : 'flex-row' }} h-fit gap-2 p-0 lg:p-2 flex items-center justify-center" >
    <div class="rounded-lg bg-white flex gap-2 flex-row items-start justify-center py-2 lg:py-3 shadow-[0px_0px_5px_0.2px] shadow-black/50 " >
        <div class="px-2 lg:px-3 py-1 border-r-2 border-[#1E1E1E]" >
            {{-- Decrement --}}
            <button  type="button" class="decrementBtn cursor-pointer" >
                <svg width="{{$minusSize}}" height="{{$minusSize}}" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#1E1E1E"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill="#1E1E1E" fill-rule="evenodd" d="M18 10a1 1 0 01-1 1H3a1 1 0 110-2h14a1 1 0 011 1z"></path> </g></svg>
            </button>
        </div>
        <input type="number" value="{{$quantity}}" min="1" class="quantityField {{$inputWidth}} appearance-none [&::-webkit-inner-spin-button]:appearance-none outline-0 [&::-webkit-outer-spin-button]:appearance-none text-center {{$fontSize}} border-b-2 border-gray-300" placeholder="1">
        <div class="px-2 lg:px-3 py-1 border-l-2  border-[#1E1E1E]" >
            {{-- Increment --}}
            <button type="button" class="incrementBtn cursor-pointer" >
                <svg width="{{$plusSize}}" height="{{$plusSize}}" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#1E1E1E"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill="#1E1E1E" fill-rule="evenodd" d="M9 17a1 1 0 102 0v-6h6a1 1 0 100-2h-6V3a1 1 0 10-2 0v6H3a1 1 0 000 2h6v6z"></path> </g></svg>
            </button>
        </div>
    </div>
    <input type="hidden" class="productPrice" value="{{ isset($unitPrice) && $unitPrice !== null ? $unitPrice : $product->price }}">
    @if($isCart)
    <span class="totalSpanForCart text-lg lg:text-2xl font-semibold text-indigo-500"></span>
    @else
    <h1 class="text-gray-600 text-sm lg:text-base whitespace-nowrap hidden" >Total: <span class="totalSpan" >300</span></h1>
    @endif
</div>