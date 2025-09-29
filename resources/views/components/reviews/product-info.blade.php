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

        // Normalize helper (case-insensitive, trimmed)
        const norm = (v) => String(v ?? '').toLowerCase().trim();
        function normalizeAttrs(obj){
            const out = {};
            Object.entries(obj || {}).forEach(([k, v]) => { out[norm(k)] = norm(v); });
            return out;
        }

        // Helpers to safely read variant price/stock regardless of key naming
        function getVariantPrice(v){
            // Prefer additive adjustment over absolute replacement
            // If variant provides price_adjustment, add/subtract it relative to basePrice
            const adjRaw = v?.price_adjustment;
            const adj = Number(adjRaw);
            if (Number.isFinite(adj)) {
                return basePrice + adj;
            }
            // Fallback: if an absolute price is provided and no adjustment, use it
            const abs = Number(v?.price);
            if (Number.isFinite(abs)) {
                return abs;
            }
            // Default: base product price
            return basePrice;
        }
        function getVariantStock(v){
            const s = v?.stock ?? v?.quantity ?? null;
            const n = Number(s);
            return Number.isFinite(n) ? n : baseStock;
        }

        function updateUIForSelection(){
            // Build normalized selected map
            const selectedNorm = normalizeAttrs(selected);
            // Find variants matching all selected attribute value pairs
            const matches = combinations.filter(v => {
                const attrsNorm = normalizeAttrs(v.attributes || {});
                // All selected pairs must match
                for (const [k, val] of Object.entries(selectedNorm)) {
                    if (!attrsNorm[k] || attrsNorm[k] !== val) return false;
                }
                return true;
            });

            // Only consider it an exact selection when the user has selected all required attributes
            const selCount = Object.keys(selectedNorm).length;
            const hasFullSelection = selCount === requiredAttrCount && requiredAttrCount > 0;
            // Keep hidden JSON of current selection updated for backend fallback resolution
            try {
                const json = JSON.stringify(selected);
                document.querySelectorAll('.selectedAttributesJson').forEach(input => { input.value = json; });
            } catch(e) {}

            if (matches.length >= 1 && selCount > 0) {
                // Use the first matching variant even on partial selection (so price/stock react immediately)
                const v = matches[0];
                const newPrice = getVariantPrice(v);
                priceEl.textContent = formatPrice(newPrice);
                stockEl.textContent = `${getVariantStock(v)} left`;
                // Set hidden variant only if full selection; otherwise clear it to avoid wrong merges
                document.querySelectorAll('.hiddenVariantId').forEach(input => { input.value = hasFullSelection ? v.id : ''; });
            } else {
                // No selection or no matches: revert to base product price and stock
                priceEl.textContent = formatPrice(basePrice);
                stockEl.textContent = `${baseStock} left`;
                document.querySelectorAll('.hiddenVariantId').forEach(input => { input.value = ''; });
            }

            // Disable or enable options based on current selection
            updateOptionAvailability();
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

        // Calculate and set enabled/disabled state for each option based on current selection
        function updateOptionAvailability(){
            const selectedNorm = normalizeAttrs(selected);
            const buttons = container.querySelectorAll('.variant-option');
            buttons.forEach(btn => {
                const attr = btn.getAttribute('data-attr');
                const val = btn.getAttribute('data-value');
                if (!attr || !val) return;

                // Build a trial selection including this option
                const trial = { ...selectedNorm, [norm(attr)]: norm(val) };
                const possible = combinations.some(v => {
                    const attrsNorm = normalizeAttrs(v.attributes || {});
                    for (const [k, vval] of Object.entries(trial)){
                        if (!attrsNorm[k] || attrsNorm[k] !== vval) return false;
                    }
                    return true;
                });

                if (!possible) {
                    btn.classList.add('opacity-50', 'pointer-events-none');
                    btn.setAttribute('aria-disabled', 'true');
                } else {
                    btn.classList.remove('opacity-50', 'pointer-events-none');
                    btn.removeAttribute('aria-disabled');
                }
            });
        }

        // Initial state
        updateUIForSelection();
        try {
            const json = JSON.stringify(selected);
            document.querySelectorAll('.selectedAttributesJson').forEach(input => { input.value = json; });
        } catch(e) {}
        updateOptionAvailability();

        // Debug helpers (no-ops in production; safe logs)
        try {
            console.debug('[Variants] combos:', Array.isArray(combinations) ? combinations.length : 'n/a');
        } catch(e) {}
    })();
</script>