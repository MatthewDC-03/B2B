@extends('layouts.main')

@section('main-content')
<x-user-navbar :products="$products" />
<div class="max-w-7xl mx-auto py-6 pt-24 sm:px-6 lg:px-8 max-lg:pb-24">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <form action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="text-lg font-semibold mb-4">Company Logo</h3>
                    @if($user->logo_path)
                        <div class="mb-4">
                            <img src="{{ Storage::url($user->logo_path) }}" alt="Current Logo" class="max-w-xs rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                    @error('logo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Copy Information --}}

       <div class="mt-4">
    <label for="companyname" class="block text-sm font-medium text-gray-700">
        Company Name
    </label>
    <input type="text"
        id="companyname"
        name="companyname"
        value="{{ old('companyname', $user->companyname) }}"
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    @error('companyname')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</div>


<div class="mt-4">
    <label for="industry" class="block text-sm font-medium text-gray-700">
        Industry
    </label>
    <select id="industry" name="industry"
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
        <option value="">-- Select Industry --</option>
        @foreach([
            'Manufacturing',
            'Technology',
            'Retail',
            'Wholesale',
            'Construction',
            'Healthcare',
            'Agriculture',
            'Transportation',
            'Food and Beverage',
            'Energy',
            'Financial Services',
            'Consulting',
            'Real Estate',
            'Telecommunications',
            'Other'
        ] as $industry)
            <option value="{{ $industry }}"
                {{ old('industry', $user->industry) === $industry ? 'selected' : '' }}>
                {{ $industry }}
            </option>
        @endforeach
    </select>
    @error('industry')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</div>

{{-- Other Industry (only visible if "Other" is chosen) --}}
<div class="mt-4" id="otherIndustryField" style="display: none;">
    <label for="other_industry" class="block text-sm font-medium text-gray-700">
        Please specify
    </label>
    <input type="text"
        id="other_industry"
        name="other_industry"
        value="{{ old('other_industry', $user->other_industry) }}"
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    @error('other_industry')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</div>
        {{-- Company Address --}}
                <div class="mt-4">
    <label for="country_id" class="block text-sm font-medium text-gray-700">
        {{ __('Country') }}
    </label>
    <select id="country_id" name="country_id" class="block mt-1 w-full">
        <option value="">Select Country</option>
        @foreach($countries as $country)
            <option value="{{ $country->id }}" {{ old('country_id', $user->country_id) == $country->id ? 'selected' : '' }}>
                {{ $country->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mt-4">
    <label for="state_id" class="block text-sm font-medium text-gray-700">
        {{ __('State') }}
    </label>
    <select id="state_id" name="state_id" class="block mt-1 w-full">
        <option value="">Select State</option>
        @foreach($states ?? [] as $state)
            <option value="{{ $state->id }}" {{ old('state_id', $user->state_id) == $state->id ? 'selected' : '' }}>
                {{ $state->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mt-4">
    <label for="city_id" class="block text-sm font-medium text-gray-700">
        {{ __('City') }}
    </label>
    <select id="city_id" name="city_id" class="block mt-1 w-full">
        <option value="">Select City</option>
        @foreach($cities ?? [] as $city)
            <option value="{{ $city->id }}" {{ old('city_id', $user->city_id) == $city->id ? 'selected' : '' }}>
                {{ $city->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mt-4">
       <label for="street_address" class="block text-sm font-medium text-gray-700">{{ __('Street Address') }}
</label>
<input
    id="street_address"
    type="text"
    name="street_address"
    value="{{ old('street_address', $user->street_address) }}"
    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
/></div>

<div class="mt-4">
       <label for="postal_code" class="block text-sm font-medium text-gray-700">{{ __('Postal Code') }}
</label>
    <input
        id="postal_code"
        type="text"
        name="postal_code"
        value="{{ old('postal_code', $user->postal_code) }}"
        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
    />
</div>

      <!-- Primary Contact -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Primary Contact</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="primary_contact[name]"
                            value="{{ old('primary_contact.name', $user->primaryContact?->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('primary_contact.name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Title</label>
                        <input type="text" name="primary_contact[jobtitle]"
                            value="{{ old('primary_contact.jobtitle', $user->primaryContact?->jobtitle) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('primary_contact.jobtitle')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="primary_contact[email]"
                            value="{{ old('primary_contact.email', $user->primaryContact?->email) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('primary_contact.email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="primary_contact[phone]"
                            value="{{ old('primary_contact.phone', $user->primaryContact?->phone) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('primary_contact.phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div> --}}

                            <x-phone-input
                                id="phone"
                                name="primary_contact[phone]"
                                hiddenName="phone"
                                placeholder="e.g. 912 345 6789"
                                rightErrorIcon="wrong"
                                rightCorrectIcon="correct"
                                correctName="phoneCorrect"
                                wrongName="phoneWrong"
                            />
                </div>
            </div>
             `
                <!-- Secondary Contact -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Secondary Contact</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="secondary_contact[name]"
                            value="{{ old('secondary_contact.name', $user->secondaryContact?->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('secondary_contact.name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Title</label>
                        <input type="text" name="secondary_contact[jobtitle]"
                            value="{{ old('secondary_contact.jobtitle', $user->secondaryContact?->jobtitle) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('secondary_contact.jobtitle')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="secondary_contact[email]"
                            value="{{ old('secondary_contact.email', $user->secondaryContact?->email) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('secondary_contact.email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="secondary_contact[phone]"
                            value="{{ old('secondary_contact.phone', $user->secondaryContact?->phone) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('secondary_contact.phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div> --}}


                            <x-phone-input
                                id="phone"
                                name="secondary_contact[phone]"
                                hiddenName="phone"
                                placeholder="e.g. 912 345 6789"
                                rightErrorIcon="wrong"
                                rightCorrectIcon="correct"
                                correctName="phoneCorrect"
                                wrongName="phoneWrong"
                            />
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const industrySelect = document.getElementById("industry");
        const otherIndustryField = document.getElementById("otherIndustryField");

        function toggleOtherIndustry() {
            otherIndustryField.style.display = industrySelect.value === "Other" ? "block" : "none";
        }

        toggleOtherIndustry(); // run on load
        industrySelect.addEventListener("change", toggleOtherIndustry);
    });
</script>
@endpush
<!-- Mobile Bottom Navigation -->
<x-mobile-bottom-nav :userId="auth()->id()" />
@endsection

