@extends('layouts.main')

@section('main-content')
<div class="container">
    <h1>Add Attribute</h1>
    <form action="{{ route('dashboard.admin.attributes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Attribute Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
