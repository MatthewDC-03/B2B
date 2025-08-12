<input
    class="border-[.15rem] rounded-lg border-colorGray text-lg px-3 py-1 outline-blue-500 md:text-base lg:text-lg"
    type="{{ $type }}"
    name="{{ $name }}"
    id="{{ $name }}"
    placeholder="{{ $placeholder }}"
    value="{{ old($name) }}"
    {{ $attributes }}
>