@extends('layouts.main')

@section('main-content')
@php $role = strtolower((string) (auth()->user()->role ?? '')); @endphp
@if($role === 'supplier')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="max-w-7xl mx-auto py-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('supplier.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        {{-- Global Feedback --}}
                        @if(session('success'))
                            <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-3">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if($errors->any())
                            <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">
                                <div class="font-semibold mb-1">There were some problems with your submission:</div>
                                <ul class="list-disc ml-5 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @include('company.profile.partials._form_body')
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('supplier.profile.show') }}" class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded shadow-sm">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<x-user-navbar :products="$products" />
<div class="max-w-7xl mx-auto py-6 pt-24 sm:px-6 lg:px-8 max-lg:pb-24">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <form action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                {{-- Global Feedback --}}
                @if(session('success'))
                    <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">
                        <div class="font-semibold mb-1">There were some problems with your submission:</div>
                        <ul class="list-disc ml-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @include('company.profile.partials._form_body')

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('company.profile.show') }}" class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-4 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded shadow-sm">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mobile Bottom Navigation -->
<x-mobile-bottom-nav :userId="auth()->id()" />
@endif
@endsection

