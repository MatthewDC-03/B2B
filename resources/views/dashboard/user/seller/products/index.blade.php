@extends('layouts.main')

@section('main-content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 space-y-2 md:space-y-0">
        <h1 class="text-2xl font-bold">Manage Products</h1>
        <a href="{{ route('seller.products.create') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded transition">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 text-left text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border font-medium">SKU</th>
                    <th class="p-3 border font-medium">Name</th>
                    <th class="p-3 border font-medium">Price</th>
                    <th class="p-3 border font-medium">Stock</th>
                    <th class="p-3 border font-medium">Units Sold</th>
                    <th class="p-3 border font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border">{{ $product->sku }}</td>
                        <td class="p-3 border">{{ $product->name }}</td>
                        <td class="p-3 border">
                            @if($product->prices && $product->prices->count() > 0)
                                <ul class="list-disc pl-5">
                                    @foreach($product->prices as $price)
                                        <li>
                                            {{ $price->min_qty }} - {{ $price->max_qty ?? '∞' }}: ${{ number_format($price->price, 2) }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p>${{ number_format($product->price, 2) }} <span class="text-gray-500">(Base Price)</span></p>
                            @endif
                        </td>
                        <td class="p-3 border">{{ $product->stock }}</td>
                        <td class="p-3 border">{{ $product->units_sold }}</td>
                        <td class="p-3 border flex space-x-2">
                            <a href="{{ route('seller.products.edit', $product) }}" class="text-blue-500 hover:underline">Edit</a>
                            <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:underline" onclick="return confirm('Delete this product?')">Delete</button>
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
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
