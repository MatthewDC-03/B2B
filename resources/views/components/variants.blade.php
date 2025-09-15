@props(['label' => 'Attribute', 'values' => []])

<div class="flex flex-col justify-center items-start gap-2">
    <h1 class="text-xl text-[#1E1E1E]">{{ $label }}</h1>
    <ul class="flex flex-wrap gap-3">
        @forelse($values as $val)
            <li>
                <button type="button"
                        class="variant-option px-3 py-1 rounded-full border border-[#ACACAC] text-sm hover:border-indigo-500 hover:text-indigo-600"
                        data-attr="{{ $label }}"
                        data-value="{{ $val }}">
                    {{ $val }}
                </button>
            </li>
        @empty
            <li class="text-gray-400 text-sm">No options</li>
        @endforelse
    </ul>
</div>