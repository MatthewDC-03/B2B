
@extends('layouts.main')



@section('main-content')
@php $role = strtolower((string) (auth()->user()->role ?? '')); @endphp
@if($role === 'supplier')
<div class="w-full flex">
    <x-supplier-vertical-navbar />
    <div class="flex-1 px-4 md:px-6">
        <div class="max-w-7xl mx-auto py-8">
            <h2 class="text-2xl text-[#1E1E1E] font-bold">Company Profile</h2>
            <div class="flex justify-between items-center my-3">
                <a href="{{ route('supplier.profile.edit') }}" class="text-gray-500 underline rounded">
                    Edit Profile
                </a>
            </div>
            <hr class="text-gray-300" >
            <div class="overflow-hidden w-full sm:rounded-lg mt-3">
                <div class="w-full bg-white shadow-sm rounded-md p-6 relative">
                    {{-- Small detached logo pinned top-right (switch to top-left by moving classes) --}}
                    <div class="absolute top-6 right-6">
                        @if($user->logo_url)
                            <img src="{{ $user->logo_url }}" alt="Company Logo" class="w-24 h-24 rounded-full object-cover border border-gray-200 shadow-sm">
                        @else
                            <div class="w-24 h-24 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-xs text-gray-500">
                                No logo
                            </div>
                        @endif
                    </div>

                    {{-- Main content --}}
                    <div class="space-y-6">
                        <div class="pr-36"> {{-- add right padding so text doesn't sit under the avatar --}}
                            <h3 class="text-xl text-[#1E1E1E] font-semibold">Company Information</h3>
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->companyname }}</p>
                                <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Industry:</strong> {{ $user->industry }}</p>
                                <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Role:</strong> {{ $user->role }}</p>
                                <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Company ID:</strong> {{ $user->company_id }}</p>
                                <p class="text-base border-b border-gray-200 pb-2 md:col-span-2"><strong class="font-medium text-gray-500">Address:</strong> {{ $user->full_address ?? 'Not set' }}</p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-2">Primary Contact</h3>
                            @if($user->primaryContact)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->primaryContact->name }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Job Title:</strong> {{ $user->primaryContact->jobtitle }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Email:</strong> {{ $user->primaryContact->email }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Phone:</strong> {{ $user->primaryContact->phone ?? 'Not provided' }}</p>
                                </div>
                            @else
                                <p class="text-gray-500 text-base">No primary contact information available</p>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-2">Secondary Contact</h3>
                            @if($user->secondaryContact)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->secondaryContact->name }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Job Title:</strong> {{ $user->secondaryContact->jobtitle }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Email:</strong> {{ $user->secondaryContact->email }}</p>
                                    <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Phone:</strong> {{ $user->secondaryContact->phone ?? 'Not provided' }}</p>
                                </div>
                            @else
                                <p class="text-gray-500 text-base">No secondary contact information available</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<x-user-navbar :products="$products" />
<div class="w-full py-6 sm:px-6 pt-24 p-4 lg:px-8 max-lg:pb-24">
    <h2 class="text-2xl text-[#1E1E1E] font-bold">Company Profile</h2>
    <div class="flex justify-between items-center my-3">
        <a href="{{ route('company.profile.edit') }}" class="text-gray-500 underline rounded">
            Edit Profile
        </a>
    </div>
    <hr class="text-gray-300" >
    <div class="overflow-hidden w-full sm:rounded-lg mt-3">
        <div class="w-full bg-white shadow-sm rounded-md p-6 relative">
            {{-- Small detached logo pinned top-right (switch to top-left by moving classes) --}}
            <div class="absolute top-6 right-6">
                @if($user->logo_url)
                    <img src="{{ $user->logo_url }}" alt="Company Logo" class="w-24 h-24 rounded-full object-cover border border-gray-200 shadow-sm">
                @else
                    <div class="w-24 h-24 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-xs text-gray-500">
                        No logo
                    </div>
                @endif
            </div>

            {{-- Main content --}}
            <div class="space-y-6">
                <div class="pr-36"> {{-- add right padding so text doesn't sit under the avatar --}}
                    <h3 class="text-xl text-[#1E1E1E] font-semibold">Company Information</h3>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->companyname }}</p>
                        <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Industry:</strong> {{ $user->industry }}</p>
                        <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Role:</strong> {{ $user->role }}</p>
                        <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Company ID:</strong> {{ $user->company_id }}</p>
                        <p class="text-base border-b border-gray-200 pb-2 md:col-span-2"><strong class="font-medium text-gray-500">Address:</strong> {{ $user->full_address ?? 'Not set' }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Primary Contact</h3>
                    @if($user->primaryContact)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->primaryContact->name }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Job Title:</strong> {{ $user->primaryContact->jobtitle }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Email:</strong> {{ $user->primaryContact->email }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Phone:</strong> {{ $user->primaryContact->phone ?? 'Not provided' }}</p>
                        </div>
                    @else
                        <p class="text-gray-500 text-base">No primary contact information available</p>
                    @endif
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Secondary Contact</h3>
                    @if($user->secondaryContact)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Name:</strong> {{ $user->secondaryContact->name }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Job Title:</strong> {{ $user->secondaryContact->jobtitle }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Email:</strong> {{ $user->secondaryContact->email }}</p>
                            <p class="text-base border-b border-gray-200 pb-2"><strong class="font-medium text-gray-500">Phone:</strong> {{ $user->secondaryContact->phone ?? 'Not provided' }}</p>
                        </div>
                    @else
                        <p class="text-gray-500 text-base">No secondary contact information available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<!-- Mobile Bottom Navigation -->
<x-mobile-bottom-nav :userId="auth()->id()" />
@endif
@endsection
