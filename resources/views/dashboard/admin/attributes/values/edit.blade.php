@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Value</h1>

    <form action="{{ route('dashboard.admin.values.update', $value) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="value" class="block text-gray-700 font-medium mb-2">Value</label>
            <input
                type="text"
                name="value"
                id="value"
                value="{{ $value->value }}"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            >
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update
        </button>
    </form>
</div>
@endsection
