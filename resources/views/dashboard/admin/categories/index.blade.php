@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Categories</h1>

    <a href="{{ route('dashboard.admin.categories.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-6">
        + Add Category
    </a>

    <!-- Scrollable container -->
    <div class="h-[500px] overflow-y-auto">
        <ul class="space-y-4">
            @foreach($categories as $category)
                <li class="bg-white shadow rounded p-4">
                    <div class="flex justify-between items-center">
                        <strong class="text-lg">{{ $category->name }}</strong>
                        <div class="flex space-x-2">
                            <a href="{{ route('dashboard.admin.categories.edit', $category) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-sm">Edit</a>
                            <form action="{{ route('dashboard.admin.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                            </form>
                        </div>
                    </div>

                    @if($category->children->count())
                        <ul class="mt-3 ml-6 list-disc list-inside space-y-1">
                            @foreach($category->children as $child)
                                <li class="text-gray-700">{{ $child->name }}</li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
