@props(['name','price','stock','variantAttributes' => [], 'variantCombinations' => []])

<div class="flex flex-col items-start justify-center gap-5 lg:gap-5">
    <h1 class="text-xl lg:text-2xl">{{ $name }}</h1>
    <div class="flex flex-col justify-center items-start gap-1 lg:gap-2">
        <h1 class="text-2xl lg:text-3xl font-semibold text-indigo-500"><span id="priceDisplay">{{ $price }}</span></h1>
        <h1 class="text-sm lg:text-base text-[#1E1E1E]">Available stocks: <span
                id="stockDisplay" class="text-indigo-500">{{ $stock }} left</span></h1>
    </div>

    {{-- VARIANTS --}}
    <div class="flex flex-col items-start justify-center gap-2 lg:gap-3 " id="variantOptions">
        @foreach($variantAttributes as $label => $values)
            <x-variants :label="$label" :values="$values" />
        @endforeach
    </div>
</div>
<script>
    (function(){
        // Data from backend
        const basePrice = Number({{ is_numeric($price) ? $price : 0 }});
        const baseStock = Number({{ is_numeric($stock) ? $stock : 0 }});
        const combinations = @json($variantCombinations);
        const attributeMap = @json($variantAttributes);
        const requiredAttrCount = Object.keys(attributeMap || {}).length;

        // UI elements
        const priceEl = document.getElementById('priceDisplay');
        const stockEl = document.getElementById('stockDisplay');
        const container = document.getElementById('variantOptions');

        if (!container) return;

        // Track current selection per attribute label
        const selected = {};

        // Utility to format price
        function formatPrice(n){
            try { return new Intl.NumberFormat(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n); }
            catch(e){ return (Math.round(n * 100) / 100).toFixed(2); }
        }

        function updateUIForSelection(){
            // Find variants matching all selected attribute value pairs
            const matches = combinations.filter(v => {
                const attrs = v.attributes || {};
                // All selected pairs must match
                for (const [k, val] of Object.entries(selected)) {
                    if (!attrs[k] || attrs[k] !== val) return false;
                }
                return true;
            });

            // Only consider it an exact selection when the user has selected all required attributes
            const hasFullSelection = Object.keys(selected).length === requiredAttrCount && requiredAttrCount > 0;
            if (matches.length === 1 && hasFullSelection) {
                const v = matches[0];
                // Use the variant's price_adjustment as the actual price (no addition with base)
                const newPrice = Number(v.price_adjustment ?? basePrice);
                priceEl.textContent = formatPrice(newPrice);
                stockEl.textContent = `${Number(v.stock || 0)} left`;
                // Set hidden variant id on all Add-to-Cart forms
                document.querySelectorAll('.hiddenVariantId').forEach(input => { input.value = v.id; });
            } else {
                // Partial selection or no match: revert to base product price and stock
                priceEl.textContent = formatPrice(basePrice);
                stockEl.textContent = `${baseStock} left`;
                // Clear hidden variant id to avoid wrong merges
                document.querySelectorAll('.hiddenVariantId').forEach(input => { input.value = ''; });
            }
        }

        function clearActiveForAttribute(attr){
            const buttons = container.querySelectorAll(`.variant-option[data-attr="${CSS.escape(attr)}"]`);
            buttons.forEach(btn => btn.classList.remove('border-indigo-500','text-indigo-600','bg-indigo-50'));
        }

        function setActive(btn){
            btn.classList.add('border-indigo-500','text-indigo-600','bg-indigo-50');
        }

        container.addEventListener('click', function(e){
            const btn = e.target.closest('.variant-option');
            if (!btn) return;
            const attr = btn.getAttribute('data-attr');
            const val = btn.getAttribute('data-value');
            if (!attr || !val) return;

            // Toggle selection for this attribute
            if (selected[attr] === val) {
                // Deselect
                delete selected[attr];
                btn.classList.remove('border-indigo-500','text-indigo-600','bg-indigo-50');
            } else {
                // Select new value for this attribute
                clearActiveForAttribute(attr);
                selected[attr] = val;
                setActive(btn);
            }

            updateUIForSelection();
        });

        // Initial state
        updateUIForSelection();
    })();
</script>