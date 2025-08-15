<div class="flex flex-col justify-start h-full" >
    <select
        name="{{ $name }}"
        id="{{ $id ?? $name }}"
        class="form-select text-gray-700 bg-white dark:bg-gray-700 rounded-md border-[.15em] border-colorGray outline-blue-500 w-44 px-4 py-2 text-sm md:py-1 max-sm:px-2 md:w-32 max-sm:w-28">
        <option value="" disabled selected >{{ $placeholder }}</option>
        @foreach($options as $value => $text)
<div class="flex flex-col justify-start w-full h-full">
    <select name="{{ $name }}" id="{{ $id ?? $name }}"
        class=" w-fit form-select text-gray-700 bg-white dark:bg-gray-700 rounded-md border-[.15em] border-colorGray outline-blue-500 px-3 py-1 text-lg"
        required>
        <option value="" disabled selected>{{ $placeholder }}</option>
        @foreach ($options as $value => $text)
            <option class="cursor-pointer" value="{{ $value }}">{{ $text }}</option>
        @endforeach
    </select>
</div>
