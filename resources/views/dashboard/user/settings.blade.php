@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full min-h-screen bg-[#F1F5F9] pt-24 pb-16">
  <div class="max-w-5xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Settings</h1>

    @if (session('status'))
      <div id="settingsToastWrap" class="fixed top-4 right-4 z-50">
        <div class="flex items-center gap-2 px-4 py-3 rounded-md bg-green-600 text-white shadow-lg">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.071 7.071a1 1 0 01-1.414 0L3.293 9.95a1 1 0 011.414-1.414l3.1 3.1 6.364-6.364a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
          <span>{{ session('status') }}</span>
        </div>
      </div>
      <script>
        setTimeout(function(){
          var el = document.getElementById('settingsToastWrap');
          if (el) el.remove();
        }, 5000);
      </script>
    @endif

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
            <a href="{{ route('user.settings.password.form', ['id' => $user->id]) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium">Change Password</a>
          </div>
        </div>
      </div>

      <!-- Key Terms & Policies Dropdown (nested) -->
      <div class="bg-white rounded-lg shadow">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left" data-accordion-toggle="#policies">
          <span class="font-semibold text-gray-800">Key Terms & Policies</span>
          <svg class="w-5 h-5 text-gray-500 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="policies" class="hidden border-t">
          <div class="divide-y">
            <!-- Terms & Conditions -->
            <div class="flex items-center justify-between px-4 py-3">
              <button class="text-left font-medium" data-accordion-toggle="#policy-terms">Terms & Conditions</button>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'terms']) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
            </div>
            <div id="policy-terms" class="hidden px-4 pb-4 text-sm text-gray-600 space-y-2">
              <p>Dummy: Covers how your platform works, responsibilities of buyers/sellers, acceptable use, order process, etc.</p>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'terms']) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">Open full page →</a>
            </div>

            <!-- Privacy Policy -->
            <div class="flex items-center justify-between px-4 py-3">
              <button class="text-left font-medium" data-accordion-toggle="#policy-privacy">Privacy Policy</button>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'privacy']) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
            </div>
            <div id="policy-privacy" class="hidden px-4 pb-4 text-sm text-gray-600 space-y-2">
              <p>Dummy: Explains how you collect, store, and use customer/company data.</p>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'privacy']) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">Open full page →</a>
            </div>

            <!-- Shipping Policy -->
            <div class="flex items-center justify-between px-4 py-3">
              <button class="text-left font-medium" data-accordion-toggle="#policy-shipping">Shipping Policy</button>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'shipping']) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
            </div>
            <div id="policy-shipping" class="hidden px-4 pb-4 text-sm text-gray-600 space-y-2">
              <p>Dummy: Outlines shipping timelines, carriers, international shipping rules, and liability for delays.</p>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'shipping']) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">Open full page →</a>
            </div>

            <!-- Payment Policy -->
            <div class="flex items-center justify-between px-4 py-3">
              <button class="text-left font-medium" data-accordion-toggle="#policy-payment">Payment Policy</button>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'payment']) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
            </div>
            <div id="policy-payment" class="hidden px-4 pb-4 text-sm text-gray-600 space-y-2">
              <p>Dummy: Specifies accepted payment methods (e.g., bank transfer, invoice terms, credit card) and late payment handling.</p>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'payment']) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">Open full page →</a>
            </div>

            <!-- Data Security & Compliance -->
            <div class="flex items-center justify-between px-4 py-3">
              <button class="text-left font-medium" data-accordion-toggle="#policy-security">Data Security & Compliance</button>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'security']) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View</a>
            </div>
            <div id="policy-security" class="hidden px-4 pb-4 text-sm text-gray-600 space-y-2">
              <p>Dummy: Brief note on compliance with GDPR, local data laws, or industry-specific standards.</p>
              <a href="{{ route('user.settings.policies.show', ['id' => $user->id, 'policy' => 'security']) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">Open full page →</a>
            </div>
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
