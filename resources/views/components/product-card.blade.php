@props(['product', 'userId'])

        <li class="relative h-fit rounded-lg bg-white flex flex-col overflow-hidden" data-price="{{ $product->price ?? 0 }}">
            <!-- Product Card Content -->
            <a href="{{ route('products.show', ['id' => $userId, 'product_id' => $product->id]) }}" class="h-fit flex flex-col">
                <figure>
                    @php
                        $signed = $product->image_signed_url ?? null;
                        $fallback = isset($product->images[0]) ? $product->images[0]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-1.svg';
                        $imgSrc = $signed ?: $fallback;
                    @endphp
                    <img class="h-72 w-full object-cover" 
                         src="{{ $imgSrc }}" 
                         alt="Item name">
                </figure>
        
                <section class=" h-44 p-1 p-3 justify-between flex flex-col">
                    <div>
                        <header class="flex flex-col gap-2">
                            <div class="flex flex-row w-full justify-between" >
                                <h3 class="text-base md:text-lg font-normal text-[#1E1E1E] truncate">
                                    {{$product->name}}
                                </h3>
                                <p class="text-gray-500 text-xs text-end whitespace-nowrap ">
                                    Stocks: {{$product->stock}}
                                </p>
                            </div>
                            <p class="text-indigo-500 font-semibold tracking-wider text-lg md:text-2xl">
                                ₱{{ $product->price}}
                            </p>
                        </header>
                    </div>
        
                    <!-- Location -->
                    <!-- <div class=" w-4/12">
                        <address class="flex items-center not-italic gap-1 text-sm truncate">
                            <svg width="15" height="15" fill="#ACACAC" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                                <path d="M32,0C18.746,0,8,10.746,8,24c0,5.219,1.711,10.008,4.555,13.93c0.051,0.094,0.059,0.199,0.117,0.289l16,24 C29.414,63.332,30.664,64,32,64s2.586-0.668,3.328-1.781l16-24c0.059-0.09,0.066-0.195,0.117-0.289C54.289,34.008,56,29.219,56,24 C56,10.746,45.254,0,32,0z M32,32c-4.418,0-8-3.582-8-8s3.582-8,8-8s8,3.582,8,8S36.418,32,32,32z"/>
                            </svg>
                            <span  class="w-full truncate text-[#ACACAC] " >
                                Manila, PH
                            </span>
                        </address>
                    </div> -->
                </section>
            </a>
        </li>