@extends('layouts.main')
<div class=" overflow-hidden h-full flex flex-col lg:flex-row gap-5" >
    <x-vertical-navbar/>
    <x-navbar/>
    <div class=" overflow-hidden h-full flex flex-col lg:flex-row gap-5" >
        @yield('admin-content')
    </div>
</div>
<script>
    let hamburgerBtn = document.getElementById('navbar-humburger-btn')
    let closeHamburgerBtn = document.getElementById('navbar-hamburger-close-btn')
    let sidebar = document.getElementById('vertical-bar')
    let bg = document.getElementById('bg')

    hamburgerBtn.addEventListener('click', function(){
        sidebar.classList.remove('hidden');
        bg.classList.remove('hidden');
    })
        
    closeHamburgerBtn.addEventListener('click', function(){
        sidebar.classList.add('hidden');
        bg.classList.add('hidden');
    })

    window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.reload();
    }
    });
</script>