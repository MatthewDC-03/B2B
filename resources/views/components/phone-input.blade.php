<div class="flex flex-col w-fit h-fit justify-center items-start">
    <input
        type="tel"
        id="{{ $id ?? 'phone' }}"
        name="{{ $name ?? 'phone_display' }}"
        class="w-fit rounded-md border-[.15em] border-colorGray outline-blue-500 px-3 py-1 text-lg
               focus:border-blue-500 focus:ring focus:ring-blue-200"
        placeholder="{{ $placeholder ?? 'e.g. 912 345 6789' }}"
        value="{{old($name)}}"
        {{ $attributes->except(['class', 'id', 'name', 'placeholder']) }}
    />

    {{-- Hidden input for the clean E.164 number --}}
    <input type="hidden" name="phone" id="full-phone">

    {{-- Phone Error --}}

    <div>
        <span id="phone-error" class="mt-1 text-sm text-red-600 rounded-sm hidden">Invalid phone number</span>
    </div>

</div>
