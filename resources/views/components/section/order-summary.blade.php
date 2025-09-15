<div class="bg-white rounded-md w-2/6 h-[80vh] p-4 overflow-y-auto">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl text-[#1E1E1E] font-semibold">Order Summary (<span id="summary-count">0</span>)</h1>
  </div>
  
  <div id="summary-groups" class="space-y-4">
      <!-- Groups will be injected here by JS: each group shows company name and product thumbnails with qty badges -->
    </div>
    <hr>
    <div class="w-full flex justify-between p-4 items-center" >
        <p class="text-gray-700 mb-4 text-xl">Item subtotal: </p>
        <span id="total-subtotal" class=" text-xl">₱0.00</span>
    </div>
    <hr>
    <div class="w-full flex flex-col justify-between p-4 items-center" >
        <div class="flex justify-between w-full" >
        <p class="text-gray-700 mb-4 font-semibold text-xl">Total: </p>
        <span id="total-grand" class=" font-bold text-indigo-500 text-xl">₱0.00</span>
        </div>
        <form class="w-full" action="#" method="post">
            <x-button
            placeholder="Request Order"
            type="submit"
            />
        </form>
    </div>
</div>