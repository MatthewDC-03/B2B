

<nav class=" fixed z-50 h-fit w-full bg-indigo-500">
    <div class="max-w-screen-xl flex lg:flex-wrap items-center justify-between mx-auto p-2 lg:p-4 lg:px-1">
        {{-- LOGO --}}
      <a href="{{ route('user.show', ['id' => auth()->id()]) }}" class="hidden lg:flex items-center space-x-3 rtl:space-x-reverse">
          @php
              /** @var \App\Services\SettingsService $settings */
              $settings = app(\App\Services\SettingsService::class);
              $siteTitle = $settings->get('site_title', 'B2B SYSTEM');
          @endphp
          <span class="self-center text-2xl font-semibold text-white">{{ $siteTitle }}</span>
      </a>
        {{-- SEARCH INPUT --}}
<form class="w-3/4 lg:w-2/6">
    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
    <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        <input type="search" id="search" class="block outline-0 w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-300 focus:border-indigo-300" placeholder="Search Products, Services" required />
    </div>
</form>


      <!-- Results Container -->
      <div id="search-results"
      class="absolute top-full h-60 overflow-y-scroll overflow-x-hidden left-0 w-full bg-white shadow-lg rounded mt-1 hidden">
  </div>

    <div class=" flex flex-row items-center justify-center lg:gap-5" >

 

        {{-- [Buyer Nav] Wallet link --}}
        <a href="{{ route('wallet.index') }}" class="inline-block">
            <div class="flex flex-row bg-white/20 rounded-xl p-3 px-5 gap-3 items-center justify-center" >
                <span class=" font-semibold text-white tracking-wider " >Wallet</span>
                <span>
                    <svg widtg="25" height="25" viewBox="-1.5 0 33 33" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:sketch="http://www.bohemiancoding.com/sketch/ns" fill="#FFFFFF" stroke="#FFFFFF"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>wallet</title> <desc>Created with Sketch Beta.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" sketch:type="MSPage"> <g id="Icon-Set-Filled" sketch:type="MSLayerGroup" transform="translate(-259.000000, -776.000000)" fill="#FFFFFF"> <path d="M283,799 L289,799 L289,797 L283,797 L283,799 Z M287,787 L259,787 L259,807 C259,808.104 259.896,809 261,809 L287,809 C288.104,809 289,808.104 289,807 L289,801 L282,801 C281.448,801 281,800.553 281,800 L281,796 C281,795.448 281.448,795 282,795 L289,795 L289,789 C289,787.896 288.104,787 287,787 L287,787 Z M287,778 C287,777.447 286.764,777.141 286.25,776.938 C285.854,776.781 285.469,776.875 285,777 L259,785 L287,785 L287,778 L287,778 Z" id="wallet" sketch:type="MSShapeGroup"> </path> </g> </g> </g></svg>
                </span>
            </div>
        </a>

        {{-- NOTIFICATIONS BELL --}}
        <div class="relative">
    <!-- Bell Button -->
    <button id="notificationDropdown"
        class="hidden lg:inline-block p-2 bg-white/20 rounded-full cursor-pointer relative">

        <!-- Bell Icon -->
        <span>
            <svg width="30" height="30" fill="#FFFFFF" viewBox="0 0 24 24"
                 xmlns="http://www.w3.org/2000/svg" stroke="#FFFFFF">
                <path d="M10,20h4a2,2,0,0,1-4,0Zm8-4V10a6,6,0,0,0-5-5.91V3a1,1,0,0,0-2,0V4.09A6,6,0,0,0,6,10v6L4,18H20Z"></path>
            </svg>
        </span>

        <!-- Unread Count Badge -->
        @php
            $unreadCount = \App\Models\UserNotification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count();
        @endphp

        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 inline-flex items-center justify-center 
                         px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Menu -->
    <div id="notificationMenu"
         class="hidden absolute right-0 mt-2 w-80 bg-white border rounded shadow-lg z-50">
        <ul class="max-h-60 overflow-y-auto">
            @php
                $latestNotifications = \App\Models\UserNotification::where('user_id', auth()->id())
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            @forelse ($latestNotifications as $notification)
                @php
                    $user = auth()->user();
                    $role = strtolower((string)($user->role ?? 'buyer'));
                    $targetUrl = route('notifications.index', ['id' => $user->id]);
                    // For order-related notifications, deep link to the order show page
                    if (($notification->type === 'order') && !empty($notification->data['order_id'])) {
                        $orderId = $notification->data['order_id'];
                        if ($role === 'seller') {
                            $targetUrl = route('seller.orders.show', ['order' => $orderId]);
                        } else {
                            $targetUrl = route('buyer.orders.show', ['order' => $orderId]);
                        }
                    } elseif (!empty($notification->data['url'])) {
                        // Optional generic URL in payload
                        $targetUrl = $notification->data['url'];
                    }
                @endphp
                <li class="px-4 py-2 hover:bg-gray-100 {{ $notification->is_read ? '' : 'font-bold' }}">
                    <a href="{{ $targetUrl }}"
                       onclick="return markAndGo('{{ $notification->id }}', '{{ $targetUrl }}')">
                        {{ $notification->message }}
                        <small class="block text-gray-500">
                            {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </a>
                </li>
            @empty
                <li class="px-4 py-2 text-gray-500">No notifications</li>
            @endforelse
        </ul>
        <div class="text-center border-t p-2">
            <a href="{{ route('notifications.index', ['id' => auth()->id()]) }}"
               class="text-blue-500 hover:underline">View all</a>
        </div>
    </div>
</div>
    <!-- MESSAGE -->
<a href="{{ route('buyer.messages.index', ['id' => auth()->id()]) }}" class="hidden lg:inline-block">
          <div class="relative p-2 bg-white/20 rounded-full cursor-pointer">
            <img width="30" height="30" src="{{ asset('svg/message.svg') }}" alt="Cart">
            <span class="absolute hidden justify-center items-center text-xs rounded-full text-white w-6 h-6 -right-1 -top-2 aspect-square bg-red-400" id="total-companies">0</span>
          </div>
        </a>


        {{-- CART --}}
        <a href="{{ route('cart.show', ['id' => auth()->id()]) }}" class="hidden lg:inline-block">
          <div class="relative p-2 bg-white/20 rounded-full cursor-pointer">
            <img width="30" height="30" src="{{ asset('svg/cart.svg') }}" alt="Cart">
            @if(session('cart_badge', false))
              <span class="absolute -top-1 -right-1 h-5 min-w-5 px-1 text-xs leading-5 text-white bg-red-600 rounded-full text-center">{{ session('cart_badge_count', 1) }}</span>
            @endif
          </div>
        </a>

   <div class="relative inline-block" >
     {{-- PROFILE ICON --}}
     <button type="button"

     class="hidden lg:flex border-4 border-white/20 cursor-pointer text-sm rounded-full focus:ring-4 focus:ring-gray-300" id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown" data-dropdown-placement="bottom">
        <span class="sr-only">Open user menu</span>
        @php $authLogo = auth()->user()?->logo_url; @endphp
        <img class="w-10 h-10 rounded-full object-cover object-center" src="{{ $authLogo ?? asset('images/b2b.jpg') }}" alt="user photo">
      </button>

      {{-- DROPDOWN MENU --}}
      <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden hidden">
        @php $role = strtolower((string) (auth()->user()->role ?? '')); @endphp
        <a href="{{ $role === 'supplier' ? route('supplier.profile.show') : ($role === 'buyer' ? route('buyer.profile.show') : route('company.profile.show')) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
        <a href="/settings" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
        <form method="POST" action="{{route('logout')}}">
          @csrf
          <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
            Logout
          </button>
        </form>
      </div>
   </div>




    </div>

    </div>
  </nav>
  <script>
    // Load all products into JS from Laravel
    const products = @json($products);

    const searchInput = document.getElementById('search');
    const resultsBox = document.getElementById('search-results');
    const userId = {{ auth()->id() }};
    const routeTemplate = "{{ url('/user') }}/" + userId + "/products/";
    const totalCompanies = document.getElementById('total-companies')

    // Search box: live filter of products (unrelated to unread logic)
    searchInput.addEventListener('input', function(){
        let query = this.value.toLowerCase();

        resultsBox.innerHTML = '';

        if (query.length < 2) {
            resultsBox.classList.add('hidden');
            return;
        }

        let matches = products.filter(p => p.name.toLowerCase().includes(query));

        if (matches.length === 0) {
            resultsBox.innerHTML = `<p class="p-2 text-gray-500">No Product</p>`;
        } else {
            matches.forEach(product => {
                resultsBox.innerHTML += `
                    <a href="${routeTemplate}${product.id}"
               class="block p-2 hover:bg-gray-100">
               ${product.name} - ₱${product.price}
                </a>
                `;
            });
        }

        resultsBox.classList.remove('hidden');
    });

    /**
     * Fetch all threads (seller conversations) similar to fetchThreadsLeftPane in
     * resources/views/dashboard/user/buyer/messages.blade.php, but instead of rendering
     * individual company cards, we compute aggregate metrics for debugging and validation:
     *  - totalUnread: SUM of unread_count across all companies (seller threads)
     *  - sellersWithUnread: COUNT of companies with unread_count > 0
     * We log these every tick so you can confirm that the navbar badge matches
     * the true database sum in real-time without page refresh.
     */
    async function fetchThreads(){
      try {
        const res = await fetch(`/user/${userId}/messages`, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) {
          console.debug('[NavbarThreads] fetch threads failed status', res.status);
          return;
        }
        const data = await res.json();
        if (!Array.isArray(data)) return;
        // Optional: keep parity with left-pane sort (by last_message_at desc, then created_at)
        data.sort((a,b) => new Date(b.last_message_at || b.created_at) - new Date(a.last_message_at || a.created_at));

        // Sum unread_count for all companies and count companies with unread
        const totalUnread = data.reduce((sum, t) => sum + Number(t.unread_count || 0), 0);
        const sellersWithUnread = data.filter(t => Number(t.unread_count || 0) > 0).length;

        // Log detailed explanation so it's clear what you're seeing
        console.log('[NavbarThreads] companies =', data.length,
                    '| totalUnread (sum of all unread messages) =', totalUnread,
                    '| sellersWithUnread (companies that have unread) =', sellersWithUnread);
        // Toggle the small round total badge visibility
        if (totalCompanies) {
          if (Number(totalUnread) > 0) {
            totalCompanies.textContent = totalUnread > 99 ? '99+' : String(totalUnread);
            totalCompanies.classList.remove('hidden');
            totalCompanies.classList.add('flex');
          } else {
            totalCompanies.classList.remove('flex');
            totalCompanies.classList.add('hidden');
          }
        }

        // Single source of truth: set the navbar badge from this computed total
        setUnread(totalUnread);
      } catch (err) {
        console.debug('[NavbarThreads] error', err);
      }
    }

    // Run the single realtime function immediately, then every 1s
    fetchThreads();
    setInterval(fetchThreads, 1000);

    // Hide results when clicking outside
document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
        resultsBox.classList.add('hidden');
        searchInput.value = ""; // clear the input
    }
});

const userMenuButton = document.getElementById('user-menu-button');
const userDropdown = document.getElementById('user-dropdown');

userMenuButton.addEventListener('click', function (e) {
    e.stopPropagation(); // prevent document click from immediately closing it
    userDropdown.classList.toggle('hidden');
});

// Close dropdown when clicking outside
document.addEventListener('click', function (e) {
    if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
        userDropdown.classList.add('hidden');
    }
});

document.getElementById('notificationDropdown').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('notificationMenu').classList.toggle('hidden');
});

// Mark as read and navigate to the target resource (CTA behavior)
function markAndGo(notificationId, targetUrl) {
    try {
        fetch(`/user/{{ auth()->id() }}/notifications/${notificationId}/read`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'text/html',
            }
        }).catch(() => {/* ignore */});
    } catch (e) { /* ignore */ }
    // Navigate immediately; do not block on the response
    window.location.href = targetUrl;
    return false; // prevent default anchor navigation (we already redirected)
}

</script>
