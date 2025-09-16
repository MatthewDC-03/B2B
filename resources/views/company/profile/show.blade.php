
@extends('layouts.main')



@section('main-content')
<x-user-navbar :products="$products" />
<div class="w-full py-6 sm:px-6 pt-24 p-4 lg:px-8 max-lg:pb-24">
    <h2 class="text-2xl text-[#1E1E1E] font-bold">Company Profile</h2>
    <div class="flex justify-between items-center my-3">
        <a href="{{ route('company.profile.edit') }}" class="text-gray-500 underline rounded">
            Edit Profile
        </a>
    </div>
    <hr class="text-gray-300" >
    <div class=" overflow-hidden w-full sm:rounded-lg mt-3">
        <div class="border-b w-full border-gray-200 flex flex-row">

            <div class="flex flex-col lg:flex-row gap-2 w-full h-fit">
                <div class="flex justify-center w-full  lg:w-4/6 p-4 rounded-md shadow-sm bg-white">
                    @if($user->logo_path)
                        <img src="{{ Storage::url($user->logo_path) }}" alt="Company Logo" class="w-full rounded-full">
                    @else
                        <div class="bg-gray-200 h-full text-center flex justify-center items-center aspect-square rounded-full">No logo uploaded</div>
                    @endif
                </div>

                <div class="space-y-4 p-4 w-full h-fit shadow-sm bg-white">
                    <div class="flex flex-col gap-2" >
                        <h3 class="text-xl text-[#1E1E1E] font-semibold mb-5">Company Information</h3>
                        <p class="flex text-lg flex-col border-b-2 border-gray-200" ><strong class=" font-medium text-gray-500" >Name</strong> {{ $user->companyname }}</p>
                        <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Industry:</strong> {{ $user->industry }}</p>
                        <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Role:</strong> {{ $user->role }}</p>
                        <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Company ID:</strong> {{ $user->company_id }}</p>
                        <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Address:</strong> {{ $user->full_address ?? 'Not set' }}</p>
                    </div>

                            <!-- Primary Contact -->
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Primary Contact</h3>
                        @if($user->primaryContact)
                            <div class="mt-2">
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Name:</strong> {{ $user->primaryContact->name }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Job Title:</strong> {{ $user->primaryContact->jobtitle }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Email:</strong> {{ $user->primaryContact->email }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Phone:</strong> {{ $user->primaryContact->phone ?? 'Not provided' }}</p>
                            </div>
                        @else
                            <p class="text-gray-500 flex text-lg flex-col border-b-2 border-gray-200">No primary contact information available</p>
                        @endif
                    </div>



                    <!-- Secondary Contact -->
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Secondary Contact</h3>
                        @if($user->secondaryContact)
                            <div class="mt-2">
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Name:</strong> {{ $user->secondaryContact->name }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Job Title:</strong> {{ $user->secondaryContact->jobtitle }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Email:</strong> {{ $user->secondaryContact->email }}</p>
                                <p class="flex text-lg flex-col border-b-2 border-gray-200"><strong class=" font-medium text-gray-500">Phone:</strong> {{ $user->secondaryContact->phone ?? 'Not provided' }}</p>
                            </div>
                        @else
                            <p class="text-gray-500 flex text-lg flex-col border-b-2 border-gray-200">No secondary contact information available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Mobile Bottom Navigation -->
<x-mobile-bottom-nav :userId="auth()->id()" />
@endsection
