@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1 class="mb-4">Attributes</h1>

    <a href="{{ route('dashboard.admin.attributes.create') }}" class="btn btn-primary mb-3">+ Add Attribute</a>

    @foreach($attributes as $attribute)
        <div class="card mb-3">
            <div class="card-body">
                <h4>{{ $attribute->name }}</h4>
                <a href="{{ route('dashboard.admin.attributes.edit', $attribute) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('dashboard.admin.attributes.destroy', $attribute) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>

                <h6 class="mt-3">Values</h6>
                <ul>
                    @foreach($attribute->values as $value)
                        <li>
                            {{ $value->value }}
                            <a href="{{ route('dashboard.admin.values.edit', $value) }}" class="text-warning">Edit</a> |
                            <form action="{{ route('dashboard.admin.values.destroy', $value) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-link text-danger p-0">Delete</button>
                            </form>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('dashboard.admin.attributes.values.create', $attribute) }}" class="btn btn-sm btn-success">+ Add Value</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
