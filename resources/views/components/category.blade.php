@props(['categories' => collect(), 'userId' => null])

<section class=" w-full h-fit p-5" >
    <h2 class="text-[#1E1E1E] font-semibold text-xl mb-5" >Categories</h2>
    <!-- Mobile horizontal scroll, desktop grid -->
    <ul class="flex md:grid md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-7 gap-5 overflow-x-auto snap-x snap-mandatory">
        @forelse($categories as $category)
            <li class="snap-start w-full h-full">
                <a href="{{ $userId ? route('buyer.categories.show', ['id' => $userId, 'category' => $category->id]) : '#' }}" class="relative py-8 px-12 bg-white shadow-lg rounded-lg w-full h-full flex justify-center items-center flex-col gap-3 text-center">
                    <img class="w-20 h-20" src="{{ asset('svg/product-category.svg') }}" alt="{{ $category->name }}">
                    <span class="text-lg text-[#1E1E1E] font-medium">{{ $category->name }}</span>
                    <span class="text-sm text-gray-400 absolute right-2 bottom-2">Items: {{ $category->products_count ?? ($category->products->count() ?? 0) }}</span>
                </a>
            </li>
        @empty
            <li class="text-gray-500">No categories found.</li>
        @endforelse
    </ul>
</section>