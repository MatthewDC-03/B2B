<div id="buyer-vertical-bar" class="hidden absolute right-0 z-20 w-64 h-screen lg:h-full lg:relative lg:inline-block lg:w-fit bg-white rounded-md shadow-lg">
    <div class="flex md:w-64 md:flex-col">
        <div class="flex flex-col flex-grow pt-5 overflow-y-auto">
            <div class="lg:hidden w-full flex justify-end px-5">
                <button id="buyer-navbar-close-btn" type="button" class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-white rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <span class="sr-only">Close menu</span>
                    <svg class="w-10 h-10" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                    </svg>
                </button>
            </div>

            <div class="flex items-center flex-shrink-0 text-2xl font-bold px-4 text-[#1E1E1E]">
                <h1>{{ $siteName ?? 'Buyer' }}</h1>
            </div>

            <div class="px-4 mt-6">
                <hr class="border-[#1E1E1E]" />
            </div>

            <div class="flex flex-col flex-1 px-3 mt-6">
                <div class="space-y-4">
                    <nav class="flex-1 space-y-2">
                        <a href="{{ route('buyer.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('buyer.dashboard') ? 'bg-gray-500/20 text-gray-600' : 'text-gray-400 hover:text-gray-500 hover:bg-gray-400/10' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('buyer.messages.index', ['id' => auth()->id()]) }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('buyer.messages.*') ? 'bg-gray-500/20 text-gray-600' : 'text-gray-400 hover:text-gray-500 hover:bg-gray-400/10' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-6 4h10m2 0a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2h14z" />
                            </svg>
                            Messages
                        </a>

                        <a href="{{ route('buyer.orders.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('buyer.orders.*') ? 'bg-gray-500/20 text-gray-600' : 'text-gray-400 hover:text-gray-500 hover:bg-gray-400/10' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            Orders
                        </a>

                        <a href="{{ route('buyer.invoices.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('buyer.invoices.*') ? 'bg-gray-500/20 text-gray-600' : 'text-gray-400 hover:text-gray-500 hover:bg-gray-400/10' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 3H15L20 8V21C20 21.5523 19.5523 22 19 22H9C8.44772 22 8 21.5523 8 21V4C8 3.44772 8.44772 3 9 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15 3V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 13H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 17H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Invoices
                        </a>

                        <a href="{{ route('wallet.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-lg {{ request()->routeIs('wallet.*') ? 'bg-gray-500/20 text-gray-600' : 'text-gray-400 hover:text-gray-500 hover:bg-gray-400/10' }} group">
                            <svg class="flex-shrink-0 w-5 h-5 mr-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7h14a2 2 0 012 2v6a2 2 0 01-2 2H3a2 2 0 01-2-2V9a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 11h4v4h-4a2 2 0 01-2-2v0a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Wallet
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
