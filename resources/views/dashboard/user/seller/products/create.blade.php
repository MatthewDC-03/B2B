@extends('layouts.main')

@section('main-content')
    <div class="flex w-full">
        <x-supplier-vertical-navbar />
        <div class="w-full p-6 h-screen ">
            <div class="w-full h-full overflow-y-auto p-6 bg-white shadow rounded">
                <h1 class="text-2xl font-bold mb-6">Add Product</h1>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('seller.products.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                    @csrf

                    {{-- Category --}}
                    <div class="flex w-full gap-5" >
                        <div class="relative w-2/4">
                            <label class="block font-semibold text-gray-700 mb-1">Category</label>
                            <div class="relative">
                                <select name="category_id"
                                    class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500 max-h-60 overflow-y-auto"
                                    required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
    
                        {{-- Base SKU --}}
                        <div class="w-2/4" >
                            <label class="block font-semibold text-gray-700 mb-1">Product SKU (Base)</label>
                            <input type="text" name="sku" id="base-sku"
                                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="flex w-full gap-5" >
                        {{-- Name --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Name</label>
                        <input type="text" name="name"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                    </div>

                    {{-- Stock --}}
                    <div class="w-2/4" >
                        <label class="block font-semibold text-gray-700 mb-1">Stock</label>
                        <input type="number" name="stock"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                    </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Description</label>
                        <textarea name="description"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    {{-- Product Image (optional) --}}
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Product Image (JPG/PNG, max 2MB)</label>
                        <input type="file" name="image" accept="image/jpeg,image/png" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pricing Type --}}
                    <div class="flex w-full gap-5" >
                        <div class="w-2/4" >
                            <label class="block font-semibold text-gray-700 mb-1">Pricing Type</label>
                            <select name="pricing_type" id="pricing_type"
                                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="base"
                                    {{ old('pricing_type', $product->pricing_type ?? 'base') == 'base' ? 'selected' : '' }}>Base
                                    Price</option>
                                <option value="tiered"
                                    {{ old('pricing_type', $product->pricing_type ?? '') == 'tiered' ? 'selected' : '' }}>Tiered
                                    Pricing</option>
                            </select>
                        </div>
    
                        {{-- MOQ --}}
                        <div class="w-2/4" >
                            <label class="block font-semibold text-gray-700 mb-1">Minimum Order Quantity (MOQ)</label>
                            <input type="number" name="moq"
                                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                required min="1">
                        </div>
                    </div>

                    {{-- Base Price --}}
                    <div id="base_price_section">
                        <label class="block font-semibold text-gray-700 mb-1">Base Price</label>
                        <input type="number" step="0.01" name="price"
                            value="{{ old('price', $product->price ?? '') }}"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    {{-- Units of Measurement --}}
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Unit of Measurement</label>
                        <select name="unit_of_measure"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                            <option value="piece">Piece</option>
                            <option value="box">Box</option>
                            <option value="kg">Kilogram</option>
                            <option value="liter">Liter</option>
                        </select>
                    </div>

                    {{-- Tiered Pricing --}}
                    <div id="tiered_price_section" class="hidden">
                        <label class="block font-semibold text-gray-700 mb-2">Tiered Pricing</label>
                        <div id="price-tiers" class="space-y-2">
                            {{-- existing tiers will populate here --}}
                        </div>
                        <button type="button" id="add-tier"
                            class="mt-2 bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300">+ Add Tier</button>
                    </div>

                    {{-- Variants --}}
                    <div id="variants-container" class="mt-4 space-y-3"></div>
                    <button type="button" id="add-variant"
                        class="mt-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        + Add Variant
                    </button>

                    <button type="submit" class="mt-4 bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">Add
                        Product</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const allAttributes = @json($attributes);

        const pricingType = document.getElementById('pricing_type');
        const baseSection = document.getElementById('base_price_section');
        const tieredSection = document.getElementById('tiered_price_section');

        function toggleSections() {
            baseSection.classList.toggle('hidden', pricingType.value !== 'base');
            tieredSection.classList.toggle('hidden', pricingType.value !== 'tiered');
        }
        pricingType.addEventListener('change', toggleSections);
        toggleSections();

        // Add Tier
        document.getElementById('add-tier').addEventListener('click', function() {
            const container = document.getElementById('price-tiers');
            const index = container.children.length;
            const row = `
        <div class="flex gap-2">
            <input type="number" name="prices[${index}][min_qty]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Min Qty" required>
            <input type="number" name="prices[${index}][max_qty]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Max Qty">
            <input type="number" step="0.01" name="prices[${index}][price]" class="w-1/3 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Price" required>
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
            row.className = "variant-row border p-3 rounded bg-gray-50 space-y-2";

            row.innerHTML = `
        <div class="flex gap-2">
            <input type="text" name="variants[${index}][sku]" class="sku-input border p-2 rounded flex-1" placeholder="Auto SKU" readonly>
            <input type="number" name="variants[${index}][stock]" class="border p-2 rounded w-1/4" placeholder="Stock">
            <input type="number" step="0.01" name="variants[${index}][price_adjustment]" class="border p-2 rounded w-1/4" placeholder="Adj. Price">
            <button type="button" class="add-attribute bg-green-500 text-white px-2 rounded hover:bg-green-600">+ Attr</button>
            <button type="button" class="remove-variant bg-red-500 text-white px-2 rounded hover:bg-red-600">✕</button>
        </div>
        <div class="attributes-container space-y-2"></div>
    `;

            variantsContainer.appendChild(row);
            updateSku(row);
        });

        // Attribute selection & SKU update
        document.addEventListener('click', function(e) {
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
                block.className = "attr-row flex gap-2";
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

            if (e.target.classList.contains('remove-variant')) {
                e.target.closest('.variant-row').remove();
            }

            if (e.target.classList.contains('remove-attribute')) {
                const variantRow = e.target.closest('.variant-row');
                e.target.closest('.attr-row').remove();
                updateSku(variantRow);
            }
        });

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

            if (e.target.classList.contains('attribute-value-select') || e.target.id === 'base-sku') {
                document.querySelectorAll('.variant-row').forEach(updateSku);
            }
        });

        function updateSku(variantRow) {
            const base = baseSkuInput.value.toUpperCase().replace(/\s+/g, '');
            let parts = [];
            variantRow.querySelectorAll('.attribute-value-select').forEach(sel => {
                const val = sel.selectedOptions[0]?.textContent || "";
                if (val) parts.push(val.toUpperCase().replace(/\s+/g, ''));
            });
            variantRow.querySelector('.sku-input').value = [base, ...parts].join('-');
        }
    </script>
@endsection
