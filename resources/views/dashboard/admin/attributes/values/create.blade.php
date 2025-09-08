@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Add Value for {{ $attribute->name }}</h1>
    <form action="{{ route('dashboard.admin.attributes.values.store', $attribute) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Value</label>
            <input type="text" name="value" class="form-control" required>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
