<!-- Shared notifications list and actions -->
<!-- Flash message -->
@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg shadow">
        {{ session('success') }}
    </div>
@endif

<!-- Toolbar: Bulk Delete and Mark-all-as-read (no nested forms) -->
<div class="mb-4 flex items-center gap-4 flex-wrap">
    <form id="bulkDeleteForm" method="POST" action="{{ route('notifications.bulkDelete', ['id' => auth()->id()]) }}" class="flex items-center gap-4">
        @csrf
        @method('DELETE')
        <label class="inline-flex items-center gap-2 text-sm">
            <input id="selectAll" type="checkbox" class="rounded">
            <span>Select All</span>
        </label>
        <button type="submit"
                class="px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-600 transition"
                onclick="return confirm('Are you sure you want to delete the selected notifications?');">
            Delete Selected
        </button>
    </form>

    <form id="markAllReadForm" method="POST" action="{{ route('notifications.markAllRead', ['id' => auth()->id()]) }}">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="px-4 py-2 bg-slate-200 text-slate-800 rounded-lg shadow hover:bg-slate-300 transition">
            Mark all as read
        </button>
    </form>
</div>

<div class="bg-white shadow-lg rounded-lg divide-y">
    @forelse($notifications as $notification)
        <div class="p-4 flex justify-between items-center {{ $notification->is_read ? '' : 'bg-indigo-50 font-semibold' }}">
            <div class="flex items-start space-x-3">
                <!-- Checkbox associated with bulkDeleteForm -->
                <input type="checkbox" name="notifications[]" value="{{ $notification->id }}" class="mt-1" form="bulkDeleteForm">

                <div>
                    @php
                        // Determine context: prefer explicit $context; otherwise infer from user role
                        $role = strtolower((string) (optional(auth()->user())->role ?? ''));
                        $inferredCtx = in_array($role, ['seller','supplier']) ? 'seller' : 'buyer';
                        $ctx = $context ?? $inferredCtx;
                        $data = is_array($notification->data) ? $notification->data : [];
                        $orderId = $data['order_id'] ?? null;
                        $senderId = $data['sender_id'] ?? null; // for message notifications this is the counterpart id

                        $targetUrl = null;
                        if ($notification->type === 'order' && $orderId) {
                            $targetUrl = $ctx === 'seller'
                                ? route('seller.orders.show', ['order' => $orderId])
                                : route('buyer.orders.show', ['order' => $orderId]);
                        } elseif ($notification->type === 'message') {
                            if ($ctx === 'seller') {
                                $targetUrl = route('seller.messages.index', ['id' => auth()->id()]) . ($senderId ? ('?buyer_id=' . $senderId) : '');
                            } else {
                                $targetUrl = route('buyer.messages.index', ['id' => auth()->id()]) . ($senderId ? ('?seller_id=' . $senderId) : '');
                            }
                        }
                    @endphp

                    @if($targetUrl)
                        <a href="{{ $targetUrl }}"
                           class="text-gray-800 hover:text-indigo-600 underline-offset-2 hover:underline"
                           data-mark-read="1"
                           data-read-url="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                           data-target-url="{{ $targetUrl }}">
                            {{ $notification->message }}
                        </a>
                    @else
                        <p class="text-gray-800">{{ $notification->message }}</p>
                    @endif
                    <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>

                    <!-- CTA Links -->
                    @php /* variables already computed above: $ctx, $data, $orderId, $senderId */ @endphp
                    <div class="mt-2 flex flex-wrap gap-2">
                        @if($notification->type === 'order' && $orderId)
                            @if($ctx === 'seller')
                                <a href="{{ route('seller.orders.show', ['order' => $orderId]) }}"
                                   class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-full hover:bg-indigo-200 transition"
                                   data-mark-read="1"
                                   data-notification-id="{{ $notification->id }}"
                                   data-read-url="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                                   data-target-url="{{ route('seller.orders.show', ['order' => $orderId]) }}">
                                    View Order
                                </a>
                            @else
                                <a href="{{ route('buyer.orders.show', ['order' => $orderId]) }}"
                                   class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-full hover:bg-indigo-200 transition"
                                   data-mark-read="1"
                                   data-notification-id="{{ $notification->id }}"
                                   data-read-url="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                                   data-target-url="{{ route('buyer.orders.show', ['order' => $orderId]) }}">
                                    View Order
                                </a>
                            @endif
                        @endif

                        @if($notification->type === 'message')
                            @if($ctx === 'seller')
                                <a href="{{ route('seller.messages.index', ['id' => auth()->id()]) }}{{ $senderId ? ('?buyer_id=' . $senderId) : '' }}"
                                   class="px-3 py-1 text-xs bg-slate-100 text-slate-700 rounded-full hover:bg-slate-200 transition"
                                   data-mark-read="1"
                                   data-read-url="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                                   data-target-url="{{ route('seller.messages.index', ['id' => auth()->id()]) }}{{ $senderId ? ('?buyer_id=' . $senderId) : '' }}">
                                    Open Messages
                                </a>
                            @else
                                <a href="{{ route('buyer.messages.index', ['id' => auth()->id()]) }}{{ $senderId ? ('?seller_id=' . $senderId) : '' }}"
                                   class="px-3 py-1 text-xs bg-slate-100 text-slate-700 rounded-full hover:bg-slate-200 transition"
                                   data-mark-read="1"
                                   data-read-url="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                                   data-target-url="{{ route('buyer.messages.index', ['id' => auth()->id()]) }}{{ $senderId ? ('?seller_id=' . $senderId) : '' }}">
                                    Open Messages
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex space-x-2">
                @if(!$notification->is_read)
                    <form method="POST" action="{{ route('notifications.markAsRead', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1 text-sm bg-indigo-500 text-white rounded-full shadow hover:bg-indigo-600 transition">
                            Mark as Read
                        </button>
                    </form>
                @endif
                <!-- Single Delete -->
                <form method="POST" action="{{ route('notifications.destroy', ['id' => auth()->id(), 'notificationId' => $notification->id]) }}"
                      onsubmit="return confirm('Are you sure you want to delete this notification?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 text-sm bg-red-500 text-white rounded-full shadow hover:bg-red-600 transition">
                        ✕
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-4 text-gray-500">You don’t have any notifications yet.</div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $notifications->withQueryString()->links() }}
    </div>

