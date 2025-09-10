@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Add Product</h1>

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
        <div class="mb-3">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control" required>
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

        {{-- Pricing tiers --}}
        <div class="mb-3">
            <label class="block">Pricing Tiers (MOQ & Price)</label>

            <div id="price-tiers">
                <div class="flex gap-2 mb-2">
                    <input type="number" name="prices[0][min_qty]" class="form-control" placeholder="Min Qty" required>
                    <input type="number" name="prices[0][max_qty]" class="form-control" placeholder="Max Qty">
                    <input type="number" step="0.01" name="prices[0][price]" class="form-control" placeholder="Price" required>
                </div>
            </div>

            <button type="button" id="add-tier" class="btn btn-sm btn-secondary">+ Add Tier</button>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

{{-- Simple JS to add more tiers --}}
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
