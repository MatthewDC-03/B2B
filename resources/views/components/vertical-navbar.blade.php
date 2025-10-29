
<div id="vertical-bar" class="hidden absolute right-0 z-20 w-64 h-full lg:relative lg:inline-block lg:w-fit bg-indigo-500">
    <div class="flex md:w-64 md:flex-col">
        <div class="flex flex-col flex-grow pt-5 overflow-y-auto">

      <div class="lg:hidden w-full flex justify-end px-5">
        <button id="navbar-hamburger-close-btn" data-collapse-toggle="navbar-hamburger" type="button" class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-white rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-hamburger" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-10 h-10" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
            </svg>
            </button>
      </div>
            <div class="flex items-center flex-shrink-0 text-2xl font-bold px-4 text-white">
            <h1>{{ $siteName ?? 'B2B System' }}</h1>
            </div>

            <div class="px-4 mt-6">
                <hr class="border-gray-200" />
            </div>

            <div class="flex flex-col flex-1 px-3 mt-6">
                <div class="space-y-4">
                    <nav class="flex-1 space-y-2">
                        <a href="{{ route('dashboard.admin.page') }}" title="" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{request()->is('dashboard/admin') && !request()->is('dashboard/admin/*') ? 'bg-white text-indigo-500' : 'text-white hover:text-indigo-500 hover:bg-white/80'}} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('dashboard.admin.users.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{request()->routeIs('dashboard.admin.users.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Users & Companies
                        </a>


                        {{-- [B2B Wallet] Admin Wallet dropdown: Top-ups + Transaction History --}}
                        @php
                            $walletActive = request()->routeIs('dashboard.admin.wallet-topups.*') 
                                || request()->routeIs('dashboard.admin.transactions.*')
                                || request()->routeIs('dashboard.admin.adminwallet.*');
                        @endphp
                        <button type="button" id="wallet-menu-toggle" class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg group {{ $walletActive ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }}">
                            <span class="flex items-center">
                                <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 7h14a2 2 0 012 2v6a2 2 0 01-2 2H3a2 2 0 01-2-2V9a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 11h4v4h-4a2 2 0 01-2-2v0a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Wallet
                            </span>
                            <svg class="w-4 h-4 ml-2 transition-transform" id="wallet-menu-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="{{ $walletActive ? 'transform: rotate(180deg);' : '' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="wallet-submenu" class="mt-1 ml-12 space-y-1 {{ $walletActive ? '' : 'hidden' }}">
                            <a href="{{ route('dashboard.admin.wallet-topups.page') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.wallet-topups.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">Top-ups</a>
                            <a href="{{ route('dashboard.admin.transactions.page') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.transactions.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">Transaction History</a>
                            <a href="{{ route('dashboard.admin.adminwallet.index') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.adminwallet.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">Admin Wallet</a>
                        </div>
                    </nav>

                    <hr class="border-gray-200" />

                    <nav class="flex-1 space-y-2">
                        @php
                            $productsActive = request()->routeIs('dashboard.admin.products.*')
                                || request()->routeIs('dashboard.admin.categories.*')
                                || request()->routeIs('dashboard.admin.attributes.*');
                        @endphp
                        <button type="button" id="products-menu-toggle" class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg group {{ $productsActive ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }}">
                            <span class="flex items-center">
                                <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                                Products
                            </span>
                            <svg class="w-4 h-4 ml-2 transition-transform" id="products-menu-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="{{ $productsActive ? 'transform: rotate(180deg);' : '' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="products-submenu" class="mt-1 ml-12 space-y-1 {{ $productsActive ? '' : 'hidden' }}">
                            <a href="{{ route('dashboard.admin.products.index') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.products.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    All Products
                                </span>
                            </a>
                            <a href="{{ route('dashboard.admin.categories.index') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.categories.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    Categories
                                </span>
                            </a>
                            <a href="{{ route('dashboard.admin.attributes.index') }}" class="block px-2 py-2 text-sm rounded {{ request()->routeIs('dashboard.admin.attributes.*') ? 'text-indigo-600 bg-white/90' : 'text-white hover:text-indigo-600 hover:bg-white/80' }}">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                    </svg>
                                    Attributes
                                </span>
                            </a>
                        </div>

                        <a href="{{ route('dashboard.admin.orders.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('dashboard.admin.orders.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Orders
                        </a>

                        <a href="{{ route('dashboard.admin.invoices.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('dashboard.admin.invoices.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                            Invoices
                        </a>
                    </nav>

                    <hr class="border-gray-200" />

                    <nav class="flex-1 space-y-2">
                        <a href="{{ route('dashboard.admin.system-settings.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('dashboard.admin.system-settings.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            System Settings
                        </a>

                        <a href="{{ route('dashboard.admin.audit-logs.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('dashboard.admin.audit-logs.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Audit Logs
                        </a>

                        <a href="{{ route('dashboard.admin.settings.page') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('dashboard.admin.settings.page') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Account Settings
                        </a>

                        <!-- filepath: /c:/Program Files/Herd/B2B/resources/views/components/vertical-navbar.blade.php -->
<form method="POST" action="{{ route('logout.admin') }}">
    @csrf
    <button type="submit" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 text-white hover:text-indigo-500 rounded-lg hover:bg-white/80 group">
        <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
            />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        Log out
    </button>
</form>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col flex-1">
        <main>
            <div class="py-6">
                <div class="px-4 mx-auto max-w-7xl sm:px-6 md:px-8">
                    <!-- ADD YOUR CONTENT HERE -->
                </div>
            </div>
        </main>
    </div>
</div>
<div id="bg" class="hidden h-full w-screen bg-black/50 z-10 fixed" ></div>

@push('scripts')
<script>
    (function(){
        const toggle = document.getElementById('wallet-menu-toggle');
        const submenu = document.getElementById('wallet-submenu');
        const chevron = document.getElementById('wallet-menu-chevron');
        if (toggle && submenu) {
            toggle.addEventListener('click', function(){
                const hidden = submenu.classList.contains('hidden');
                submenu.classList.toggle('hidden');
                if (chevron) chevron.style.transform = hidden ? 'rotate(180deg)' : 'rotate(0deg)';
            });
        }

        // Products dropdown toggle
        const productsToggle = document.getElementById('products-menu-toggle');
        const productsSubmenu = document.getElementById('products-submenu');
        const productsChevron = document.getElementById('products-menu-chevron');
        if (productsToggle && productsSubmenu) {
            productsToggle.addEventListener('click', function(){
                const hidden = productsSubmenu.classList.contains('hidden');
                productsSubmenu.classList.toggle('hidden');
                if (productsChevron) productsChevron.style.transform = hidden ? 'rotate(180deg)' : 'rotate(0deg)';
            });
        }
    })();
</script>
@endpush
