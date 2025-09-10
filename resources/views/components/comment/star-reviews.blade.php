@props(['reviews'])
<div class="max-lg:order-first h-fit w-full lg:w-8/12 bg-white rounded-md p-3 flex flex-col gap-5">
    <h1 class="text-2xl text-[#1E1E1E] font-medium">Reviews</h1>
    @php
        $reviews = $reviews;

        // Count reviews per rating (ensure all 1-5 stars exist)
        $ratingCounts = collect([5, 4, 3, 2, 1])->mapWithKeys(function ($star) use ($reviews) {
            $count = $reviews->where('rating', $star)->count();
            return [$star => $count];
        });

        $totalReviews = $reviews->count();

    @endphp
    @foreach ($ratingCounts as $star => $count)
        @php
            $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
        @endphp

        <div class="flex space-x-2  text-gray-500 text-lg flex-col justify-start items-start">
            <!-- Star label with dynamic stars -->
            <span
                class="w-fit h-fit text-gray-500 text-lg text-right flex gap-1 flex-row whitespace-nowrap items-center">
                @for ($i = 1; $i <= $star; $i++)
                    <svg width="15" height="15" viewBox="0 0 64 64" fill="#615fff">
                        <path
                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                        </path>
                    </svg>
                @endfor
                {{ "( $count )" }}
            </span>

            <!-- Percentage bar -->
            <div class="flex w-full">
                <div class="flex-1 bg-gray-200 rounded-full h-4">
                    <div class="bg-indigo-500 h-4 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
        </div>
    @endforeach





</div>