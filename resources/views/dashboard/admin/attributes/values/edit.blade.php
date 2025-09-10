@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Edit Value</h1>
    <form action="{{ route('dashboard.admin.values.update', $value) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Value</label>
            <input type="text" name="value" value="{{ $value->value }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
