@props(['review'])

<div class="w-full min-h-28 flex flex-row gap-2 justify-between items-start py-2 px-4 border-b-2 border-gray-300" >
    <div class="w-fit h-full flex flex-row items-start justify-center gap-3" >
        <img class="h-20 w-20 rounded-full object-cover" src="https://flowbite.com/docs/images/carousel/carousel-1.svg" alt="Profile">
    <div class="flex flex-col justify-around" >
        <div class="flex flex-col" >
            <h1 class="text-[#1E1E1E] text-xl font-semibold" >{{$review->user->companyname}}</h1>
            <span>star</span>
        </div>
        <p class=" text-gray-500 text-lg break-words " >{{$review->review}}</p>
    </div>
    </div>
    <h1 class="text-sm text-gray-400" >{{ $review->created_at->format('m/d/Y') }}</h1>
</div>