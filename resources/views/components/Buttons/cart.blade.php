<form class="{{$width}} {{$height}}" action="{{$action}}" method="{{$method}}">
    @csrf
    <button type="submit" class="{{$fontSize}} bg-white w-full h-full font-semibold shadow-sm px-3 py-2 rounded-lg cursor-pointer text-[#1E1E1E]">
       <span class="hidden md:inline-block" > {{$desktopText}}</span>
       <span class="max-sm:inline-block md:hidden" > {{$mobileText}}</span>
    </button>
</form>