<div id="{{ $id }}"
     class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full">
        <h2 class="text-xl font-bold mb-4">{{ $title }}</h2>
        <p>{!! $slot !!}</p>
        <button id="closeModal"
            class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded">
            Close
        </button>
    </div>
</div>
