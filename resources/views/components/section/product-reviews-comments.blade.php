@props(['reviews'=>0,'id'=>null,'page','perPage','totalReviews'])

{{-- COMMENT AND REVIEWS --}}
<section class="flex flex-col lg:flex-row gap-2 justify-evenly w-full h-fit">
    <div class="w-full h-full flex flex-col gap-2 pb-24">
        <form id="reviewForm" action="{{ route('product.reviews.store', $id) }}" method="POST"
            class="h-full rounded-md w-full flex p-2 lg:p-6 gap-4 flex-col bg-white">
            @csrf
            <div id="success-message" class="hidden bg-green-100 text-green-800 px-4 py-2 rounded mb-4">

            </div>
            <!-- hidden input to store selected rating for backend -->
            <input type="hidden" required name="rating" value="0" id="ratingInput">

            {{-- COMMENT CONTAINER --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2 lg:gridcols-5 w-full rounded-md justify-evenly">
                <x-comment.starOption :numberOfStars="5" id="rating-5" />
                <x-comment.starOption :numberOfStars="4" id="rating-4" />
                <x-comment.starOption :numberOfStars="3" id="rating-3" />
                <x-comment.starOption :numberOfStars="2" id="rating-2" />
                <x-comment.starOption :numberOfStars="1" id="rating-1" />
            </div>

            {{-- USER COMMENTS --}}
            <x-comment.comment />
            <x-button type="submit" placeholder="Send" />
        </form>

        <x-section.product-page-load-more :reviews="$reviews" :id="$id" :page="$page" :perPage="$perPage"
            :totalReviews="$totalReviews" />
    </div>
    {{-- PRODUCT REVIEWS --}}
    <x-comment.star-reviews :reviews="$reviews" />
</section>
