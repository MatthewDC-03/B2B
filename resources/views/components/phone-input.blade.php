<div class="flex flex-col w-fit h-fit justify-center items-center lg:flex-row lg:gap-3">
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

    {{-- Hidden input for the clean E.164 number --}}
    <input type="hidden" name="phone" id="full-phone">

    {{-- Phone Error --}}
    <div>
        <span id="phone-error" class="mt-1 text-sm text-red-800 bg-red-300 p-2 rounded-sm hidden">Invalid phone number</span>
    </div>
</div>