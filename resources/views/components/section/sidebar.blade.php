<div class="h-screen w-fit bg-indigo-500 flex items-center justify-start p-10 flex flex-col" >
    <span class="text-white text-2xl mb-5">B2B</span>
    <a class="text-center bg-white/20 px-5 py-3 rounded-lg flex flex-row gap-3 items-center justify-center" href="{{ route('seller.products.index') }}">
        <img width="35" height="35" src="{{ asset('svg/product.svg') }}" alt="">
        <span class="text-nowrap text-lg text-white" >Manage Products</span>
    </a>

    <a class="text-center bg-white/20 px-5 py-3 rounded-lg flex flex-row gap 3 items-center justify-center" href="{{ route('seller.products.index')}}">
        <img width="35" height="35" src="{{ ass et('svg/order.svg') }}" alt="">
        <span class="text-nowrap text-lg text-white" >Manage Orders</span>
    </a>
    
</div>