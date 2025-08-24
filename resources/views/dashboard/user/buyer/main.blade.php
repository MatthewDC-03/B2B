@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full overflow-x-hidden h-fit bg-[#F1F5F9] pt-20 flex flex-col items-center justify-center" >
    <x-slider/>
    <x-category/>
    <x-filter/>
    <x-product-list :products="$products" :user="$user"/>

    <div class="p-6">
        <h1 class="text-2xl font-bold">Welcome, {{ $user->name }} 👋</h1>
        <p class="mt-2 text-gray-600">Email: {{ $user->email }}</p>
        <p class="mt-2 text-gray-600">Company: {{ $user->companyname }}</p>
        <p class="mt-2 text-gray-600">Company: {{ $user->role }}</p>
        
    </div>
    <h1>Welcome Buyer</h1>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sortSelect = document.getElementById('sort');
        const productList = document.getElementById('product-list');
    
        if (!sortSelect || !productList) {
            return;
        }
    
    
        sortSelect.addEventListener('change', function () {
            let sortValue = this.value;
    
            let items = Array.from(productList.querySelectorAll('li'));
           
    
            items.sort((a, b) => {
                let priceA = parseFloat(a.getAttribute('data-price')) || 0;
                let priceB = parseFloat(b.getAttribute('data-price')) || 0;
    
                if (sortValue === 'low') return priceA - priceB;
                if (sortValue === 'high') return priceB - priceA;
                return 0;
            });
    
            // Clear and re-append
            productList.innerHTML = '';
            items.forEach(item => {
                productList.appendChild(item);
            });
        });
    });
    </script>
    