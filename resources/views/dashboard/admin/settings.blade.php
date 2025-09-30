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
