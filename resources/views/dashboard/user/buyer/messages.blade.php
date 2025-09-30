@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="flex">

    <div class="flex-1 w-full min-h-screen bg-[#F1F5F9] pt-24 max-lg:pb-24">
    <div class="p-4 w-full">
        <div class="w-full flex flex-row gap-4 h-[85vh]">
                
    {{-- Buyer vertical navbar --}}
    @include('components.buyer-vertical-navbar')
            <!-- Sellers (left) -->
            <aside class="lg:col-span-4 flex-1 bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-4 py-3 bg-white border-b-2 border-gray-300">
                    <div class="flex items-start flex-col justify-center">
                        <h1 class="text-2xl font-semibold text-[#1E1E1E]">Messages</h1>
                        <p class="text-sm text-gray-400" >
                        Checkout your conversation
                        </p>
                    </div>
                </div>
                <div class="px-4 py-2 text-lg text-gray-500">Suppliers</div>
                <div id="seller-list" class="divide-y divide-gray-100 overflow-y-auto">
                    @php
                        $threadsCol = collect($threads ?? []);
                        $sortedThreads = $threadsCol->sortByDesc(function($t){
                            $lastAt = is_array($t) ? ($t['last_message_at'] ?? null) : ($t->last_message_at ?? null);
                            $createdAt = is_array($t) ? ($t['created_at'] ?? null) : ($t->created_at ?? null);
                            return $lastAt ?? $createdAt;
                        });
                    @endphp
                    @forelse($sortedThreads as $t)
                        @php
                            $sid = $t['seller_id'] ?? $t->seller_id;
                            $sname = $t['seller_name'] ?? $t->seller_name;
                            $oid = $t['order_id'] ?? $t->order_id;
                            $lastMsg = $t['last_message'] ?? ($t->last_message ?? '');
                            $unread = (int)($t['unread_count'] ?? ($t->unread_count ?? 0));
                            $active = (bool)($t['active'] ?? ($t->active ?? false));
                        @endphp
                        <button
                            type="button"
                            class="w-full text-left px-4 py-3 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none seller-card"
                            data-thread-id="{{ $sid }}"
                            data-seller-name="{{ $sname }}"
                            data-buyer-id="{{ $user->id }}"
                            data-buyer-name="{{ $user->companyname ?? $user->name }}"
                            data-order-id="{{ $oid }}"
                            data-unread="{{ $unread }}"
                        >
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    @php
                                        $sLogo = $t['seller_logo_url'] ?? ($t->seller_logo_url ?? null);
                                        if (empty($sLogo) && isset($sid)) {
                                            $sLogo = optional(\App\Models\User::find($sid))->logo_url;
                                        }
                                    @endphp
                                    <img src="{{ $sLogo ?? asset('images/b2b.jpg') }}" class="h-14 w-14 rounded-full object-cover" alt="{{ $sname }}">
                                    <span class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full border border-white {{ $active ? 'bg-green-500' : 'bg-gray-300' }}" title="{{ $active ? 'Active' : 'Inactive' }}"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between">
                                        <div class="font-medium text-gray-900 truncate">{{ $sname }}</div>
                                        @if($unread > 0)
                                            <span class="ml-2 inline-flex items-center gap-2">
                                                <span class="inline-flex items-center justify-center text-[11px] font-semibold text-white bg-indigo-500 rounded-full h-5 min-w-[20px] px-1 unread-badge">{{ $unread }}</span>
                                                @php
                                                    $recentAt = $t['last_message_at'] ?? ($t->last_message_at ?? ($t['created_at'] ?? ($t->created_at ?? null)));
                                                @endphp
                                                @if($recentAt)
                                                    <span class="text-[11px] text-gray-400 recent-label" data-recent-at="{{ is_string($recentAt) ? $recentAt : optional($recentAt)->toIso8601String() }}"></span>
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 truncate">{{ $lastMsg }}</div>
                                </div>
                            </div>
                        </button>
                    @empty
                        <div class="p-6 text-center text-gray-500 text-sm">No orders yet. Place an order to start messaging a supplier.</div>
                    @endforelse
                </div>
            </aside>

            <!-- Conversation (right) -->
            <section class="lg:col-span-8 flex-2 bg-white rounded-lg shadow-md flex flex-col overflow-hidden h-full">
                <div class="flex items-center justify-between px-4 py-3 border-b-2 border-gray-300 bg-white">
                    <div class="font-medium text-lg text-[#1E1E1E]" id="chat-title">Select a supplier to view messages</div>
                </div>
                <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-1 text-base bg-white"></div>
                <form id="chat-form" class="flex items-center gap-2 p-3 border-t-2 border-gray-300 bg-white" action="#" method="post">
                    <input type="hidden" name="order_id" id="chat-order-id" />
                    <input type="text" id="chat-input" class="flex-1 border-2 text-base border-gray-300 outline-indigo-500 rounded px-3 py-2 text-sm" placeholder="Type a message..." />
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Send</button>
                </form>
            </section>
        </div>
    </div>
    </div>
