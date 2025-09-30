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
    <div id="summary-groups" class="block lg:space-y-4">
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
   <form class="w-full" id="request-order-form" method="POST" action="{{ route('buyer.orders.store') }}">
    @csrf
    <x-button
        placeholder="Request Order"
        type="submit"
        id="request-order-btn"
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
      // Minimal toast utility
      function showToast(message){
        try {
          let toast = document.getElementById('__order_toast');
          if (!toast) {
            toast = document.createElement('div');
            toast.id = '__order_toast';
            toast.className = 'fixed z-50 bottom-6 left-1/2 -translate-x-1/2 bg-red-400 text-white text-sm px-4 py-2 rounded shadow';
            document.body.appendChild(toast);
          }
          toast.textContent = message || 'Please select at least one item.';
          toast.style.opacity = '1';
          toast.style.display = 'block';
          setTimeout(() => { toast.style.opacity = '0'; }, 2000);
          setTimeout(() => { toast.style.display = 'none'; }, 2600);
        } catch(_) { alert(message); }
      }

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
      // Build payload directly from checked cart items (multi-seller supported)
      window.buildOrderPayload = function(){
        console.debug('[Order] buildOrderPayload: start');
        const checked = document.querySelectorAll('.item-checkbox:checked');
        if (!checked.length) {
          console.debug('[Order] no checked items');
          return null;
        }

        const items = Array.from(checked).map(cb => {
          const row = cb.closest('li');
          if (!row) return null;
          const productId = Number(row.getAttribute('data-product-id') || 0);
          const cartItemId = Number(row.getAttribute('data-item-id') || 0);
          const productVariantId = row.getAttribute('data-product-variant-id');
          const variantIdNum = productVariantId === null || productVariantId === '' ? null : Number(productVariantId);
          // Prefer visible quantity input
          const qtyInput = Array.from(row.querySelectorAll('.quantityField')).find(el => el.offsetParent !== null) || row.querySelector('.quantityField');
          const quantity = Number(qtyInput?.value || 1);
          // If row has unit price, use it; else derive from row total in cb.dataset.price
          const unitPriceAttr = Number(row.getAttribute('data-unit-price') || 0);
          const rowTotal = Number(cb.dataset.price || 0);
          const unit_price = unitPriceAttr || (quantity > 0 ? (rowTotal / quantity) : 0);
          const total_price = unit_price * quantity;
          const nameEl = row.querySelector('h1');
          const product_name = nameEl?.textContent?.trim() || undefined;
          return productId ? { product_id: productId, product_variant_id: variantIdNum, cart_item_id: cartItemId || null, quantity, unit_price, total_price, product_name } : null;
        }).filter(Boolean);

        const totalText = document.getElementById('total-grand')?.textContent || '0';
        const totalAmount = Number(String(totalText).replace(/[^0-9.]/g, '')) || 0;

        console.debug('[Order] buildOrderPayload: from checked items', { totalAmount, items });
        if (items.length === 0) return null;
        // seller_id is intentionally omitted to allow multi-seller checkout; backend derives sellers per product
        return { total_amount: totalAmount, items };
      }

      const form = document.getElementById('request-order-form');
      let isSubmitting = false;
      if (form) {
        form.addEventListener('submit', function(e){
          if (isSubmitting) {
            e.preventDefault();
            return;
          }
          // Build payload
          const payload = window.buildOrderPayload ? window.buildOrderPayload() : null;
          // Require at least one selected item
          if (!payload || !Array.isArray(payload.items) || payload.items.length === 0) {
            e.preventDefault();
            showToast('Please select at least one item to request an order.');
            return;
          }

          // Disable selected items in cart and summary to prevent further interaction
          try {
            const checked = document.querySelectorAll('.item-checkbox:checked');
            checked.forEach(cb => {
              cb.disabled = true;
              const row = cb.closest('li');
              if (row) {
                row.classList.add('opacity-60');
                const qtyInput = Array.from(row.querySelectorAll('.quantityField')).find(el => el.offsetParent !== null) || row.querySelector('.quantityField');
                if (qtyInput) qtyInput.setAttribute('disabled', 'disabled');
              }
            });
            const summaryRoot = document.getElementById('summary-groups');
            if (summaryRoot) {
              summaryRoot.style.pointerEvents = 'none';
              summaryRoot.classList.add('opacity-60');
            }
            // We no longer show pending status here; toast will be shown after redirect
          } catch (err) {
            console.debug('[Order] disable UI error', err);
          }

          // Clear any previous hidden inputs
          const prev = form.querySelectorAll('.__order-hidden');
          prev.forEach(n => n.remove());

          // Optionally append total_amount (backend will recompute per seller; this is informational)
          if (typeof payload.total_amount === 'number') {
            const totalInput = document.createElement('input');
            totalInput.type = 'hidden';
            totalInput.name = 'total_amount';
            totalInput.value = String(payload.total_amount);
            totalInput.className = '__order-hidden';
            form.appendChild(totalInput);
          }

          // Append items[*] when payload exists
          (payload && payload.items ? payload.items : []).forEach(function(item, idx){
            const pid = document.createElement('input');
            pid.type = 'hidden';
            pid.name = `items[${idx}][product_id]`;
            pid.value = String(item.product_id);
            pid.className = '__order-hidden';
            form.appendChild(pid);

            // Include product_variant_id when available (nullable)
            const pvid = document.createElement('input');
            pvid.type = 'hidden';
            pvid.name = `items[${idx}][product_variant_id]`;
            pvid.value = item.product_variant_id == null ? '' : String(item.product_variant_id);
            pvid.className = '__order-hidden';
            form.appendChild(pvid);

            // Include cart_item_id when available for precise deletion
            const ciid = document.createElement('input');
            ciid.type = 'hidden';
            ciid.name = `items[${idx}][cart_item_id]`;
            ciid.value = item.cart_item_id == null ? '' : String(item.cart_item_id);
            ciid.className = '__order-hidden';
            form.appendChild(ciid);

            const qty = document.createElement('input');
            qty.type = 'hidden';
            qty.name = `items[${idx}][quantity]`;
            qty.value = String(item.quantity || 1);
            qty.className = '__order-hidden';
            form.appendChild(qty);

            const unit = document.createElement('input');
            unit.type = 'hidden';
            unit.name = `items[${idx}][unit_price]`;
            unit.value = String(item.unit_price || 0);
            unit.className = '__order-hidden';
            form.appendChild(unit);

            const tprice = document.createElement('input');
            tprice.type = 'hidden';
            tprice.name = `items[${idx}][total_price]`;
            tprice.value = String(item.total_price || 0);
            tprice.className = '__order-hidden';
            form.appendChild(tprice);

            if (item.product_name) {
              const pname = document.createElement('input');
              pname.type = 'hidden';
              pname.name = `items[${idx}][product_name]`;
              pname.value = String(item.product_name);
              pname.className = '__order-hidden';
              form.appendChild(pname);
            }
          });

          console.debug('[Order] submitting form payload', payload);
          // Guard against duplicate submits until server responds (page navigation)
          isSubmitting = true;
          const btnEl = document.getElementById('request-order-btn');
          if (btnEl) {
            btnEl.setAttribute('disabled', 'disabled');
            btnEl.classList.add('opacity-50', 'cursor-not-allowed');
            if (!btnEl.dataset.origText) btnEl.dataset.origText = (btnEl.textContent || '').trim();
            btnEl.textContent = 'Processing...';
          }
          // Allow normal submit to proceed
        });
      }
    })();
  </script>
  <!-- Mobile Bottom Navigation -->
  <x-mobile-bottom-nav :user-id="auth()->id()" />
</div>
