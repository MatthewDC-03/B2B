@extends('layouts.main')
@section('main-content')
<div class="flex flex-col items-center justify-center h-screen">
    <h1 class="text-6xl font-bold text-red-500">404</h1>
    <p class="mt-4 text-xl text-gray-600">Oops! Page not found.</p>
    <a href="{{ url('/') }}" class="mt-6 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
        Back to Home
    </a>
</div>
@endsection