</div>

<!-- Mobile Bottom Navbar -->
<x-mobile-bottom-nav :userId="$user->id" />

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatTitle = document.getElementById('chat-title');
    const chatMessages = document.getElementById('chat-messages');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatOrderId = document.getElementById('chat-order-id');

    const viewerId = Number({{ $user->id }});
    let requestUserId = {{ $user->id }}; // path id used by routes /user/{id}/...
    let selectedOrderId = null;
    let selectedButton = null;
    let selectedSellerId = null;
    let lastMessageAt = null; // ISO timestamp of the last message loaded for current thread
    let messageIds = new Set(); // track appended message IDs to avoid duplicates
    let isLoadingThread = false; // guard to avoid race between full load and incremental poll
    let lastRenderedTimestamp = null; // Date object of the last rendered message time for header insertion
    const PAUSE_THRESHOLD_MIN = 5; // minutes; if gap >= this, insert a time header
    let pauseHeaderShown = false; // whether realtime pause header is shown
    let pauseHeaderDayKey = ''; // track day to update header from time->date when crossing midnight
    let lastExplicitHeaderLabel = null; // label text of the last inline header we inserted
    let lastExplicitHeaderDayKey = ''; // the day key of that header
    let hasActivitySinceLoad = false; // only show realtime pause header after some activity this session

    // Helpers for date/time formatting
    function isSameDay(a, b) {
        return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
    }

    function formatHeader(dt) {
        const now = new Date();
        if (isSameDay(dt, now)) {
            // Time only for today e.g., 3:45 PM
            return new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' }).format(dt);
        }
        // Date header e.g., Sep 21, or Sep 21, 2025 if different year
        const opts = { month: 'short', day: 'numeric' };
        if (dt.getFullYear() !== now.getFullYear()) { opts.year = 'numeric'; }
        return new Intl.DateTimeFormat(undefined, opts).format(dt);
    }

    function formatTime(dt) {
        return new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' }).format(dt);
    }

    // Upsert a small recent time/date label on the selected seller card (left pane)
    function upsertRecentLabelOnSelected(labelText){
        if (!selectedButton || !labelText) return;
        // Right header container
        const headerRow = selectedButton.querySelector('.min-w-0 .flex.items-center.justify-between');
        if (!headerRow) return;
        // Try to find an existing recent label
        let recent = headerRow.querySelector('.recent-label');
        if (!recent) {
            recent = document.createElement('span');
            recent.className = 'recent-label text-[11px] text-gray-400 ml-2';
            headerRow.appendChild(recent);
        }
        recent.textContent = labelText;
    }

    function minutesBetween(a, b) {
        return Math.abs((b.getTime() - a.getTime()) / 60000);
    }

    function insertTimeHeaderIfNeeded(currDate) {
        let needHeader = false;
        if (!lastRenderedTimestamp) {
            needHeader = true; // first batch/message always shows a header
        } else if (!isSameDay(currDate, lastRenderedTimestamp)) {
            needHeader = true; // day change
        } else if (minutesBetween(lastRenderedTimestamp, currDate) >= PAUSE_THRESHOLD_MIN) {
            needHeader = true; // long pause
        }
        if (needHeader) {
            const header = document.createElement('div');
            header.className = 'my-2 flex items-center justify-center';
            header.innerHTML = `<div class="flex items-center w-full gap-2">
                <div class="flex-1 h-px bg-gray-200"></div>
                <div class="text-[11px] text-gray-500 whitespace-nowrap">${formatHeader(currDate)}</div>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>`;
            chatMessages.appendChild(header);
            // Track the last explicit header inserted to avoid duplicating with realtime pause header later
            lastExplicitHeaderLabel = formatHeader(currDate);
            lastExplicitHeaderDayKey = `${currDate.getFullYear()}-${currDate.getMonth()+1}-${currDate.getDate()}`;
        }
        lastRenderedTimestamp = currDate;
        // Any explicit message header means no separate realtime pause header is needed
        removePauseHeader();
    }

    function removePauseHeader(){
        const el = document.getElementById('pause-header');
        if (el) el.remove();
        pauseHeaderShown = false;
        pauseHeaderDayKey = '';
    }

    function maybeInsertRealtimePauseHeader(){
        // Do nothing if there are no messages in this thread
        if (!lastMessageAt) return;
        const now = new Date();
        const last = new Date(lastMessageAt);
        const gap = minutesBetween(last, now);
        // Build a key by the LAST message day so if day changes, header switches from time->date as needed
        const dayKey = `${last.getFullYear()}-${last.getMonth()+1}-${last.getDate()}`;

        if (gap >= PAUSE_THRESHOLD_MIN) {
            // Display the time/date of the LAST message, not the current time
            const headerText = formatHeader(last);
            // If the last explicit header already shows the same label for the same day, skip creating a realtime header
            if (lastExplicitHeaderLabel === headerText && lastExplicitHeaderDayKey === dayKey) {
                return;
            }
            const existing = document.getElementById('pause-header');
            if (existing) {
                // Update text only if day changed (e.g., cross midnight)
                if (pauseHeaderDayKey !== dayKey) {
                    const label = existing.querySelector('[data-label]');
                    if (label) label.textContent = headerText;
                    pauseHeaderDayKey = dayKey;
                }
            } else {
                const header = document.createElement('div');
                header.id = 'pause-header';
                header.className = 'my-2 flex items-center justify-center';
                header.innerHTML = `<div class="flex items-center w-full gap-2">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <div class="text-[11px] text-gray-500 whitespace-nowrap" data-label>${headerText}</div>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>`;
                chatMessages.appendChild(header);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                pauseHeaderShown = true;
                pauseHeaderDayKey = dayKey;
            }
        } else {
            // If the gap is below threshold (new message arrived), remove it
            if (pauseHeaderShown) removePauseHeader();
        }
    }

    function highlightSelected(btn){
        document.querySelectorAll('.seller-card').forEach(b => b.classList.remove('bg-indigo-50'));
        if (btn) btn.classList.add('bg-indigo-50');
        selectedButton = btn || null;
    }

    // Rebuild left pane seller threads from server (JSON) while preserving selection
    async function fetchThreadsLeftPane(){
        try {
            const res = await fetch(`/user/${requestUserId}/messages`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            let data = await res.json();
            if (!Array.isArray(data)) return;
            // Sort by last_message_at desc then created_at desc
            data.sort((a,b) => new Date(b.last_message_at || b.created_at) - new Date(a.last_message_at || a.created_at));

            const container = document.getElementById('seller-list');

            // Preserve existing non-placeholder logos before re-render
            const existingLogos = {};
            container.querySelectorAll('.seller-card').forEach(card => {
                const id = card.getAttribute('data-thread-id');
                const img = card.querySelector('img');
                if (id && img && img.src && !img.src.includes('/images/b2b.jpg')) {
                    existingLogos[String(id)] = img.src;
                }
            });

            // If no threads, show the empty-state placeholder consistently
            if (data.length === 0) {
                container.innerHTML = '<div class="p-6 text-center text-gray-500 text-sm">No orders yet. Place an order to start messaging a seller.</div>';
                // Reset selection and right pane to defaults
                selectedOrderId = null;
                selectedSellerId = null;
                selectedButton = null;
                chatTitle.textContent = 'Select a seller to view messages';
                chatMessages.innerHTML = '';
                return;
            }

            const frag = document.createDocumentFragment();
            data.forEach(t => {
                const sid = t.seller_id;
                const effectiveUnread = (selectedSellerId && String(sid) === String(selectedSellerId)) ? 0 : (t.unread_count || 0);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-4 py-3 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none seller-card';
                btn.setAttribute('data-thread-id', sid);
                btn.setAttribute('data-seller-name', t.seller_name || `Supplier #${sid}`);
                btn.setAttribute('data-buyer-id', String(requestUserId));
                btn.setAttribute('data-buyer-name', '');
                btn.setAttribute('data-order-id', t.order_id);
                btn.setAttribute('data-unread', String(effectiveUnread));

                const activeDot = (t.active ? 'bg-green-500' : 'bg-gray-300');
                // Build recent label (time for today, date otherwise)
                const recentAt = t.last_message_at || t.created_at || null;
                let recentLabel = '';
                if (recentAt) {
                    const dt = new Date(recentAt);
                    const now = new Date();
                    const sameDay = dt.getFullYear() === now.getFullYear() && dt.getMonth() === now.getMonth() && dt.getDate() === now.getDate();
                    if (sameDay) {
                        recentLabel = new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' }).format(dt);
                    } else {
                        recentLabel = new Intl.DateTimeFormat(undefined, { month: 'short', day: 'numeric' }).format(dt);
                    }
                }
                const unreadBadge = (Number(effectiveUnread) > 0)
                    ? `<span class="ml-2 inline-flex items-center gap-2">
                            <span class="inline-flex items-center justify-center text-[11px] font-semibold text-white bg-indigo-500 rounded-full h-5 min-w-[20px] px-1 unread-badge">${effectiveUnread}</span>
                            ${recentLabel ? `<span class=\"text-[11px] text-gray-400\">${recentLabel}</span>` : ''}
                       </span>`
                    : '';
                const lastMsg = (t.last_message || '').toString().replace(/</g,'&lt;').replace(/>/g,'&gt;');

                // Choose a logo source: API-provided, then previously seen, then placeholder
                const logoSrc = t.seller_logo_url || existingLogos[String(sid)] || `{{ asset('images/b2b.jpg') }}`;

                btn.innerHTML = `
                    <div class="flex items-center py-1 gap-3">
                        <div class="relative">
                            <img src="${logoSrc}" class="h-16 w-16 rounded-full object-cover" alt="${t.seller_name}">
                            <span class="absolute bottom-0 right-1 h-4 w-4 rounded-full border border-white ${activeDot}" title="${t.active ? 'Active' : 'Inactive'}"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between">
                                <div class="font-medium text-lg text-[#1E1E1E] truncate">${t.seller_name}</div>
                                ${unreadBadge}
                            </div>
                            <div class="text-sm text-gray-500 truncate">${lastMsg}</div>
                        </div>
                    </div>`;

                // Preserve selection highlight
                if (selectedSellerId && String(sid) === String(selectedSellerId)) {
                    btn.classList.add('bg-indigo-50');
                }
                frag.appendChild(btn);
            });
            container.innerHTML = '';
            container.appendChild(frag);
            wireSellerButtons();

            // If nothing selected yet and there is at least one thread, open first
            if (!selectedOrderId) {
                const first = container.querySelector('.seller-card');
                if (first) openThreadFromCard(first);
            }
        } catch (_) { /* silent */ }
    }


async function loadMessages(orderId, sellerId){
    if (!orderId) return;
    try {
        isLoadingThread = true;
        chatMessages.innerHTML = '<div class="text-gray-500 text-center text-xs py-2">Loading…</div>';
        const url = sellerId
            ? `/user/orders/${orderId}/messages?seller_id=${encodeURIComponent(sellerId)}`
            : `/user/orders/${orderId}/messages`;
        const res = await fetch(url);
        if (!res.ok) throw new Error('Failed to load messages');
        const data = await res.json();
        chatMessages.innerHTML = '';
        messageIds = new Set(); // reset for a full thread load
        lastRenderedTimestamp = null; // reset headers baseline
        removePauseHeader();
        if (Array.isArray(data) && data.length > 0) {
            data.forEach(m => {
                const createdAt = m.created_at ? new Date(m.created_at) : new Date();
                insertTimeHeaderIfNeeded(createdAt);
                const isMe = Number(m.sender_id) === viewerId;
                const outer = document.createElement('div');
                outer.className = isMe ? 'text-right space-y-1' : 'text-left space-y-1';
                const bubble = document.createElement('span');
                bubble.className = `inline-block ${isMe ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-900'} px-3 py-2 rounded`;
                bubble.textContent = m.message;
                const stamp = document.createElement('div');
                stamp.className = `text-[11px] text-gray-400 ${isMe ? 'text-right' : 'text-left'}`;
                stamp.textContent = formatTime(createdAt);
                outer.appendChild(bubble);
                outer.appendChild(stamp);
                chatMessages.appendChild(outer);
                if (m.id != null) messageIds.add(String(m.id));
            });
            // track last message timestamp
            const last = data[data.length - 1];
            lastMessageAt = last?.created_at || null;
        } else {
            chatMessages.innerHTML = '<div class="text-gray-400 text-center text-xs py-2">No messages yet.</div>';
            lastMessageAt = null;
        }
        chatMessages.scrollTop = chatMessages.scrollHeight;
        // Do not evaluate pause header on initial/full load; only after in-session activity
    } catch (e) {
        chatMessages.innerHTML = '<div class="text-red-500 text-center text-xs py-2">Unable to load messages.</div>';
    } finally { isLoadingThread = false; }
}

async function loadNewMessages(){
    if (isLoadingThread || !selectedOrderId || !selectedSellerId || !lastMessageAt) return;
    try {
        const url = `/user/orders/${selectedOrderId}/messages?seller_id=${encodeURIComponent(selectedSellerId)}&after=${encodeURIComponent(lastMessageAt)}`;
        const res = await fetch(url);
        if (!res.ok) return;
        const data = await res.json();
        if (Array.isArray(data) && data.length > 0) {
            data.forEach(m => {
                if (m.id != null && messageIds.has(String(m.id))) return; // skip duplicates already rendered
                const createdAt = m.created_at ? new Date(m.created_at) : new Date();
                insertTimeHeaderIfNeeded(createdAt);
                const isMe = Number(m.sender_id) === viewerId;
                const outer = document.createElement('div');
                outer.className = isMe ? 'text-right space-y-1' : 'text-left space-y-1';
                const bubble = document.createElement('span');
                bubble.className = `inline-block ${isMe ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-900'} px-3 py-2 rounded`;
                bubble.textContent = m.message;
                const stamp = document.createElement('div');
                stamp.className = `text-[11px] text-gray-400 ${isMe ? 'text-right' : 'text-left'}`;
                stamp.textContent = formatTime(createdAt);
                outer.appendChild(bubble);
                outer.appendChild(stamp);
                chatMessages.appendChild(outer);
                if (m.id != null) messageIds.add(String(m.id));
            });
            const last = data[data.length - 1];
            lastMessageAt = last?.created_at || lastMessageAt;
            chatMessages.scrollTop = chatMessages.scrollHeight;
            // Since we received new messages, pause header should be removed
            removePauseHeader();
            // Mark that we have in-session activity so pause header can activate later
            hasActivitySinceLoad = true;
            // Update left-pane selected card's recent time label to current local time
            upsertRecentLabelOnSelected(formatTime(new Date()));
            // Also update preview text to the most recent message
            if (selectedButton) {
                const preview = selectedButton.querySelector('.text-xs.text-gray-500.truncate, .text-sm.text-gray-500.truncate');
                if (preview && last && last.message) preview.textContent = last.message;
            }
        }
    } catch (_) { /* silent */ }
}

function openThreadFromCard(btn){
    const orderId = btn?.getAttribute('data-order-id');
    const company = btn?.getAttribute('data-seller-name') || 'Messages';
    const sellerId = btn?.getAttribute('data-thread-id');
    if (!orderId) return;
    chatTitle.textContent = company;
    chatOrderId.value = orderId;
    highlightSelected(btn);
    selectedOrderId = orderId;
    selectedSellerId = sellerId || null;
    // Clear unread badge UI immediately like a messenger app
    const badge = btn.querySelector('.unread-badge');
    if (badge) badge.remove();
    btn.setAttribute('data-unread', '0');
    loadMessages(orderId, selectedSellerId);
}

function wireSellerButtons(){
    document.querySelectorAll('.seller-card').forEach(btn => {
        btn.addEventListener('click', () => openThreadFromCard(btn));
    });
}

chatForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = (chatInput.value || '').trim();
    const orderId = chatOrderId.value;
    if (!message || !orderId) return;
    const sendBtn = chatForm.querySelector('button[type="submit"]');
    try {
        if (sendBtn) { sendBtn.disabled = true; sendBtn.textContent = 'Sending…'; }
        // Post to the resilient endpoint that resolves order using seller_id
        const res = await fetch(`/user/${requestUserId}/orders/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message, seller_id: selectedSellerId })
        });
        if (res.status !== 201) throw new Error('Failed to send');
        const saved = await res.json().catch(() => ({ message }));
        const createdAt = saved && saved.created_at ? new Date(saved.created_at) : new Date();
        insertTimeHeaderIfNeeded(createdAt);
        const me = document.createElement('div');
        me.className = 'text-right space-y-1';
        const bubble = document.createElement('span');
        bubble.className = 'inline-block bg-indigo-600 text-white px-3 py-2 rounded';
        bubble.textContent = saved.message || message;
        const stamp = document.createElement('div');
        stamp.className = 'text-[11px] text-gray-400 text-right';
        stamp.textContent = formatTime(createdAt);
        me.appendChild(bubble);
        me.appendChild(stamp);
        chatMessages.appendChild(me);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        chatInput.value = '';
        if (saved && saved.created_at) {
            lastMessageAt = saved.created_at;
        }
        if (saved && saved.id != null) {
            messageIds.add(String(saved.id));
        }
        // Sending a message removes any pause header
        removePauseHeader();
        // Mark in-session activity so pause header can activate later
        hasActivitySinceLoad = true;
        // Update the selected seller card preview immediately
        if (selectedButton) {
            const preview = selectedButton.querySelector('.text-xs.text-gray-500.truncate');
            if (preview) preview.textContent = saved.message || message;
        }
        // Update left-pane selected card's recent time label to current local time
        upsertRecentLabelOnSelected(formatTime(new Date()));
    } catch (err) {
        console.error(err);
        alert('Unable to send message');
    } finally {
        if (sendBtn) { sendBtn.disabled = false; sendBtn.textContent = 'Send'; }
    }
});

chatInput?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        if (typeof chatForm.requestSubmit === 'function') {
            chatForm.requestSubmit();
        } else {
            chatForm.submit();
        }
    }
});

    // Initial wire-up for SSR list
    wireSellerButtons();
    
    // Check for seller_id URL parameter to auto-select
    const urlParams = new URLSearchParams(window.location.search);
    const preSelectSellerId = urlParams.get('seller_id');
    
    if (preSelectSellerId) {
        // Find the seller card with matching seller_id
        const targetCard = document.querySelector(`.seller-card[data-thread-id="${preSelectSellerId}"]`);
        if (targetCard) {
            // Auto-select this seller's conversation
            openThreadFromCard(targetCard);
            // Clean up URL by removing seller_id parameter
            urlParams.delete('seller_id');
            const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
            window.history.replaceState({}, '', newUrl);
        } else if (!selectedOrderId) {
            // If target seller not found, fall back to first card
            const firstSSR = document.querySelector('.seller-card');
            if (firstSSR) openThreadFromCard(firstSSR);
        }
    } else {
        // Attempt to auto-open first SSR card if present and none selected yet
        if (!selectedOrderId) {
            const firstSSR = document.querySelector('.seller-card');
            if (firstSSR) openThreadFromCard(firstSSR);
        }
    }

    // Poll for new messages on the open thread every 5 seconds
    setInterval(loadNewMessages, 5000);
    // Poll the left pane threads every 10 seconds for unread/preview/active updates
    setInterval(fetchThreadsLeftPane, 10000);
    // Periodically evaluate whether to show/update the realtime pause header (only after activity this session)
    setInterval(() => { if (hasActivitySinceLoad) maybeInsertRealtimePauseHeader(); }, 30000);
    // Initial fetch to sync left pane with server-side computed threads
    fetchThreadsLeftPane();
});
</script>
