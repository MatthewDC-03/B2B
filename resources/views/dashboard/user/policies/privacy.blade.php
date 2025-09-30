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
        <p>Dummy: Explains how you collect, store, and use customer/company data.</p>
        <h2>Data We Collect</h2>
        <p>Dummy: Company details, contact information, and transaction history.</p>
        <h2>How We Use Data</h2>
        <p>Dummy: To operate the platform, process orders, provide support, and improve services.</p>
        <h2>Your Rights</h2>
        <p>Dummy: Request access, rectification, or deletion where applicable by law.</p>
      </div>
    </div>
  </div>
</div>
