
<div id="vertical-bar" class="hidden absolute right-0 z-20 w-64 h-screen lg:relative lg:inline-block lg:w-fit bg-indigo-500">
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
                        <a href="{{ route('seller.dashboard', ['seller_id' => auth()->id()]) }}" title="Dashboard" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('seller.dashboard') ? 'bg-white text-indigo-500' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('seller.products.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('seller.products.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Clipboard icon (outlined) that follows current text color -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 5.00005C7.01165 5.00082 6.49359 5.01338 6.09202 5.21799C5.71569 5.40973 5.40973 5.71569 5.21799 6.09202C5 6.51984 5 7.07989 5 8.2V17.8C5 18.9201 5 19.4802 5.21799 19.908C5.40973 20.2843 5.71569 20.5903 6.09202 20.782C6.51984 21 7.07989 21 8.2 21H15.8C16.9201 21 17.4802 21 17.908 20.782C18.2843 20.5903 18.5903 20.2843 18.782 19.908C19 19.4802 19 18.9201 19 17.8V8.2C19 7.07989 19 6.51984 18.782 6.09202C18.5903 5.71569 18.2843 5.40973 17.908 5.21799C17.5064 5.01338 16.9884 5.00082 16 5.00005M8 5.00005V7H16V5.00005M8 5.00005V4.70711C8 4.25435 8.17986 3.82014 8.5 3.5C8.82014 3.17986 9.25435 3 9.70711 3H14.2929C14.7456 3 15.1799 3.17986 15.5 3.5C15.8201 3.82014 16 4.25435 16 4.70711V5.00005M12 11H9M15 15H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Manage Products
                        </a>

                        <a href="{{ route('seller.orders.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('seller.orders.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Clipboard icon (outlined) that follows current text color -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 5.00005C7.01165 5.00082 6.49359 5.01338 6.09202 5.21799C5.71569 5.40973 5.40973 5.71569 5.21799 6.09202C5 6.51984 5 7.07989 5 8.2V17.8C5 18.9201 5 19.4802 5.21799 19.908C5.40973 20.2843 5.71569 20.5903 6.09202 20.782C6.51984 21 7.07989 21 8.2 21H15.8C16.9201 21 17.4802 21 17.908 20.782C18.2843 20.5903 18.5903 20.2843 18.782 19.908C19 19.4802 19 18.9201 19 17.8V8.2C19 7.07989 19 6.51984 18.782 6.09202C18.5903 5.71569 18.2843 5.40973 17.908 5.21799C17.5064 5.01338 16.9884 5.00082 16 5.00005M8 5.00005V7H16V5.00005M8 5.00005V4.70711C8 4.25435 8.17986 3.82014 8.5 3.5C8.82014 3.17986 9.25435 3 9.70711 3H14.2929C14.7456 3 15.1799 3.17986 15.5 3.5C15.8201 3.82014 16 4.25435 16 4.70711V5.00005M12 11H9M15 15H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Manage Orders
                        </a>

                        <a href="{{ route('supplier.profile.show') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('supplier.profile.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Building icon -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 21V7a2 2 0 012-2h6V3h2v2h6a2 2 0 012 2v14H3zM7 9h2v2H7V9zm0 4h2v2H7v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Company Profile
                        </a>

                        {{-- [B2B Wallet] Seller Wallet link to wallet index page (non-destructive) --}}
                        <a href="{{ route('wallet.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('wallet.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7h14a2 2 0 012 2v6a2 2 0 01-2 2H3a2 2 0 01-2-2V9a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 11h4v4h-4a2 2 0 01-2-2v0a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Wallet
                        </a>

                        <a href="{{ route('seller.invoices.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('seller.invoices.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Document icon -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 3H15L20 8V21C20 21.5523 19.5523 22 19 22H9C8.44772 22 8 21.5523 8 21V4C8 3.44772 8.44772 3 9 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15 3V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 13H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 17H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Invoices
                        </a>
                        <a href="{{ route('seller.messages.index', ['id' => auth()->id()]) }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('seller.messages.index') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Clipboard icon (outlined) that follows current text color -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 5.00005C7.01165 5.00082 6.49359 5.01338 6.09202 5.21799C5.71569 5.40973 5.40973 5.71569 5.21799 6.09202C5 6.51984 5 7.07989 5 8.2V17.8C5 18.9201 5 19.4802 5.21799 19.908C5.40973 20.2843 5.71569 20.5903 6.09202 20.782C6.51984 21 7.07989 21 8.2 21H15.8C16.9201 21 17.4802 21 17.908 20.782C18.2843 20.5903 18.5903 20.2843 18.782 19.908C19 19.4802 19 18.9201 19 17.8V8.2C19 7.07989 19 6.51984 18.782 6.09202C18.5903 5.71569 18.2843 5.40973 17.908 5.21799C17.5064 5.01338 16.9884 5.00082 16 5.00005M8 5.00005V7H16V5.00005M8 5.00005V4.70711C8 4.25435 8.17986 3.82014 8.5 3.5C8.82014 3.17986 9.25435 3 9.70711 3H14.2929C14.7456 3 15.1799 3.17986 15.5 3.5C15.8201 3.82014 16 4.25435 16 4.70711V5.00005M12 11H9M15 15H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Inbox
                            @if(($supplierUnreadMessages ?? 0) > 0)
                                <span class="ml-auto inline-flex items-center justify-center min-w-5 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-500 text-white">
                                    {{ $supplierUnreadMessages }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('notifications.index', ['id' => auth()->id()]) }}?context=seller" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->is('user/*/notifications') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }} group">
                            <!-- Bell icon -->
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14.857 17.082A3.001 3.001 0 1112 19a3 3 0 012.857-1.918zM18 8a6 6 0 10-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Notifications
                            @if(($supplierUnreadNotifs ?? 0) > 0)
                                <span class="ml-auto inline-flex items-center justify-center min-w-5 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-500 text-white">
                                    {{ $supplierUnreadNotifs }}
                                </span>
                            @endif
                        </a>
                    </nav>

                    <hr class="border-gray-200" />

                    <nav class="flex-1 space-y-2">
                        @php
                            $supplierUnreadNotifs = $supplierUnreadNotifs ?? 0;
                            $supplierUnreadMessages = $supplierUnreadMessages ?? 0;
                        @endphp
                        <a href="{{ route('seller.settings.show', ['id' => auth()->id()]) }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg group {{ request()->routeIs('seller.settings.*') ? 'text-indigo-500 bg-white' : 'text-white hover:text-indigo-500 hover:bg-white/80' }}">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 8a4 4 0 100 8 4 4 0 000-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12a10 10 0 1020 0 10 10 0 10-20 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 text-white hover:text-indigo-500 rounded-lg hover:bg-white/80 group">
                                <svg class="flex-shrink-0 w-5 h-5 mr-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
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

