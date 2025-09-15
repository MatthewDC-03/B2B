@extends('layouts.main')
<x-user-navbar :products="$products" />

<div class="container mx-auto pt-24">
  <x-text.header placeholder="Browse Categories" />

  <section class="w-full h-fit p-5 flex flex-col">
    <h2 class="text-[#1E1E1E] font-semibold text-xl mb-5">Categories</h2>
    <ul id="categories-scroll" class="flex gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth">
      @forelse($categories as $cat)
        <li class="snap-start flex-none w-[250px]">
          <a href="{{ route('buyer.categories.show', ['id' => auth()->id(), 'category' => $cat->id]) }}" class="relative w-full h-full justify-center items-center py-8 px-12 bg-white shadow-lg rounded-lg w-fit h-fit flex flex-col gap-3 text-center">
            <img class="w-20 h-20" src="{{ asset('svg/product-category.svg') }}" alt="{{ $cat->name }}">
            <span class="text-lg text-[#1E1E1E] font-medium">{{ $cat->name }}</span>
            <span class="text-sm text-gray-400 absolute right-2 bottom-2">Items: {{ $cat->products_count ?? 0 }}</span>
          </a>
        </li>
      @empty
        <li class="text-gray-500">No categories found.</li>
      @endforelse
    </ul>
  </section>

  @isset($productsForCategory)
    <section class="w-full h-fit p-5">
      <div class="flex items-center justify-between mb-5">
        <h2 class="text-[#1E1E1E] font-semibold text-xl">Products in {{ $category->name }}</h2>
      </div>
      @if($productsForCategory->isEmpty())
        <p class="text-gray-500">No products in this category.</p>
      @else
        <x-product-list :products="$productsForCategory" :user="$user" :categoryId="$category->id" />
      @endif
    </section>
  @endisset
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const scroller = document.getElementById('categories-scroll');
    if (!scroller) return;
    scroller.addEventListener('wheel', function(e) {
      // If user scrolls vertically, move horizontally instead
      if (e.deltaY !== 0) {
        e.preventDefault();
        const speed = 5; // increase for faster horizontal scroll
        scroller.scrollBy({ left: e.deltaY * speed, behavior: 'smooth' });
      }
    }, { passive: false });
  });
</script>

<style>
  /* Hide scrollbar but keep scroll functionality */
  #categories-scroll {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
  }
  #categories-scroll::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
  }
  /* Optional: prevent vertical scroll bounce within the horizontal list */
  #categories-scroll {
    overscroll-behavior-x: contain;
  }
</style>
