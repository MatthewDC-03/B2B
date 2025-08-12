<div class="flex flex-col w-fit h-fit justify-between items-center">
    <input
        type="tel"
        id="{{ $id ?? 'phone' }}"
        name="{{ $name ?? 'phone_display' }}"
        class="w-full rounded-md border-[.15em] border-colorGray outline-blue-500 px-3 py-2 md:py-1
               focus:border-blue-500 focus:ring focus:ring-blue-200"
        placeholder="{{ $placeholder ?? 'e.g. 912 345 6789' }}"
        required
        {{ $attributes->except(['class', 'id', 'name', 'placeholder']) }}
    />
    <small id="{{ $id ?? 'phone' }}-error" class="text-red-500 mt-1 hidden"></small>
    <small id="{{ $id ?? 'phone' }}-correct" class="text-green-500 mt-1 hidden"></small>
    <input type="hidden" id="{{ $id ?? 'phone' }}_full" name="{{ $hiddenName ?? 'phone' }}">
</div>