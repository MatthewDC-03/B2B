@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Add Product</h1>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('seller.products.store') }}" method="POST">
        @csrf

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- SKU --}}

            <div>
            <label>Product SKU (Base)</label>
            <input type="text" name="sku" id="base-sku" class="border p-2 rounded w-full">
        </div>


        {{-- Name --}}
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        {{-- Stock --}}
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        {{-- Pricing Type --}}
        <div class="mb-4">
            <label class="block font-semibold">Pricing Type</label>
            <select name="pricing_type" id="pricing_type" class="w-full border p-2 rounded">
                <option value="base" {{ old('pricing_type', $product->pricing_type ?? 'base') == 'base' ? 'selected' : '' }}>Base Price</option>
                <option value="tiered" {{ old('pricing_type', $product->pricing_type ?? '') == 'tiered' ? 'selected' : '' }}>Tiered Pricing</option>
            </select>
        </div>

        {{-- MOQ --}}
        <div class="mb-3">
            <label>Minimum Order Quantity (MOQ)</label>
            <input type="number" name="moq" class="form-control" required min="1">
        </div>

        {{-- Base Pricing --}}
        <div id="base_price_section" class="mb-4">
            <label class="block font-semibold">Base Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" class="w-full border p-2 rounded">
        </div>

        {{-- Units of Measurement --}}
        <div class="mb-3">
            <label>Unit of Measurement</label>
            <select name="unit_of_measure" class="form-control" required>
                <option value="piece">Piece</option>
                <option value="box">Box</option>
                <option value="kg">Kilogram</option>
                <option value="liter">Liter</option>
            </select>
        </div>

                {{-- Tiered Pricing --}}
                <div id="tiered_price_section" class="mb-4 hidden">
                    <label class="block font-semibold">Tiered Pricing</label>
                    <div id="price-tiers">
                        {{-- existing tiers loop --}}
                    </div>
                    <button type="button" id="add-tier" class="btn btn-sm btn-secondary">+ Add Tier</button>
                </div>



                <div id="variants-container" class="mt-4"></div>
                <button type="button" id="add-variant" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">
                    + Add Variant
                </button>


  <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Add Product</button>
    </form>
</div>


{{-- Simple JS to add more tiers --}}

