@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Manage Products</h1>
        <a href="{{ route('seller.products.create') }}" class="bg-indigo-500 text-white px-4 py-2 rounded">+ Add Product</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border">SKU</th>
                <th class="p-3 border">Name</th>
                <th class="p-3 border">Price</th>
                <th class="p-3 border">Stock</th>
                <th class="p-3 border">Units Sold</th>
                <th class="p-3 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td class="p-3 border">{{ $product->sku }}</td>
                <td class="p-3 border">{{ $product->name }}</td>
               <td class="p-3 border">
                    @if($product->prices && $product->prices->count() > 0)
                        <ul class="list-disc pl-5">
                            @foreach($product->prices as $price)
                                <li>
                                    {{ $price->min_qty }} - {{ $price->max_qty ?? '∞' }}
                                    : ${{ number_format($price->price, 2) }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>${{ number_format($product->price, 2) }} <span class="text-gray-500">(Base Price)</span></p>
                    @endif
                </td>
                <td class="p-3 border">{{ $product->stock }}</td>
                <td class="p-3 border">{{ $product->units_sold }}</td>
                <td class="p-3 border">
                    <a href="{{ route('seller.products.edit', $product) }}" class="text-blue-500">Edit</a>
                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-3 text-center text-gray-500">No products yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
