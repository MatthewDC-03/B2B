<div class="relative max-lg:fixed w-full h-fit bottom-14 lg:bottom-auto border-t-[1px] border-gray-300  rounded-none lg:border-0 bg-white lg:rounded-md lg:w-2/6 lg:h-[80vh] p-3 lg:p-4">
  <!-- Toggle button only on mobile/tablet -->
    <button type="button" id="summary-toggle" class="lg:hidden absolute -top-1 z-50 left-1/2 -translate-x-1/2 -translate-y-1/2 text-sm rounded-full bg-[#D9D9D9] text-white flex items-center gap-1">
      <span id="summary-toggle-icon" class="flex justify-center items-center inline-block">
        <!-- Up arrow (default). We rotate this for down state -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#8391A1" stroke-width="2" class="h-8 w-8 transform transition-transform">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 14.25 12 6.75l7.5 7.5"/>
        </svg>
      </span>
    </button>
  <div class="relative flex items-center justify-between mb-2 lg:mb-4">
    <h1 class="text-lg lg:text-2xl text-[#1E1E1E] font-semibold">Order Summary (<span id="summary-count">0</span>)</h1>
  </div>
  
  <div>
  <div id="summary-content" class="hidden lg:block">
    <div id="summary-groups" class="hidden lg:space-y-4">
      <!-- Groups will be injected here by JS: each group shows company name and product thumbnails with qty badges -->
    </div>
    <hr>
    <div class="w-full flex justify-between p-4 items-center" >
        <p class="text-gray-700 mb-4 text-base lg:text-xl">Item subtotal: </p>
        <span id="total-subtotal" class=" text-base lg:text-xl">₱0.00</span>
    </div>
    <hr>
    <div class="w-full flex flex-col justify-between p-4 items-center" >
        <div class="flex justify-between w-full" >
        <p class="text-gray-700 mb-4 font-semibold text-base lg:text-xl">Total: </p>
        <span id="total-grand" class=" font-bold text-indigo-500 text-base lg:text-xl">₱0.00</span>
        </div>
        <form class="w-full" action="#" method="post">
            <x-button
            placeholder="Request Order"
            type="submit"
            />
        </form>
    </div>
  </div>
  </div>
  <script>
    (function(){
      const btn = document.getElementById('summary-toggle');
      const content = document.getElementById('summary-content');
      const iconWrap = document.getElementById('summary-toggle-icon');
      if (!btn || !content) return;
      // Helper to set icon markup
      function setIcon(down){
        if (!iconWrap) return;
        const svg = iconWrap.querySelector('svg');
        if (!svg) return;
        svg.classList.toggle('rotate-180', down);
      }

      // Initialize icon based on default state (hidden => show up arrow)
      setIcon(false);

      btn.addEventListener('click', function(){
        const willShow = content.classList.contains('hidden');
        content.classList.toggle('hidden');
        // If it will show after click, indicate collapse with down arrow; otherwise up
        setIcon(willShow);
      });
    })();
  </script>
  <!-- Mobile Bottom Navigation -->
  <x-mobile-bottom-nav :user-id="auth()->id()" />
</div>