@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full overflow-x-hidden h-fit bg-[#F1F5F9] pt-20 flex flex-col items-center justify-center" >
    <x-slider/>
    <x-category/>
    <x-filter/>
    <x-product-list :products="$products"/>

    <div class="p-6">
        <h1 class="text-2xl font-bold">Welcome, {{ $user->name }} 👋</h1>
        <p class="mt-2 text-gray-600">Email: {{ $user->email }}</p>
        <p class="mt-2 text-gray-600">Company: {{ $user->companyname }}</p>
        <p class="mt-2 text-gray-600">Company: {{ $user->role }}</p>
        
    </div>
    <h1>Welcome Buyer</h1>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">
            Logout
        </button>
    </form>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sortSelect = document.getElementById('sort');
        const productList = document.getElementById('product-list');
    
        if (!sortSelect || !productList) {
            console.warn("Sort select or product list not found.");
            return;
        }
    
        console.log("Sort select and product list found:", sortSelect, productList);
    
        sortSelect.addEventListener('change', function () {
            let sortValue = this.value;
            console.log("Selected sort option:", sortValue);
    
            let items = Array.from(productList.querySelectorAll('li'));
            console.log("Products before sorting:", items.map(i => ({
                name: i.querySelector('h3')?.innerText,
                price: i.getAttribute('data-price')
            })));
    
            items.sort((a, b) => {
                let priceA = parseFloat(a.getAttribute('data-price')) || 0;
                let priceB = parseFloat(b.getAttribute('data-price')) || 0;

                console.log(`Comparing: ${priceA} vs ${priceB}`);
    
                if (sortValue === 'low') return priceA - priceB;
                if (sortValue === 'high') return priceB - priceA;
                return 0;
            });
    
            // Clear and re-append
            productList.innerHTML = '';
            items.forEach(item => {
                console.log("Appending item:", item.querySelector('h3')?.innerText);
                productList.appendChild(item);
            });
    
            console.log("Products after sorting:", items.map(i => ({
                name: i.querySelector('h3')?.innerText,
                price: i.getAttribute('data-price')
            })));
        });
    });
    </script>
    