@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Edit Attribute</h1>
    <form action="{{ route('dashboard.admin.attributes.update', $attribute) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Attribute Name</label>
            <input type="text" name="name" value="{{ $attribute->name }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
