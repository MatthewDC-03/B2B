@extends('layouts.main')

@section('main-content')
<div class="w-full overflow-hidden flex min-h-screen bg-[#F1F5F9]">
    <x-supplier-vertical-navbar />
    <div class="p-4 w-full">
        <div class="container mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-indigo-500">Notifications</h1>

            @include('notifications._list', ['notifications' => $notifications])

            
        </div>
    </div>
</div>
@endsection
