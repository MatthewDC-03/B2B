@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1 class="mb-4">Categories</h1>

    <a href="{{ route('dashboard.admin.categories.create') }}" class="btn btn-primary mb-3">+ Add Category</a>

    <ul>
        @foreach($categories as $category)
            <li>
                <strong>{{ $category->name }}</strong>
                <a href="{{ route('dashboard.admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('dashboard.admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>

                @if($category->children->count())
                    <ul>
                        @foreach($category->children as $child)
                            <li>{{ $child->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection
