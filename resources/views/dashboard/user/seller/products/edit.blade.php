@extends('layouts.main')

@section('main-content')
    <div class="flex w-full">
        <x-supplier-vertical-navbar />
        <div class="w-full p-6 h-screen ">
            <div class="w-full h-full overflow-y-auto p-6 bg-white shadow rounded">
                <h1 class="text-2xl font-bold mb-6">Edit Product</h1>

                <form action="{{ route('seller.products.update', $product) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex w-full gap-5" > 
                        {{-- Category --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Category</label>
                        <select name="category_id" required
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500 max-h-32 overflow-y-auto">
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SKU --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">SKU</label>
                        <input type="text" name="sku"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            value="{{ old('sku', $product->sku) }}">
                    </div>
                    </div>

                    <div class="flex w-full gap-5">
                        {{-- Name --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Name</label>
                        <input type="text" name="name"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            value="{{ old('name', $product->name) }}">
                    </div>

                    {{-- Stock --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Stock</label>
                        <input type="number" name="stock" id="parent-stock-input"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            value="{{ old('stock', $product->stock) }}" @if($product->variants->count() > 0) disabled @endif>
                        <p id="parent-stock-hint" class="mt-1 text-xs {{ $product->variants->count() > 0 ? 'text-amber-600' : 'text-gray-400 hidden' }}">
                            When variants exist, parent stock is managed at the variant level and is disabled.
                        </p>
                    </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Description</label>
                        <textarea name="description"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    {{-- Product Image (optional) --}}
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Product Image (JPG/PNG, max 2MB)</label>
                        <div class="flex items-center gap-4">
                            @php $signed = $product->image_signed_url ?? null; @endphp
                            <img src="{{ $signed ?: (isset($product->images[0]) ? $product->images[0]->image_url : 'https://flowbite.com/docs/images/carousel/carousel-1.svg') }}" alt="Current Image" class="w-24 h-24 object-cover rounded border"/>
                            <input type="file" name="image" accept="image/jpeg,image/png" class="flex-1 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <label class="inline-flex items-center gap-2 mt-2">
                            <input type="checkbox" name="delete_image" value="1" class="rounded">
                            <span class="text-sm text-gray-700">Remove existing image</span>
                        </label>
                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex w-full gap-5">
                        {{-- Unit of Measurement --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Unit of Measurement</label>
                        <select name="unit_of_measure"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="piece" {{ $product->unit_of_measure == 'piece' ? 'selected' : '' }}>Piece
                            </option>
                            <option value="box" {{ $product->unit_of_measure == 'box' ? 'selected' : '' }}>Box</option>
                            <option value="kg" {{ $product->unit_of_measure == 'kg' ? 'selected' : '' }}>Kilogram
                            </option>
                            <option value="liter" {{ $product->unit_of_measure == 'liter' ? 'selected' : '' }}>Liter
                            </option>
                        </select>
                    </div>

                    {{-- Pricing Type --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Pricing Type</label>
                        <select name="pricing_type" id="pricing-type"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="base" {{ $product->pricing_type == 'base' ? 'selected' : '' }}>Base Pricing
                            </option>
                            <option value="tiered" {{ $product->pricing_type == 'tiered' ? 'selected' : '' }}>Tiered
                                Pricing</option>
                        </select>
                    </div>
                    </div>

                        {{-- Base Pricing --}}
                    <div id="base-pricing" class="flex w-full gap-5 {{ $product->pricing_type == 'tiered' ? 'hidden' : '' }}">
                        <div class="w-2/4 mt-4">
                            <label class="block font-semibold text-gray-700 mb-1">Base Price</label>
                            <input type="number" step="0.01" name="price"
                                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                value="{{ old('price', $product->price) }}">
                        </div>
                        <div class="w-2/4 mt-4">
                            <label class="block font-semibold text-gray-700 mb-1">MOQ</label>
                            <input type="number" name="moq"
                                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                value="{{ old('moq', $product->moq) }}">
                        </div>
                    </div>

                    {{-- Tiered Pricing --}}
                    <div id="tiered-pricing" class="{{ $product->pricing_type == 'base' ? 'hidden' : '' }}">
                        <label class="block font-semibold text-gray-700 mb-2">Pricing Tiers</label>
                        <div id="price-tiers" class="space-y-2">
                            @foreach ($product->prices as $i => $price)
                                <div class="flex gap-2">
                                    <input type="number" name="prices[{{ $i }}][min_qty]"
                                        class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        value="{{ $price->min_qty }}" placeholder="Min Qty" required>
                                    <input type="number" name="prices[{{ $i }}][max_qty]"
                                        class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        value="{{ $price->max_qty }}" placeholder="Max Qty">
                                    <input type="number" step="0.01" name="prices[{{ $i }}][price]"
                                        class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        value="{{ $price->price }}" placeholder="Price" required>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-tier"
                            class="mt-2 bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300">+ Add Tier</button>
                    </div>

                    {{-- Variants (Attributes & Values) --}}
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold mb-2">Variants</h2>
                        <div id="deleted-variants-container"></div>
                        <div id="variants-container" class="space-y-3">
                            @foreach ($product->variants as $vi => $variant)
                                <div class="variant-row border p-3 rounded bg-gray-50" data-variant-id="{{ $variant->id }}">
                                    <input type="hidden" name="existing_variants[{{ $vi }}][id]" value="{{ $variant->id }}">
                                    <div class="flex gap-2 mb-2">
                                        <input type="text" name="existing_variants[{{ $vi }}][sku]"
                                            value="{{ $variant->sku }}" class="sku-input border p-2 rounded flex-1"
                                            readonly>
                                        <input type="number" name="existing_variants[{{ $vi }}][stock]"
                                            value="{{ $variant->stock }}" class="border p-2 rounded w-1/4"
                                            placeholder="Stock">
                                        <input type="number" step="0.01"
                                            name="existing_variants[{{ $vi }}][price_adjustment]"
                                            value="{{ $variant->price_adjustment }}" class="border p-2 rounded w-1/4"
                                            placeholder="Adj. Price">
                                        <button type="button"
                                            class="add-attribute bg-green-500 text-white px-2 rounded">+ Attr</button>
                                        <button type="button"
                                            class="remove-variant bg-red-500 text-white px-2 rounded" data-existing="true">✕</button>
                                    </div>
                                    <div class="attributes-container space-y-2">
                                        @foreach ($variant->attributes as $ai => $attr)
                                            <div class="attr-row flex gap-2">
                                                <select
                                                    name="variants[{{ $vi }}][attributes][{{ $ai }}][attribute_id]"
                                                    class="attribute-select border p-2 rounded" required>
                                                    <option value="">-- Select Attribute --</option>
                                                    @foreach ($attributes as $a)
                                                        <option value="{{ $a->id }}"
                                                            {{ $a->id == $attr->attribute_id ? 'selected' : '' }}
                                                            data-values='@json($a->values)'>{{ $a->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <select
                                                    name="variants[{{ $vi }}][attributes][{{ $ai }}][attribute_value_id]"
                                                    class="attribute-value-select border p-2 rounded" required>
                                                    <option value="">-- Select Value --</option>
                                                    @foreach ($attr->attribute->values as $val)
                                                        <option value="{{ $val->id }}"
                                                            {{ $val->id == $attr->attribute_value_id ? 'selected' : '' }}>
                                                            {{ $val->value }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="remove-attribute text-red-500">✕</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-variant" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">+
                            Add Variant</button>
                    </div>

                    <button type="submit"
                        class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600 mt-6">Update Product</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const allAttributes = @json($attributes);

        // Toggle Pricing
        const pricingType = document.getElementById('pricing-type');
        const baseSection = document.getElementById('base-pricing');
        const tieredSection = document.getElementById('tiered-pricing');

        function toggleSections() {
            baseSection.classList.toggle('hidden', pricingType.value !== 'base');
            tieredSection.classList.toggle('hidden', pricingType.value !== 'tiered');
        }
        pricingType.addEventListener('change', toggleSections);
        toggleSections();

        // Add Tier Logic
        document.getElementById('add-tier').addEventListener('click', function() {
            const container = document.getElementById('price-tiers');
            const index = container.children.length;
            const row = `
        <div class="flex gap-2 mb-2">
            <input type="number" name="prices[${index}][min_qty]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Min Qty" required>
            <input type="number" name="prices[${index}][max_qty]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Max Qty">
            <input type="number" step="0.01" name="prices[${index}][price]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Price" required>
        </div>
    `;
            container.insertAdjacentHTML('beforeend', row);
        });

        // Variant Logic
        const variantsContainer = document.getElementById('variants-container');
        const parentStockInput = document.getElementById('parent-stock-input');
        const parentStockHint  = document.getElementById('parent-stock-hint');

        function updateParentStockState() {
            const hasVariants = variantsContainer.querySelectorAll('.variant-row').length > 0;
            if (parentStockInput) {
                parentStockInput.disabled = hasVariants;
            }
            if (parentStockHint) {
                parentStockHint.classList.toggle('hidden', !hasVariants);
                parentStockHint.classList.toggle('text-amber-600', hasVariants);
                parentStockHint.classList.toggle('text-gray-400', !hasVariants);
            }
        }
        const baseSkuInput = document.querySelector('input[name="sku"]');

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
        <div class="attributes-container space-y-2"></div>
    `;
            variantsContainer.appendChild(row);
            updateSku(row);
        });

        document.addEventListener('click', function(e) {
            // Add attribute
            if (e.target.classList.contains('add-attribute')) {
                const variantRow = e.target.closest('.variant-row');
                const attrContainer = variantRow.querySelector('.attributes-container');
                const variantIndex = Array.from(variantsContainer.children).indexOf(variantRow);
                const attrIndex = attrContainer.children.length;

                let options = '<option value="">-- Select Attribute --</option>';
                allAttributes.forEach(attr => {
                    options +=
                        `<option value="${attr.id}" data-values='${JSON.stringify(attr.values)}'>${attr.name}</option>`;
                });

                const block = document.createElement('div');
                block.className = "attr-row flex gap-2 mb-2";
                block.innerHTML = `
            <select name="variants[${variantIndex}][attributes][${attrIndex}][attribute_id]" class="attribute-select border p-2 rounded" required>
                ${options}
            </select>
            <select name="variants[${variantIndex}][attributes][${attrIndex}][attribute_value_id]" class="attribute-value-select border p-2 rounded" required disabled>
                <option value="">-- Select Value --</option>
            </select>
            <button type="button" class="remove-attribute text-red-500">✕</button>
        `;
                attrContainer.appendChild(block);
            }

            // Remove variant
            if (e.target.classList.contains('remove-variant')) {
                const variantRow = e.target.closest('.variant-row');
                const variantId = variantRow.dataset.variantId;
                const isExisting = e.target.dataset.existing === 'true';
                
                if (isExisting && variantId) {
                    // Add to deleted variants list
                    const deletedContainer = document.getElementById('deleted-variants-container');
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'deleted_variant_ids[]';
                    input.value = variantId;
                    deletedContainer.appendChild(input);
                }
                
                variantRow.remove();
                updateParentStockState();
            }

            // Remove attribute
            if (e.target.classList.contains('remove-attribute')) {
                const variantRow = e.target.closest('.variant-row');
                e.target.closest('.attr-row').remove();
                updateSku(variantRow);
            }
        });

        // Populate Attribute Values & update SKU
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('attribute-select')) {
                const variantRow = e.target.closest('.variant-row');
                const valueSelect = e.target.closest('.attr-row').querySelector('.attribute-value-select');

                const selected = Array.from(variantRow.querySelectorAll('.attribute-select'))
                    .map(s => s.value).filter(v => v !== '');
                if (new Set(selected).size !== selected.length) {
                    alert("This attribute is already used in this variant.");
                    e.target.value = "";
                    valueSelect.innerHTML = '<option value="">-- Select Value --</option>';
                    valueSelect.disabled = true;
                    return;
                }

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

            if (e.target.classList.contains('attribute-value-select')) {
                const variantRow = e.target.closest('.variant-row');
                updateSku(variantRow);
            }

            if (e.target.name === 'sku') {
                document.querySelectorAll('.variant-row').forEach(updateSku);
            }
        });

        // SKU Generator
        function updateSku(variantRow) {
            const base = baseSkuInput.value.toUpperCase().replace(/\s+/g, '');
            let parts = [];
            variantRow.querySelectorAll('.attribute-value-select').forEach(sel => {
                const val = sel.selectedOptions[0]?.textContent || "";
                if (val) parts.push(val.toUpperCase().replace(/\s+/g, ''));
            });
            const finalSku = [base, ...parts].join('-');
            variantRow.querySelector('.sku-input').value = finalSku;
        }

        // Initialize state on load
        document.addEventListener('DOMContentLoaded', updateParentStockState);
        // Also update when clicking Add Variant
        document.getElementById('add-variant').addEventListener('click', () => setTimeout(updateParentStockState, 0));
    </script>
@endsection
