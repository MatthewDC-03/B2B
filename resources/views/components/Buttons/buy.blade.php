<form class="{{$width}} {{$height}}" action="{{$action}}" method="{{$method}}">
    @csrf
    <button type="submit" class=" {{$fontSize}} bg-indigo-500 w-full h-full font-semibold px-3 py-2 rounded-lg cursor-pointer text-white">
        <span class="max-sm:inline-block md:hidden lg:inline-block xl:hidden" >{{$mobileText}}</span>
        <span class="hidden md:inline-block lg:hidden xl:inline-block" >{{$desktopText}}</span>
    </button>
</form>