@props(['data' => 0, 'image' => 'svg/dummy-image.svg', 'placeholder' => "No Placeholder", 'color' => null])

<div class=" shadow rounded-lg w-96 pl-12 pr-6 py-6 text-center flex justify-start gap-6
            {{ $color === 'indigo' ? 'bg-gradient-to-r from-indigo-500 to-indigo-400' : '' }}
            {{ $color === 'yellow' ? 'bg-gradient-to-r from-yellow-400 to-yellow-300' : '' }}
            {{ $color === 'red' ? 'bg-gradient-to-r from-red-400 to-red-300' : '' }}
             
">
        <!-- ICON -->
        <div class="bg-white/30 w-20 h-20 p-4 flex items-center justify-center rounded-full" >
        <img class=" " src="{{ asset($image) }}" alt="">
        </div>
        <!-- NUMERICAL STATISTIC -->
        <div class="flex flex-col items-start justify-center" >
        <p class="text-3xl font-bold text-white text-indigo-600">{{ $data}}</p>
        <h2 class="text-base text-white/80 font-medium">{{$placeholder}}</h2>
        </div>
        
</div>