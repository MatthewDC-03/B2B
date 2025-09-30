@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full overflow-x-hidden h-fit bg-[#F1F5F9] pt-20 lg:pt-20 flex flex-col items-center justify-center pb-20" >
    <x-slider :products="$products" :userId="$user->id"/>
    <x-category :categories="$categories" :userId="$user->id" />
    <x-filter/>
    <x-product-list :products="$products" :user="$user"/>

</div>

<!-- Mobile Bottom Navbar -->
<x-mobile-bottom-nav :userId="$user->id" />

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
    