@push('scripts')
<script>
  // Simple Select All behavior for the bulk checkboxes
  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function() {
      document.querySelectorAll('input[name="notifications[]"][form="bulkDeleteForm"]').forEach(cb => {
        cb.checked = selectAll.checked;
      });
    });
  }

  // Debug: log rendered CTAs safely (no inline script JSON pitfalls)
  try {
    document.querySelectorAll('a[data-notification-id][data-target-url]').forEach(a => {
      console.log('[Notifications][CTA rendered]', {
        notificationId: a.getAttribute('data-notification-id'),
        targetUrl: a.getAttribute('data-target-url'),
        readUrl: a.getAttribute('data-read-url')
      });
    });
    // Also log current user role and view context (if provided)
    console.log('[Notifications][context]', {
      role: @json(optional(auth()->user())->role),
      ctx: @json($context ?? 'buyer')
    });
  } catch(_) {}

  // Mark-as-read before redirecting when clicking notification message links
  document.addEventListener('click', function(e) {
    const anchor = e.target.closest('a[data-mark-read="1"]');
    if (!anchor) return;
    e.preventDefault();
    const readUrl = anchor.getAttribute('data-read-url');
    const targetUrl = anchor.getAttribute('data-target-url') || anchor.href;
    const tokenEl = document.querySelector('meta[name="csrf-token"]');
    const token = tokenEl ? tokenEl.getAttribute('content') : '';
    fetch(readUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'X-CSRF-TOKEN': token
      },
      body: new URLSearchParams({ _method: 'PATCH' })
    }).finally(() => {
      window.location.href = targetUrl;
    });
  });
</script>
@endpush
