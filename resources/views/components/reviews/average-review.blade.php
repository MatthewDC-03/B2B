@props(['average_rating'])

<div class="flex flex-row gap-2 justify-center items-center ">
    <h1 class="text-base lg:text-lg font-semibold text-[#1E1E1E]">{{ $average_rating }}
    </h1>
    <div class="flex flex-row gap-1">
        @php
            $fullStars = floor($average_rating);
            $halfStar = $average_rating - $fullStars >= 0.5 ? true : false;
        @endphp
        @for ($i = 0; $i < $fullStars; $i++)
            <span class="w-3 h-3 lg:w-5 lg:h-5">
                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                    </g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill="#615fff"
                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                        </path>
                    </g>
                </svg>
            </span>
        @endfor
        @if ($halfStar)
            <span class="w-3 h-3 lg:w-5 lg:h-5">
                <svg fill="#615fff" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32.42 32.42"
                    xml:space="preserve" transform="matrix(-1, 0, 0, 1, 0, 0)" stroke="#615fff">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                    </g>
                    <g id="SVGRepo_iconCarrier">
                        <g>
                            <polygon
                                points="24.982,12.383 12.857,11.152 7.938,0 7.438,1.135 7.438,26.58 7.938,26.289 18.473,32.42 15.897,20.508 ">
                            </polygon>
                        </g>
                    </g>
                </svg>
            </span>
        @endif
        @for ($i = 0; $i < 5 - ceil($average_rating); $i++)
            <span class="w-3 h-3 lg:w-5 lg:h-5">
                <svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64"
                    enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                    </g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill="#615fff"
                            d="M63.893,24.277c-0.238-0.711-0.854-1.229-1.595-1.343l-19.674-3.006L33.809,1.15 C33.479,0.448,32.773,0,31.998,0s-1.48,0.448-1.811,1.15l-8.815,18.778L1.698,22.935c-0.741,0.113-1.356,0.632-1.595,1.343 c-0.238,0.71-0.059,1.494,0.465,2.031l14.294,14.657L11.484,61.67c-0.124,0.756,0.195,1.517,0.822,1.957 c0.344,0.243,0.747,0.366,1.151,0.366c0.332,0,0.666-0.084,0.968-0.25l17.572-9.719l17.572,9.719c0.302,0.166,0.636,0.25,0.968,0.25 c0.404,0,0.808-0.123,1.151-0.366c0.627-0.44,0.946-1.201,0.822-1.957l-3.378-20.704l14.294-14.657 C63.951,25.771,64.131,24.987,63.893,24.277z">
                        </path>
                    </g>
                </svg>
            </span>
        @endfor
    </div>
</div>