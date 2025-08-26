
@extends('layouts.main')



@section('main-content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Company Profile</h2>
                <a href="{{ route('company.profile.edit') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Profile
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex justify-center md:justify-start">
                     @if($user->logo_path)
                        <img src="{{ Storage::url($user->logo_path) }}" alt="Company Logo" class="max-w-xs rounded-lg">
                    @else
                        <div class="bg-gray-200 p-4 rounded-lg">No logo uploaded</div>
                    @endif
                </div>

                <div class="space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold">Company Information</h3>
                        <p><strong>Name:</strong> {{ $user->companyname }}</p>
                        <p><strong>Industry:</strong> {{ $user->industry }}</p>
                        <p><strong>Role:</strong> {{ $user->role }}</p>
                        <p><strong>Company ID:</strong> {{ $user->company_id }}</p>
                        <p><strong>Address:</strong> {{ $user->full_address ?? 'Not set' }}</p>
                    </div>

                            <!-- Primary Contact -->
                    <div>
                        <h3 class="text-lg font-semibold">Primary Contact</h3>
                        @if($user->primaryContact)
                            <div class="mt-2">
                                <p><strong>Name:</strong> {{ $user->primaryContact->name }}</p>
                                <p><strong>Job Title:</strong> {{ $user->primaryContact->jobtitle }}</p>
                                <p><strong>Email:</strong> {{ $user->primaryContact->email }}</p>
                                <p><strong>Phone:</strong> {{ $user->primaryContact->phone ?? 'Not provided' }}</p>
                            </div>
                        @else
                            <p class="text-gray-500">No primary contact information available</p>
                        @endif
                    </div>



                    <!-- Secondary Contact -->
                    <div>
                        <h3 class="text-lg font-semibold">Secondary Contact</h3>
                        @if($user->secondaryContact)
                            <div class="mt-2">
                                <p><strong>Name:</strong> {{ $user->secondaryContact->name }}</p>
                                <p><strong>Job Title:</strong> {{ $user->secondaryContact->jobtitle }}</p>
                                <p><strong>Email:</strong> {{ $user->secondaryContact->email }}</p>
                                <p><strong>Phone:</strong> {{ $user->secondaryContact->phone ?? 'Not provided' }}</p>
                            </div>
                        @else
                            <p class="text-gray-500">No secondary contact information available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
