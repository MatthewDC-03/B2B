<div class="flex flex-col w-full h-fit justify-center items-start lg:w-fit">
    <div class="relative w-full">
        <input
        type="tel"
        id="{{ $id ?? 'phone' }}"
        name="{{ $name ?? 'phone_display' }}"
        class="@error($name) border-red-400 @else border-gray-300/60 @enderror lg:w-fit w-full rounded-full border bg-transparent py-3 pl-10 pr-12 text-dark text-gray-500/80 placeholder-gray-500/80 outline-hidden"
        placeholder="{{ $placeholder ?? 'e.g. 912 345 6789' }}"
        value="{{old($name)}}"
        {{ $attributes->except(['class', 'id', 'name', 'placeholder']) }}
    />

    <x-icon name="{{ $rightErrorIcon }}" errorName="{{ $name }}" correctName="" wrongName="{{$wrongName}}"/>
    <x-icon name="{{ $rightCorrectIcon }}" errorName="" correctName="{{$correctName}}" wrongName="" />

    {{-- Hidden input for the clean E.164 number --}}
    <input type="hidden" name="phone" id="full-phone">

    {{-- Phone Error --}}

    <div>
        <span id="phone-error" class="mt-1 text-sm text-red-600 rounded-sm hidden">Invalid phone number</span>
    </div>
    </div>

</div>
