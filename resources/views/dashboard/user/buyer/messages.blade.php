@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full overflow-x-hidden min-h-screen bg-[#F1F5F9] pt-24 pb-24">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Messages</h1>
            <a href="{{ route('buyer.orders.index', ['id' => $user->id]) }}" class="text-sm text-indigo-600 hover:text-indigo-800">View Orders</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <!-- Sellers (left) -->
            <aside class="lg:col-span-4 bg-white rounded-lg shadow border overflow-hidden">
                <div class="px-4 py-3 border-b bg-gray-50">
                    <div class="font-medium text-gray-900">Sellers</div>
                </div>
                <div id="seller-list" class="divide-y divide-gray-100 overflow-y-auto h-[70vh]">
                    @forelse(($threads ?? collect())->sortByDesc('created_at') as $t)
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
                                    <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="h-10 w-10 rounded-full object-cover" alt="{{ $sname }}">
                                    <span class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full border border-white {{ $active ? 'bg-green-500' : 'bg-gray-300' }}" title="{{ $active ? 'Active' : 'Inactive' }}"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between">
                                        <div class="font-medium text-gray-900 truncate">{{ $sname }}</div>
                                        @if($unread > 0)
                                            <span class="ml-2 inline-flex items-center justify-center text-[11px] font-semibold text-white bg-red-500 rounded-full h-5 min-w-[20px] px-1 unread-badge">{{ $unread }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 truncate">{{ $lastMsg }}</div>
                                </div>
                            </div>
                        </button>
                    @empty
                        <div class="p-6 text-center text-gray-500 text-sm">No orders yet. Place an order to start messaging a seller.</div>
                    @endforelse
                </div>
            </aside>

            <!-- Conversation (right) -->
            <section class="lg:col-span-8 bg-white rounded-lg shadow border flex flex-col overflow-hidden h-[70vh]">
                <div class="flex items-center justify-between px-4 py-3 border-b bg-gray-50">
                    <div class="font-medium text-gray-900" id="chat-title">Select a seller to view messages</div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="chat-refresh" class="text-xs px-2 py-0.5 rounded border border-gray-300 hover:bg-gray-200">Refresh</button>
                    </div>
                </div>
                <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-1 text-sm bg-white"></div>
                <form id="chat-form" class="flex items-center gap-2 p-3 border-t bg-white" action="#" method="post">
                    <input type="hidden" name="order_id" id="chat-order-id" />
                    <input type="text" id="chat-input" class="flex-1 border rounded px-3 py-2 text-sm" placeholder="Type a message..." />
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Send</button>
                </form>
            </section>
        </div>
    </div>
</div>

<!-- Mobile Bottom Navbar -->
<x-mobile-bottom-nav :userId="$user->id" />

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatTitle = document.getElementById('chat-title');
    const chatMessages = document.getElementById('chat-messages');
    const chatRefresh = document.getElementById('chat-refresh');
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
            const frag = document.createDocumentFragment();
            data.forEach(t => {
                const sid = t.seller_id;
                const effectiveUnread = (selectedSellerId && String(sid) === String(selectedSellerId)) ? 0 : (t.unread_count || 0);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-4 py-3 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none seller-card';
                btn.setAttribute('data-thread-id', sid);
                btn.setAttribute('data-seller-name', t.seller_name || `Seller #${sid}`);
                btn.setAttribute('data-buyer-id', String(requestUserId));
                btn.setAttribute('data-buyer-name', '');
                btn.setAttribute('data-order-id', t.order_id);
                btn.setAttribute('data-unread', String(effectiveUnread));

                const activeDot = (t.active ? 'bg-green-500' : 'bg-gray-300');
                const unreadBadge = (Number(effectiveUnread) > 0)
                    ? `<span class="ml-2 inline-flex items-center justify-center text-[11px] font-semibold text-white bg-red-500 rounded-full h-5 min-w-[20px] px-1 unread-badge">${effectiveUnread}</span>`
                    : '';
                const lastMsg = (t.last_message || '').toString().replace(/</g,'&lt;').replace(/>/g,'&gt;');

                btn.innerHTML = `
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="h-10 w-10 rounded-full object-cover" alt="${t.seller_name}">
                            <span class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full border border-white ${activeDot}" title="${t.active ? 'Active' : 'Inactive'}"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between">
                                <div class="font-medium text-gray-900 truncate">${t.seller_name}</div>
                                ${unreadBadge}
                            </div>
                            <div class="text-xs text-gray-500 truncate">${lastMsg}</div>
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
                ? `/user/${requestUserId}/orders/${orderId}/messages?seller_id=${encodeURIComponent(sellerId)}`
                : `/user/${requestUserId}/orders/${orderId}/messages`;
            const res = await fetch(url);
            if (!res.ok) throw new Error('Failed to load messages');
            const data = await res.json();
            chatMessages.innerHTML = '';
            messageIds = new Set(); // reset for a full thread load
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(m => {
                    const isMe = Number(m.sender_id) === viewerId;
                    const wrap = document.createElement('div');
                    wrap.className = isMe ? 'text-right' : 'text-left';
                    wrap.innerHTML = `<span class="inline-block ${isMe ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-900'} px-3 py-2 rounded">${m.message}</span>`;
                    chatMessages.appendChild(wrap);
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
        } catch (e) {
            chatMessages.innerHTML = '<div class="text-red-500 text-center text-xs py-2">Unable to load messages.</div>';
        } finally { isLoadingThread = false; }
    }

    async function loadNewMessages(){
        if (isLoadingThread || !selectedOrderId || !selectedSellerId || !lastMessageAt) return;
        try {
            const url = `/user/${requestUserId}/orders/${selectedOrderId}/messages?seller_id=${encodeURIComponent(selectedSellerId)}&after=${encodeURIComponent(lastMessageAt)}`;
            const res = await fetch(url);
            if (!res.ok) return;
            const data = await res.json();
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(m => {
                    if (m.id != null && messageIds.has(String(m.id))) return; // skip duplicates already rendered
                    const isMe = Number(m.sender_id) === viewerId;
                    const wrap = document.createElement('div');
                    wrap.className = isMe ? 'text-right' : 'text-left';
                    wrap.innerHTML = `<span class="inline-block ${isMe ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-900'} px-3 py-2 rounded">${m.message}</span>`;
                    chatMessages.appendChild(wrap);
                    if (m.id != null) messageIds.add(String(m.id));
                });
                const last = data[data.length - 1];
                lastMessageAt = last?.created_at || lastMessageAt;
                chatMessages.scrollTop = chatMessages.scrollHeight;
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

    chatRefresh?.addEventListener('click', () => {
        const orderId = chatOrderId.value;
        if (orderId) loadMessages(orderId, selectedSellerId);
    });

    chatForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = (chatInput.value || '').trim();
        const orderId = chatOrderId.value;
        if (!message || !orderId) return;
        const sendBtn = chatForm.querySelector('button[type="submit"]');
        try {
            if (sendBtn) { sendBtn.disabled = true; sendBtn.textContent = 'Sending…'; }
            const res = await fetch(`/user/${requestUserId}/orders/${orderId}/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message, seller_id: selectedSellerId })
            });
            if (res.status !== 201) throw new Error('Failed to send');
            const saved = await res.json().catch(() => ({ message }));
            const me = document.createElement('div');
            me.className = 'text-right';
            me.innerHTML = `<span class="inline-block bg-indigo-600 text-white px-3 py-2 rounded">${saved.message || message}</span>`;
            chatMessages.appendChild(me);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            chatInput.value = '';
            if (saved && saved.created_at) {
                lastMessageAt = saved.created_at;
            }
            if (saved && saved.id != null) {
                messageIds.add(String(saved.id));
            }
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
    // Attempt to auto-open first SSR card if present and none selected yet
    if (!selectedOrderId) {
        const firstSSR = document.querySelector('.seller-card');
        if (firstSSR) openThreadFromCard(firstSSR);
    }

    // Poll for new messages on the open thread every 5 seconds
    setInterval(loadNewMessages, 5000);
    // Poll the left pane threads every 10 seconds for unread/preview/active updates
    setInterval(fetchThreadsLeftPane, 10000);
    // Initial fetch to sync left pane with server-side computed threads
    fetchThreadsLeftPane();
});
</script>
