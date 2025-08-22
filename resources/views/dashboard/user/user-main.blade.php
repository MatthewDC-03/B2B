@extends('layouts.main')

<div class="h-full bg-[#F1F5F9]" >
    <x-slider/>

    <div class="p-6">
        <h1 class="text-2xl font-bold">Welcome, {{ $user->name }} 👋</h1>
        <p class="mt-2 text-gray-600">Email: {{ $user->email }}</p>
        <p class="mt-2 text-gray-600">Company: {{ $user->companyname }}</p>
    </div>
    
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">
            Logout
        </button>
    </form>

</div>