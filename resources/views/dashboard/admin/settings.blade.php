@extends('layouts.main')
<div class="w-full h-screen bg-[#F1F5F9] flex">
<x-vertical-navbar/>
  <div class="w-full mx-auto p-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Settings</h1>

    <div class="space-y-4">
      <!-- Account & Security Dropdown -->
      <div class="bg-white rounded-lg shadow">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left" data-accordion-toggle="#acc-sec">
          <span class="font-semibold text-gray-800">Account & Security</span>
          <svg class="w-5 h-5 text-gray-500 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="acc-sec" class="hidden border-t">
          <div class="p-4 space-y-3">
            <p class="text-sm text-gray-600">Manage your account details and security settings.</p>
            <a href="{{ route('dashboard.admin.settings.password.form') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium">Change Password</a>
          </div>
        </div>
      </div>

      <!-- Platform Fees Dropdown -->
      <div class="bg-white rounded-lg shadow">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left" data-accordion-toggle="#platform-fees">
          <span class="font-semibold text-gray-800">Platform Fees</span>
          <svg class="w-5 h-5 text-gray-500 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="platform-fees" class="hidden border-t">
          <div class="p-4 space-y-6">
            @if(session('success'))
              <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200">{{ session('success') }}</div>
            @endif
            @if($errors->any())
              <div class="p-3 rounded bg-red-50 text-red-700 border border-red-200">
                <ul class="list-disc list-inside text-sm">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('dashboard.admin.settings.fees.update') }}" class="space-y-6">
              @csrf
              <div>
                <h3 class="font-semibold text-gray-800 mb-2">Buyer Transaction Fee</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="buyer_type" class="w-full border rounded px-3 py-2">
                      <option value="percentage" {{ (old('buyer_type', $buyer_type ?? 'percentage') === 'percentage') ? 'selected' : '' }}>Percentage</option>
                      <option value="flat" {{ (old('buyer_type', $buyer_type ?? 'percentage') === 'flat') ? 'selected' : '' }}>Flat</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Value</label>
                    <input type="number" step="0.0001" min="0" name="buyer_value" value="{{ old('buyer_value', $buyer_value ?? 0) }}" class="w-full border rounded px-3 py-2" />
                  </div>
                  <div class="text-sm text-gray-500">
                    <p>Percentage expects a decimal fraction (e.g., 0.02 for 2%).</p>
                    <p>Flat is in your base currency.</p>
                  </div>
                </div>
              </div>

              <div>
                <h3 class="font-semibold text-gray-800 mb-2">Supplier Transaction Fee</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="supplier_type" class="w-full border rounded px-3 py-2">
                      <option value="percentage" {{ (old('supplier_type', $supplier_type ?? 'percentage') === 'percentage') ? 'selected' : '' }}>Percentage</option>
                      <option value="flat" {{ (old('supplier_type', $supplier_type ?? 'percentage') === 'flat') ? 'selected' : '' }}>Flat</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Value</label>
                    <input type="number" step="0.0001" min="0" name="supplier_value" value="{{ old('supplier_value', $supplier_value ?? 0) }}" class="w-full border rounded px-3 py-2" />
                  </div>
                  <div class="text-sm text-gray-500">
                    <p>Percentage expects a decimal fraction (e.g., 0.02 for 2%).</p>
                    <p>Flat is in your base currency.</p>
                  </div>
                </div>
              </div>

              <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium">Save Fees</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Branding Dropdown -->
      <div class="bg-white rounded-lg shadow">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left" data-accordion-toggle="#branding">
          <span class="font-semibold text-gray-800">Branding</span>
          <svg class="w-5 h-5 text-gray-500 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="branding" class="hidden border-t">
          <div class="p-4 space-y-4">
            @if(session('success'))
              <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200">{{ session('success') }}</div>
            @endif
            @if($errors->any())
              <div class="p-3 rounded bg-red-50 text-red-700 border border-red-200">
                <ul class="list-disc list-inside text-sm">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('dashboard.admin.settings.branding.update') }}" class="space-y-4">
              @csrf
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Site Title</label>
                <input type="text" name="site_title" maxlength="100" value="{{ old('site_title', $site_title ?? 'B2B SYSTEM') }}" class="w-full border rounded px-3 py-2" placeholder="Enter site title" required />
                <p class="text-xs text-gray-500 mt-1">This title appears on the user navbar.</p>
              </div>
              <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium">Save Title</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  // Simple accordion toggle logic
  document.querySelectorAll('[data-accordion-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const targetSel = btn.getAttribute('data-accordion-toggle');
      const target = document.querySelector(targetSel);
      if (!target) return;
      const icon = btn.querySelector('[data-accordion-icon]');
      const isHidden = target.classList.contains('hidden');
      // Close siblings if inside a grouped container
      const parent = btn.closest('.bg-white');
      if (parent) {
        parent.querySelectorAll('[id^="policy-"], #acc-sec, #policies').forEach(el => {
          if (el !== target) el.classList.add('hidden');
        });
        parent.querySelectorAll('[data-accordion-icon]').forEach(ic => ic.classList.remove('rotate-180'));
      }
      target.classList.toggle('hidden');
      if (icon) icon.classList.toggle('rotate-180', isHidden);
    });
  });
</script>
