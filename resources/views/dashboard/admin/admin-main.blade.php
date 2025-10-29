@extends('layouts.main')

@section('main-content')
<div class="overflow-hidden h-full flex flex-col lg:flex-row gap-5">
    <x-vertical-navbar/>
    <x-navbar/>
    <div class="flex-1 overflow-y-auto p-6 bg-[#F1F5F9]">
        @yield('admin-content')
    </div>
</div>

@push('scripts')
<script>
    let hamburgerBtn = document.getElementById('navbar-humburger-btn')
    let closeHamburgerBtn = document.getElementById('navbar-hamburger-close-btn')
    let sidebar = document.getElementById('vertical-bar')
    let bg = document.getElementById('bg')

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', function(){
            sidebar.classList.remove('hidden');
            bg.classList.remove('hidden');
        })
    }
        
    if (closeHamburgerBtn) {
        closeHamburgerBtn.addEventListener('click', function(){
            sidebar.classList.add('hidden');
            bg.classList.add('hidden');
        })
    }
</script>
@endpush
@endsection