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
        <p>Dummy: Outlines shipping timelines, carriers, international shipping rules, and liability for delays.</p>
        <h2>Timelines</h2>
        <p>Dummy: Standard dispatch within 3-7 business days; international shipping may vary.</p>
        <h2>Carriers</h2>
        <p>Dummy: We partner with reputable carriers and provide tracking when available.</p>
        <h2>Liability</h2>
        <p>Dummy: Liability for delays or lost packages is assessed case-by-case with the carrier.</p>
      </div>
    </div>
  </div>
</div>
