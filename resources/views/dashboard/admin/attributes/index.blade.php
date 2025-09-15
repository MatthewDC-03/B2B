@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Attributes</h1>

    <a href="{{ route('dashboard.admin.attributes.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-6">
        + Add Attribute
    </a>

    <!-- Scrollable container -->
    <div class="h-[500px] overflow-y-auto space-y-4">
        @foreach($attributes as $attribute)
            <div class="bg-white shadow-md rounded p-4">
                <div class="flex justify-between items-center">
                    <h4 class="text-xl font-semibold">{{ $attribute->name }}</h4>
                    <div class="flex space-x-2">
                        <a href="{{ route('dashboard.admin.attributes.edit', $attribute) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-sm">Edit</a>
                        <form action="{{ route('dashboard.admin.attributes.destroy', $attribute) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                        </form>
                    </div>
                </div>

                <h6 class="mt-4 font-medium text-gray-700">Values</h6>
                <ul class="list-disc list-inside mt-2 space-y-1">
                    @foreach($attribute->values as $value)
                        <li class="flex items-center justify-between">
                            <span>{{ $value->value }}</span>
                            <div class="flex space-x-2">
                                <a href="{{ route('dashboard.admin.values.edit', $value) }}" class="text-yellow-500 hover:text-yellow-600 text-sm">Edit</a>
                                <form action="{{ route('dashboard.admin.values.destroy', $value) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-600 text-sm p-0">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('dashboard.admin.attributes.values.create', $attribute) }}" class="inline-block mt-3 bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm">
                    + Add Value
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
