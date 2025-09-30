@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full min-h-screen bg-[#F1F5F9] pt-24 pb-16">
  <div class="max-w-4xl mx-auto px-4">

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-600 mb-4" aria-label="Breadcrumb">
      <ol class="list-reset inline-flex items-center gap-1">
        <li>
          <a href="{{ route('user.settings.show', ['id' => $user->id]) }}" class="text-indigo-600 hover:text-indigo-800">Settings</a>
        </li>
        <li class="text-gray-400">/</li>
        <li class="text-gray-800">{{ $title }}</li>
      </ol>
    </nav>

    <div class="bg-white rounded-lg shadow p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
        <a href="{{ route('user.settings.show', ['id' => $user->id]) }}" class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md">
          Back to Settings
        </a>
      </div>

      <div class="prose max-w-none">
        <p>{{ $content }}</p>

        <!-- Extra dummy details -->
        @if ($policy === 'terms')
          <h2>Acceptable Use</h2>
          <p>Dummy: Users agree not to misuse the platform, including fraud, harassment, or intellectual property violations.</p>
          <h2>Orders and Disputes</h2>
          <p>Dummy: Orders are binding once accepted. Dispute resolution will follow internal review procedures.</p>
        @elseif ($policy === 'privacy')
          <h2>Data We Collect</h2>
          <p>Dummy: Company details, contact information, and transaction history.</p>
          <h2>Your Rights</h2>
          <p>Dummy: You may request access, rectification, or deletion of your personal data where applicable.</p>
        @elseif ($policy === 'shipping')
          <h2>Timelines</h2>
          <p>Dummy: Standard dispatch within 3-7 business days. International shipments may vary.</p>
          <h2>Tracking</h2>
          <p>Dummy: Tracking numbers will be provided when available from carriers.</p>
        @elseif ($policy === 'payment')
          <h2>Accepted Methods</h2>
          <p>Dummy: Bank transfer, invoice terms, and credit card (where enabled).</p>
          <h2>Refunds</h2>
          <p>Dummy: Refunds are processed within 5-10 business days after approval.</p>
        @elseif ($policy === 'security')
          <h2>Controls</h2>
          <p>Dummy: We apply role-based access, encryption in transit, and periodic security reviews.</p>
          <h2>Compliance</h2>
          <p>Dummy: We strive to adhere to GDPR and applicable local data protection regulations.</p>
        @endif
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="history.back()" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-md">Back</button>
        <a href="{{ route('user.settings.show', ['id' => $user->id]) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md">Go to Settings</a>
      </div>
    </div>

  </div>
</div>
