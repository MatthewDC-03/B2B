<div class="w-full p-10 mx-auto">
    <div id="default-carousel" class="relative rounded-lg" data-carousel="slide">
      
      <!-- Shadow wrapper -->
      <div class="rounded-xl overflow-hidden">
        
        <!-- Carousel wrapper with clip path -->
        <div class="relative h-96 w-full" data-carousel-inner>
          <!-- Item 1 -->
          <div class="w-full h-full hidden duration-700 ease-in-out transition-transform" data-carousel-item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg"
                class="object-cover w-full h-full" alt="Slide 1">
            <span
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-xl font-semibold text-white md:text-2xl dark:text-gray-800">
                First Slide
            </span>
          </div>
          <!-- Item 2 -->
          <div class="w-full h-full hidden duration-700 ease-in-out transition-transform" data-carousel-item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg"
                class="object-cover w-full h-full" alt="Slide 2">
          </div>
          <!-- Item 3 -->
          <div class="w-full h-full hidden duration-700 ease-in-out " data-carousel-item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg"
                class="object-cover w-full h-full" alt="Slide 3">
          </div>
          <div class="absolute bg-white rounded-tl-xl z-50 h-20 w-60 right-0 bottom-0
                 after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,white_1rem)] after:w-[1rem]
                before:aspect-square before:content-[''] before:bottom-0 before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,white_1rem)] before:w-[1rem]
          " ></div>
        </div>
      </div>
  
      <!-- Indicators & controls stay the same -->
      <div class="flex absolute bottom-5 left-1/2 z-30 -translate-x-1/2 space-x-2" data-carousel-indicators>
        <button type="button" class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400"></button>
      </div>

      <!-- Slider controls -->
        <button type="button"
            class="flex absolute top-1/2 -left-5 z-40 items-center justify-center w-10 h-10 bg-white rounded-full cursor-pointer focus:outline-none transition"
            data-carousel-prev>
            <svg class="w-5 h-5 text-[#1E1E1E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button type="button"
            class="flex absolute top-1/2 -right-5 z-40 items-center justify-center w-10 h-10 bg-white rounded-full cursor-pointer focus:outline-none transition"
            data-carousel-next>
            <svg class="w-5 h-5 text-[#1E1E1E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>
  </div>
    
  <script src="https://unpkg.com/flowbite@1.6.5/dist/flowbite.min.js"></script>
