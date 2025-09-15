@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Category</h1>

    <form action="{{ route('dashboard.admin.categories.update', $category) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ $category->name }}"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            >
        </div>

        <div>
            <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea
                name="description"
                id="description"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                rows="4"
            >{{ $category->description }}</textarea>
        </div>

        <div>
            <label for="parent_id" class="block text-gray-700 font-medium mb-2">Parent Category (optional)</label>
            <select
                name="parent_id"
                id="parent_id"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">-- None --</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" @if($category->parent_id == $parent->id) selected @endif>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Update
        </button>
    </form>
</div>
@endsection
