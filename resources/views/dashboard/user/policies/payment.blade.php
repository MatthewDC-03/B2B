@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full min-h-screen bg-[#F1F5F9] pt-24 pb-16">
  <div class="max-w-4xl mx-auto px-4">
    <nav class="text-sm text-gray-600 mb-4" aria-label="Breadcrumb">
      <ol class="inline-flex items-center gap-1">
        <li><a href="{{ route('user.settings.show', ['id' => $user->id]) }}" class="text-indigo-600 hover:text-indigo-800">Settings</a></li>
        <li class="text-gray-400">/</li>
        <li class="text-gray-800">{{ $title }}</li>
      </ol>
    </nav>

    <div class="bg-white rounded-lg shadow p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
        <div class="flex gap-2">
          <button type="button" onclick="history.back()" class="px-3 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-md">Back</button>
        </div>
      </div>
      <div class="prose max-w-none">
        <p>Dummy: Specifies accepted payment methods (e.g., bank transfer, invoice terms, credit card) and late payment handling.</p>
        <h2>Accepted Methods</h2>
        <p>Dummy: Bank transfer, invoice terms, and credit card (where enabled).</p>
        <h2>Late Payment</h2>
        <p>Dummy: Late payments may incur fees per the invoice terms.</p>
      </div>
    </div>
  </div>
</div>
