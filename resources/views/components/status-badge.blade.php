@props(['status'])
@php
  $map = [
    'pending' => 'bg-gray-100 text-gray-800',
    'approved' => 'bg-blue-100 text-blue-800',
    'confirmed' => 'bg-blue-100 text-blue-800', // legacy alias
    'rejected' => 'bg-red-100 text-red-800',
    'shipped' => 'bg-orange-100 text-orange-800',
    'completed' => 'bg-green-100 text-green-800',
    'cancelled' => 'bg-gray-200 text-gray-800',
    // Invoices
    'unpaid' => 'bg-yellow-100 text-yellow-800',
    'paid' => 'bg-green-100 text-green-800',
    'void' => 'bg-gray-200 text-gray-700',
  ];
  $class = $map[strtolower((string)$status)] ?? 'bg-gray-100 text-gray-800';
@endphp
<span {{ $attributes->merge(['class' => "px-3 py-1 inline-flex text-xs font-medium rounded-full $class"]) }}>
  {{ ucfirst($status) }}
</span>
