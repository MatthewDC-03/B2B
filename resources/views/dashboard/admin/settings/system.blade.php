@extends('dashboard.admin.admin-main')

@section('admin-content')
<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">System Settings</h1>
            <p class="text-gray-600 mt-1">Configure global platform settings and preferences</p>
        </div>
        <button onclick="saveSettings()" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Save Changes
        </button>
    </div>

    <form id="settingsForm">
        @foreach($settings as $group => $groupSettings)
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $group) }} Settings</h2>
            </div>
            <div class="p-6 space-y-6">
                @foreach($groupSettings as $setting)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                        @if($setting->description)
                            <p class="text-xs text-gray-500 mt-1">{{ $setting->description }}</p>
                        @endif
                    </div>
                    <div class="md:col-span-2">
                        @if($setting->type === 'boolean')
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       name="settings[{{ $setting->key }}]" 
                                       value="true"
                                       {{ $setting->value === 'true' || $setting->value === '1' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                <span class="ms-3 text-sm font-medium text-gray-900">{{ $setting->value === 'true' || $setting->value === '1' ? 'Enabled' : 'Disabled' }}</span>
                            </label>
                        @elseif($setting->type === 'integer')
                            <input type="number" 
                                   name="settings[{{ $setting->key }}]" 
                                   value="{{ $setting->value }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @elseif($setting->type === 'json')
                            <textarea name="settings[{{ $setting->key }}]" 
                                      rows="4"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent font-mono text-sm">{{ is_array($setting->value) ? json_encode($setting->value, JSON_PRETTY_PRINT) : $setting->value }}</textarea>
                        @else
                            <input type="text" 
                                   name="settings[{{ $setting->key }}]" 
                                   value="{{ $setting->value }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </form>

    <!-- {{-- Add New Setting --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Add New Setting</h2>
        <form id="newSettingForm" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Key</label>
                <input type="text" name="key" required
                       placeholder="setting_key"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Value</label>
                <input type="text" name="value"
                       placeholder="setting value"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="string">String</option>
                    <option value="boolean">Boolean</option>
                    <option value="integer">Integer</option>
                    <option value="json">JSON</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Group</label>
                <select name="group" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="general">General</option>
                    <option value="branding">Branding</option>
                    <option value="email">Email</option>
                    <option value="storage">Storage</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    Add Setting
                </button>
            </div>
        </form>
    </div>
</div> -->

@push('scripts')
<script>
function saveSettings() {
    const form = document.getElementById('settingsForm');
    const formData = new FormData(form);
    const settings = [];
    
    for (let [key, value] of formData.entries()) {
        const settingKey = key.replace('settings[', '').replace(']', '');
        settings.push({ key: settingKey, value: value });
    }
    
    fetch('{{ route('dashboard.admin.system-settings.update') }}', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ settings })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Settings saved successfully!');
            location.reload();
        } else {
            alert('Error: ' + d.message);
        }
    })
    .catch(e => {
        alert('An error occurred. Please try again.');
        console.error(e);
    });
}

document.getElementById('newSettingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    fetch('{{ route('dashboard.admin.system-settings.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Setting created successfully!');
            location.reload();
        } else {
            alert('Error: ' + d.message);
        }
    })
    .catch(e => {
        alert('An error occurred. Please try again.');
        console.error(e);
    });
});
</script>
@endpush
@endsection
