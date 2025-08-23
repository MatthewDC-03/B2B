<ul class=" w-full h-fit p-5 grid grid-cols-4 gap-3" >
    <li class="relative h-fit rounded-lg bg-white flex flex-col overflow-hidden">
        <!-- Product Card Content -->
        <a href="#" class="h-fit flex flex-col">
            <figure>
                <img class="h-72 w-full object-cover" 
                     src="https://flowbite.com/docs/images/carousel/carousel-1.svg" 
                     alt="Item name">
            </figure>
    
            <section class=" h-40 p-3 justify-between flex flex-col">
                <div>
                    <header class="flex flex-col gap-2">
                        <h3 class="text-lg font-normal text-[#1E1E1E] truncate">
                            Item name goes here
                        </h3>
                        <p class="text-indigo-500 font-semibold tracking-wider text-2xl">
                            ₱000
                        </p>
                    </header>
                </div>
    
                <!-- Location -->
                <div class=" w-4/12">
                    <address class="flex items-center not-italic gap-1 text-sm truncate">
                        <svg width="15" height="15" fill="#ACACAC" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                            <path d="M32,0C18.746,0,8,10.746,8,24c0,5.219,1.711,10.008,4.555,13.93c0.051,0.094,0.059,0.199,0.117,0.289l16,24 C29.414,63.332,30.664,64,32,64s2.586-0.668,3.328-1.781l16-24c0.059-0.09,0.066-0.195,0.117-0.289C54.289,34.008,56,29.219,56,24 C56,10.746,45.254,0,32,0z M32,32c-4.418,0-8-3.582-8-8s3.582-8,8-8s8,3.582,8,8S36.418,32,32,32z"/>
                        </svg>
                        <span  class="w-full truncate text-[#ACACAC] " >
                            Manila, PH
                        </span>
                    </address>
                </div>
            </section>
        </a>
    
        <!-- Action Buttons -->
        <div class="absolute flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-50 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
            <div class="flex items-center gap-2">
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-white font-semibold shadow-sm text-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
                       <span class="hidden md:inline-block" > Add to Cart</span>
                       <span class="max-sm:inline-block md:hidden" > Cart</span>
                    </button>
                </form>
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-500 font-semibold text-sm px-3 py-2 rounded-lg cursor-pointer text-white">
                        <span class="hidden md:inline-block" > Buy now</span>
                       <span class="max-sm:inline-block md:hidden" > Buy</span>
                    </button>
                </form>
            </div>
        </div>
    </li>

    <li class="relative h-fit rounded-lg bg-white flex flex-col overflow-hidden">
        <!-- Product Card Content -->
        <a href="#" class="h-fit flex flex-col">
            <figure>
                <img class="h-72 w-full object-cover" 
                     src="https://flowbite.com/docs/images/carousel/carousel-1.svg" 
                     alt="Item name">
            </figure>
    
            <section class=" h-40 p-3 justify-between flex flex-col">
                <div>
                    <header class="flex flex-col gap-2">
                        <h3 class="text-lg font-normal text-[#1E1E1E] truncate">
                            Item name goes here
                        </h3>
                        <p class="text-indigo-500 font-semibold tracking-wider text-2xl">
                            ₱000
                        </p>
                    </header>
                </div>
    
                <!-- Location -->
                <div class=" w-4/12">
                    <address class="flex items-center not-italic gap-1 text-sm truncate">
                        <svg width="15" height="15" fill="#ACACAC" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                            <path d="M32,0C18.746,0,8,10.746,8,24c0,5.219,1.711,10.008,4.555,13.93c0.051,0.094,0.059,0.199,0.117,0.289l16,24 C29.414,63.332,30.664,64,32,64s2.586-0.668,3.328-1.781l16-24c0.059-0.09,0.066-0.195,0.117-0.289C54.289,34.008,56,29.219,56,24 C56,10.746,45.254,0,32,0z M32,32c-4.418,0-8-3.582-8-8s3.582-8,8-8s8,3.582,8,8S36.418,32,32,32z"/>
                        </svg>
                        <span  class="w-full truncate text-[#ACACAC] " >
                            Manila, PH
                        </span>
                    </address>
                </div>
            </section>
        </a>
    
        <!-- Action Buttons -->
        <div class="absolute flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-50 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
            <div class="flex items-center gap-2">
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-white font-semibold shadow-sm text-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
                       <span class="hidden md:inline-block" > Add to Cart</span>
                       <span class="max-sm:inline-block md:hidden" > Cart</span>
                    </button>
                </form>
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-500 font-semibold text-sm px-3 py-2 rounded-lg cursor-pointer text-white">
                        <span class="hidden md:inline-block" > Buy now</span>
                       <span class="max-sm:inline-block md:hidden" > Buy</span>
                    </button>
                </form>
            </div>
        </div>
    </li>

    <li class="relative h-fit rounded-lg bg-white flex flex-col overflow-hidden">
        <!-- Product Card Content -->
        <a href="#" class="h-fit flex flex-col">
            <figure>
                <img class="h-72 w-full object-cover" 
                     src="https://flowbite.com/docs/images/carousel/carousel-1.svg" 
                     alt="Item name">
            </figure>
    
            <section class=" h-40 p-3 justify-between flex flex-col">
                <div>
                    <header class="flex flex-col gap-2">
                        <h3 class="text-lg font-normal text-[#1E1E1E] truncate">
                            Item name goes here
                        </h3>
                        <p class="text-indigo-500 font-semibold tracking-wider text-2xl">
                            ₱000
                        </p>
                    </header>
                </div>
    
                <!-- Location -->
                <div class=" w-4/12">
                    <address class="flex items-center not-italic gap-1 text-sm truncate">
                        <svg width="15" height="15" fill="#ACACAC" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                            <path d="M32,0C18.746,0,8,10.746,8,24c0,5.219,1.711,10.008,4.555,13.93c0.051,0.094,0.059,0.199,0.117,0.289l16,24 C29.414,63.332,30.664,64,32,64s2.586-0.668,3.328-1.781l16-24c0.059-0.09,0.066-0.195,0.117-0.289C54.289,34.008,56,29.219,56,24 C56,10.746,45.254,0,32,0z M32,32c-4.418,0-8-3.582-8-8s3.582-8,8-8s8,3.582,8,8S36.418,32,32,32z"/>
                        </svg>
                        <span  class="w-full truncate text-[#ACACAC] " >
                            Manila, PH
                        </span>
                    </address>
                </div>
            </section>
        </a>
    
        <!-- Action Buttons -->
        <div class="absolute flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-50 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
            <div class="flex items-center gap-2">
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-white font-semibold shadow-sm text-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
                       <span class="hidden md:inline-block" > Add to Cart</span>
                       <span class="max-sm:inline-block md:hidden" > Cart</span>
                    </button>
                </form>
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-500 font-semibold text-sm px-3 py-2 rounded-lg cursor-pointer text-white">
                        <span class="hidden md:inline-block" > Buy now</span>
                       <span class="max-sm:inline-block md:hidden" > Buy</span>
                    </button>
                </form>
            </div>
        </div>
    </li>

    <li class="relative h-fit rounded-lg bg-white flex flex-col overflow-hidden">
        <!-- Product Card Content -->
        <a href="#" class="h-fit flex flex-col">
            <figure>
                <img class="h-72 w-full object-cover" 
                     src="https://flowbite.com/docs/images/carousel/carousel-1.svg" 
                     alt="Item name">
            </figure>
    
            <section class=" h-40 p-3 justify-between flex flex-col">
                <div>
                    <header class="flex flex-col gap-2">
                        <h3 class="text-lg font-normal text-[#1E1E1E] truncate">
                            Item name goes here
                        </h3>
                        <p class="text-indigo-500 font-semibold tracking-wider text-2xl">
                            ₱000
                        </p>
                    </header>
                </div>
    
                <!-- Location -->
                <div class=" w-4/12">
                    <address class="flex items-center not-italic gap-1 text-sm truncate">
                        <svg width="15" height="15" fill="#ACACAC" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                            <path d="M32,0C18.746,0,8,10.746,8,24c0,5.219,1.711,10.008,4.555,13.93c0.051,0.094,0.059,0.199,0.117,0.289l16,24 C29.414,63.332,30.664,64,32,64s2.586-0.668,3.328-1.781l16-24c0.059-0.09,0.066-0.195,0.117-0.289C54.289,34.008,56,29.219,56,24 C56,10.746,45.254,0,32,0z M32,32c-4.418,0-8-3.582-8-8s3.582-8,8-8s8,3.582,8,8S36.418,32,32,32z"/>
                        </svg>
                        <span  class="w-full truncate text-[#ACACAC] " >
                            Manila, PH
                        </span>
                    </address>
                </div>
            </section>
        </a>
    
        <!-- Action Buttons -->
        <div class="absolute flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-50 h-16 w-fit px-2 right-0 bottom-0
            after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
            before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] before:w-[1rem]
        ">
            <div class="flex items-center gap-2">
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-white font-semibold shadow-sm text-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
                       <span class="hidden md:inline-block" > Add to Cart</span>
                       <span class="max-sm:inline-block md:hidden" > Cart</span>
                    </button>
                </form>
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-500 font-semibold text-sm px-3 py-2 rounded-lg cursor-pointer text-white">
                        <span class="hidden md:inline-block" > Buy now</span>
                       <span class="max-sm:inline-block md:hidden" > Buy</span>
                    </button>
                </form>
            </div>
        </div>
    </li>
    
</ul>