<script>
const allAttributes = @json($attributes); // attributes + values already eager-loaded


    // Toggle Pricing Sections
    const pricingType = document.getElementById('pricing_type');
    const baseSection = document.getElementById('base_price_section');
    const tieredSection = document.getElementById('tiered_price_section');
    function toggleSections() {
        baseSection.classList.toggle('hidden', pricingType.value !== 'base');
        tieredSection.classList.toggle('hidden', pricingType.value !== 'tiered');
    }
    pricingType.addEventListener('change', toggleSections);
    toggleSections();

    // Add Tier Logic
    document.getElementById('add-tier').addEventListener('click', function () {
        const container = document.getElementById('price-tiers');
        const index = container.children.length;
        const row = `
            <div class="flex gap-2 mb-2">
                <input type="number" name="prices[${index}][min_qty]" class="form-control" placeholder="Min Qty" required>
                <input type="number" name="prices[${index}][max_qty]" class="form-control" placeholder="Max Qty">
                <input type="number" step="0.01" name="prices[${index}][price]" class="form-control" placeholder="Price" required>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', row);
    });

    // Variants Logic
    const variantsContainer = document.getElementById('variants-container');
    const baseSkuInput = document.getElementById('base-sku');

   document.getElementById('add-variant').addEventListener('click', function() {
    const index = variantsContainer.children.length;

    const row = document.createElement('div');
    row.className = "variant-row border p-3 mb-3 rounded bg-gray-50";

    row.innerHTML = `
        <div class="flex gap-2 mb-2">
            <input type="text" name="variants[${index}][sku]" class="sku-input border p-2 rounded flex-1" placeholder="Auto SKU" readonly>
            <input type="number" name="variants[${index}][stock]" class="border p-2 rounded w-1/4" placeholder="Stock">
            <input type="number" step="0.01" name="variants[${index}][price_adjustment]" class="border p-2 rounded w-1/4" placeholder="Adj. Price">
            <button type="button" class="add-attribute bg-green-500 text-white px-2 rounded">+ Attr</button>
            <button type="button" class="remove-variant bg-red-500 text-white px-2 rounded">✕</button>
        </div>
        <div class="attributes-container"></div>
    `;

    variantsContainer.appendChild(row);
    updateSku(row); // generate base SKU immediately
});

// Add Attribute to Variant Row
document.addEventListener('click', function(e){
    if(e.target.classList.contains('add-attribute')){
        const variantRow = e.target.closest('.variant-row');
        const attrContainer = variantRow.querySelector('.attributes-container');
        const variantIndex = Array.from(variantsContainer.children).indexOf(variantRow);
        const attrIndex = attrContainer.children.length;

        let options = '<option value="">-- Select Attribute --</option>';
        allAttributes.forEach(attr => {
            options += `<option value="${attr.id}" data-values='${JSON.stringify(attr.values)}'>${attr.name}</option>`;
        });

        const block = document.createElement('div');
        block.className = "attr-row flex gap-2 mb-2";
        block.innerHTML = `
            <select name="variants[${variantIndex}][attributes][${attrIndex}][attribute_id]"
                class="attribute-select border p-2 rounded" required>
                ${options}
            </select>
            <select name="variants[${variantIndex}][attributes][${attrIndex}][attribute_value_id]"
                class="attribute-value-select border p-2 rounded" required disabled>
                <option value="">-- Select Value --</option>
            </select>
            <button type="button" class="remove-attribute text-red-500">✕</button>
        `;
        attrContainer.appendChild(block);
    }

    // Remove whole variant
    if(e.target.classList.contains('remove-variant')){
        e.target.closest('.variant-row').remove();
    }

    // Remove single attribute
    if(e.target.classList.contains('remove-attribute')){
        const variantRow = e.target.closest('.variant-row');
        e.target.closest('.attr-row').remove();
        updateSku(variantRow);
    }
});

// Populate Attribute Values
document.addEventListener('change', function(e){
    if(e.target.classList.contains('attribute-select')){
        const variantRow = e.target.closest('.variant-row');
        const valueSelect = e.target.closest('.attr-row').querySelector('.attribute-value-select');

        // prevent duplicate attributes in same variant
        const selected = Array.from(variantRow.querySelectorAll('.attribute-select'))
            .map(s => s.value).filter(v => v !== '');
        if(new Set(selected).size !== selected.length){
            alert("This attribute is already used in this variant.");
            e.target.value = "";
            valueSelect.innerHTML = '<option value="">-- Select Value --</option>';
            valueSelect.disabled = true;
            return;
        }

        // load values
        valueSelect.innerHTML = '<option value="">-- Select Value --</option>';
        const values = JSON.parse(e.target.selectedOptions[0].dataset.values || '[]');
        values.forEach(val => {
            const option = document.createElement('option');
            option.value = val.id;
            option.textContent = val.value;
            valueSelect.appendChild(option);
        });
        valueSelect.disabled = false;
    }

    // Recalculate SKU if attribute value changes
    if(e.target.classList.contains('attribute-value-select')){
        const variantRow = e.target.closest('.variant-row');
        updateSku(variantRow);
    }

    // Also recalc when base SKU changes
    if(e.target.id === 'base-sku'){
        document.querySelectorAll('.variant-row').forEach(updateSku);
    }
});

// SKU Generator
function updateSku(variantRow){
    const base = baseSkuInput.value.toUpperCase().replace(/\s+/g,'');
    let parts = [];

    variantRow.querySelectorAll('.attribute-value-select').forEach(sel => {
        const val = sel.selectedOptions[0]?.textContent || "";
        if(val) parts.push(val.toUpperCase().replace(/\s+/g,''));
    });

    const finalSku = [base, ...parts].join('-');
    variantRow.querySelector('.sku-input').value = finalSku;
}
</script>


@endsection
