@props(['reviews', 'id', 'page', 'perPage', 'totalReviews'])

<div class="bg-white rounded-md p-4 flex flex-col gap-5" id="reviews-container">
    <div>
        @if ($reviews->isEmpty())
            <p class="text-gray-500 text-center">No comment</p>
        @else
            @foreach ($reviews as $review)
                <x-comment.review :review="$review" />
            @endforeach
        @endif
    </div>

    @if ($page * $perPage < $totalReviews)
        <form method="GET"
            action="{{ route('products.show', ['id' => auth()->id(), 'product_id' => $id]) }}">
            <input type="hidden" name="page" value="{{ $page + 1 }}">
            <button type="submit"
                class="w-full text-center text-gray-400 text-lg cursor-pointer px-6 py-2 rounded-lg transition">
                Load More
            </button>
        </form>
    @endif
</div>

@if ($page > 1)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('reviews-container');
            if (container) container.scrollIntoView({
                behavior: 'auto',
                block: 'end'
            });
        });
    </script>
@endif