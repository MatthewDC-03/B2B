@props(['userId' => null])

<!-- Mobile Bottom Navbar -->
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 shadow-[0_-2px_10px_rgba(0,0,0,0.06)]">
  <ul class="flex items-center justify-around py-2">
    <!-- Home (selected) -->
    <li>
      @php($isHome = request()->routeIs('user.show'))
      <a href="{{ $userId ? route('user.show', ['id' => $userId]) : '#' }}" class="relative flex flex-col items-center justify-center">
        <!-- Home icon: filled on home route, outlined otherwise -->
        @if($isHome)
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-7 w-7 text-indigo-500" fill="currentColor" stroke="none">
            <path d="M11.47 3.84a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 1-1.06 1.06l-.66-.66v6.62c0 .62-.5 1.12-1.12 1.12h-3.75a.75.75 0 0 1-.75-.75v-3.75a1.5 1.5 0 0 0-3 0v3.75c0 .41-.34.75-.75.75H6.53c-.62 0-1.12-.5-1.12-1.12v-6.62l-.66.66a.75.75 0 1 1-1.06-1.06l8.69-8.69Z"/>
          </svg>
        @else
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="#4a5565" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.69-8.69a1.125 1.125 0 0 1 1.59 0L21.75 12M4.5 9.75V20.25c0 .621.504 1.125 1.125 1.125H9.75V16.5c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
          </svg>
        @endif
        <span class="text-xs mt-1 {{ $isHome ? 'font-semibold text-indigo-500' : 'font-medium text-gray-600 ' }}">Home</span>
      </a>
    </li>
    <!-- Cart (2nd) -->
    <li>
      @php($isCart = request()->routeIs('cart.show'))
      <a href="{{ $userId ? route('cart.show', ['id' => $userId]) : '#' }}" class="relative flex flex-col items-center justify-center">
        <!-- Cart icon: outline when inactive, filled indigo-500 when active -->
        @if($isCart)
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 512 512"><circle cx="176" cy="416" r="32" fill="#615fff"/><circle cx="400" cy="416" r="32" fill="#615fff"/><path fill="#615fff" d="M456.8 120.78a23.92 23.92 0 0 0-18.56-8.78H133.89l-6.13-34.78A16 16 0 0 0 112 64H48a16 16 0 0 0 0 32h50.58l45.66 258.78A16 16 0 0 0 160 368h256a16 16 0 0 0 0-32H173.42l-5.64-32h241.66A24.07 24.07 0 0 0 433 284.71l28.8-144a24 24 0 0 0-5-19.93"/></svg>
        @else
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 56 56"><path fill="#4a5565" d="M20.008 39.649H47.36c.913 0 1.71-.75 1.71-1.758s-.797-1.758-1.71-1.758H20.406c-1.336 0-2.156-.938-2.367-2.367l-.375-2.461h29.742c3.422 0 5.18-2.11 5.672-5.461l1.875-12.399a7.2 7.2 0 0 0 .094-.89c0-1.125-.844-1.899-2.133-1.899H14.641l-.446-2.976c-.234-1.805-.89-2.72-3.28-2.72H2.687c-.937 0-1.734.822-1.734 1.76c0 .96.797 1.781 1.735 1.781h7.921l3.75 25.734c.493 3.328 2.25 5.414 5.649 5.414m31.054-25.454L49.4 25.422c-.188 1.453-.961 2.344-2.344 2.344l-29.906.023l-1.993-13.594ZM21.86 51.04a3.766 3.766 0 0 0 3.797-3.797a3.781 3.781 0 0 0-3.797-3.797c-2.132 0-3.82 1.688-3.82 3.797c0 2.133 1.688 3.797 3.82 3.797m21.914 0c2.133 0 3.82-1.664 3.82-3.797c0-2.11-1.687-3.797-3.82-3.797c-2.109 0-3.82 1.688-3.82 3.797c0 2.133 1.711 3.797 3.82 3.797"/></svg>
        @endif
        <span class="text-xs mt-1 {{ $isCart ? 'font-semibold text-indigo-500' : 'text-gray-600' }}">Cart</span>
      </a>
    </li>

    <!-- Inbox (3rd, replaces Notifications) -->
    <li>
      <a href="#" class="flex flex-col items-center justify-center text-gray-600 hover:text-indigo-600">
        <!-- Inbox outline icon -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-7 w-7">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5V6.75A2.25 2.25 0 0 1 4.5 4.5h15a2.25 2.25 0 0 1 2.25 2.25V13.5m-19.5 0h5.318c.414 0 .81.168 1.102.467l1.16 1.196a1.5 1.5 0 0 0 2.14 0l1.16-1.196c.292-.299.688-.467 1.102-.467H21.75m-19.5 0V18A2.25 2.25 0 0 0 4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-4.5" />
        </svg>
        <span class="text-xs mt-1">Inbox</span>
      </a>
    </li>

    <!-- Profile -->
    <li>
    @php($isProfile = request()->routeIs('user.show') || request()->routeIs('company.profile.*'))
    @php(
      $profileHref = request()->routeIs('company.profile.*')
        ? route('company.profile.show')
        : ($userId ? route('user.show', ['id' => $userId]) : route('company.profile.show'))
    )
      <a href="{{ $profileHref }}" class="relative flex flex-col items-center justify-center" @if($isProfile) aria-current="page" @endif>
        @if($isProfile)
        <!-- Active User icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-indigo-500" viewBox="0 0 24 24" fill="currentColor" stroke="none">
          <path d="M12 14.25c-3.727 0-6.75 3.023-6.75 6.75 0 .414.336.75.75.75h12a.75.75 0 0 0 .75-.75c0-3.727-3.023-6.75-6.75-6.75Zm0-1.5a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z"/>
        </svg>
        @else
        <!-- Inactive User icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="#4a5565" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a8.25 8.25 0 1 1 16.5 0v.75a.75.75 0 0 1-.75.75H5.25a.75.75 0 0 1-.75-.75v-.75Z" />
        </svg>
        @endif
        <span class="text-xs mt-1 {{ $isProfile ? 'font-semibold text-indigo-500' : 'text-gray-600' }}">Profile</span>
      </a>
    </li>
  </ul>
</nav>
