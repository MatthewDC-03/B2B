@props(['products', 'user', 'categoryId' => null])

<div class="w-full" >
    <ul id="product-list" class=" w-full h-fit md:p-5 p-1 grid max-[375px]:grid-cols-1 grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-1 md:gap-3" >
        @foreach($products->take(4) as $product)
        <x-product-card :product="$product" :userId="$user->id" />
        @endforeach
    </ul>
    <div>
        @if($products->count() > 4)
        <div class="flex justify-center my-6">
            <button id="load-more" 
                    data-page="2" 
                    @if($categoryId) data-category-id="{{ $categoryId }}" @endif
                    class="bg-indigo-500 text-white px-6 py-2 rounded-lg hover:bg-indigo-600 transition">
                Load More
            </button>
        </div>
        @endif

        @if($products->isEmpty())
        <div class="flex justify-center my-6">
            <h1 class="text-md lg:text-xl text-gray-400/70" >No items available at the moment.</h1>
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const loadMoreBtn = document.getElementById('load-more');
    const productList = document.getElementById('product-list');

    loadMoreBtn.addEventListener('click', function () {
        const page = this.dataset.page;
        const userId = @json(auth()->id());
        const categoryId = this.dataset.categoryId || '';

        loadMoreBtn.disabled = true; // Prevent double click
        loadMoreBtn.textContent = 'Loading...';

        const url = new URL(`/user/${userId}/products/load-more`, window.location.origin);
        url.searchParams.set('page', page);
        if (categoryId) url.searchParams.set('category_id', categoryId);

        fetch(url.toString())
            .then(response => response.json())
            .then(data => {
                if (data.html.trim()) {
                    productList.insertAdjacentHTML('beforeend', data.html);
                }

                if (data.nextPage) {
                    this.dataset.page = data.nextPage;
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.textContent = 'Load More';
                } else {
                    this.remove(); // Remove button if no more products
                }
            })
            .catch(error => {
                loadMoreBtn.disabled = false;
                loadMoreBtn.textContent = 'Load More';
            });
    });
});
    </script>
    