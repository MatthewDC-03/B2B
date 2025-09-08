@extends('layouts.main')

@section('main-content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

    <form action="{{ route('seller.products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- SKU --}}
        <div class="mb-4">
            <label class="block font-semibold">SKU</label>
            <input type="text" name="sku" class="w-full border p-2 rounded"
                   value="{{ old('sku', $product->sku) }}">
        </div>

        {{-- Name --}}
        <div class="mb-4">
            <label class="block font-semibold">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded"
                   value="{{ old('name', $product->name) }}">
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="block font-semibold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Stock --}}
        <div class="mb-4">
            <label class="block font-semibold">Stock</label>
            <input type="number" name="stock" class="w-full border p-2 rounded"
                   value="{{ old('stock', $product->stock) }}">
        </div>

        {{-- Unit of Measurement --}}
        <div class="mb-4">
            <label class="block font-semibold">Unit of Measurement</label>
            <select name="unit_of_measure" class="w-full border p-2 rounded">
                <option value="piece" {{ $product->unit_of_measure == 'piece' ? 'selected' : '' }}>Piece</option>
                <option value="box" {{ $product->unit_of_measure == 'box' ? 'selected' : '' }}>Box</option>
                <option value="kg" {{ $product->unit_of_measure == 'kg' ? 'selected' : '' }}>Kilogram</option>
                <option value="liter" {{ $product->unit_of_measure == 'liter' ? 'selected' : '' }}>Liter</option>
            </select>
        </div>

        {{-- Pricing tiers --}}
        <div class="mb-4">
            <label class="block font-semibold">Pricing Tiers</label>

            <div id="price-tiers">
                @foreach($product->prices as $i => $price)
                    <div class="flex gap-2 mb-2">
                        <input type="number" name="prices[{{ $i }}][min_qty]" class="form-control"
                               value="{{ $price->min_qty }}" placeholder="Min Qty" required>
                        <input type="number" name="prices[{{ $i }}][max_qty]" class="form-control"
                               value="{{ $price->max_qty }}" placeholder="Max Qty">
                        <input type="number" step="0.01" name="prices[{{ $i }}][price]" class="form-control"
                               value="{{ $price->price }}" placeholder="Price" required>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-tier" class="btn btn-sm btn-secondary">+ Add Tier</button>
        </div>

        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>

<script>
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
</script>
@endsection
