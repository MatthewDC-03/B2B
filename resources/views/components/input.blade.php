<div class="flex flex-col" >
    <input class="border-[.15rem] rounded-lg border-colorGray text-lg px-3 py-1 outline-blue-500" type="{{ $type }}"
    name="{{ $name }}" id="{{ $name }}" placeholder="{{ $placeholder }}" value="{{ old($name) }}"
    {{ $attributes }}>
    @if ($name !== 'password')


    @error($name)
            <div class="mt-1 text-sm text-red-600" >
                {{$message}}
            </div>
    @enderror

    @else
    <ul class="text-red-500 text-sm mt-1">
        @foreach ($errors->get('password') as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

</div>
