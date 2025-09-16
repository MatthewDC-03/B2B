@props(['sellers' => collect(), 'buyerId' => null])

<div class="fixed bottom-20 right-4 z-40">
    <div class="flex gap-2 mb-2 justify-end">
        @php
            $order = $sellers->first();
            $seller = $order?->seller;
            $buyer = $order?->buyer;
        @endphp
        @if($order && $seller)
            <button type="button"
                    class="h-12 w-12 rounded-full overflow-hidden border border-gray-300 shadow chat-seller-btn"
                    data-seller-id="{{ $seller->id }}"
                    data-seller-name="{{ $seller->companyname ?? $seller->name }}"
                    data-buyer-id="{{ $buyer?->id }}"
                    data-buyer-name="{{ $buyer?->companyname ?? $buyer?->name }}"
                    data-order-id="{{ $order->id }}"
                    data-companyname="{{ $seller->companyname }}"
                    title="{{ $seller->companyname }}">
                <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" alt="{{ $seller->companyname }}" class="h-full w-full object-cover"/>
            </button>
        @endif
    </div>

    <div id="chat-panel" class="hidden absolute bottom-14 right-0 w-80 bg-white border rounded-lg shadow-lg overflow-hidden">
        <div class="flex items-center justify-between p-2 bg-gray-100">
            <div class="font-semibold text-sm" id="chat-title">Messages</div>
            <div class="flex items-center gap-2">
                <button type="button" id="chat-refresh" class="text-xs px-2 py-0.5 rounded border border-gray-300 hover:bg-gray-200">Refresh</button>
                <button type="button" id="chat-close" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
        </div>
        <div id="chat-messages" class="h-64 overflow-y-auto p-2 space-y-1 text-sm"></div>
        <form id="chat-form" class="flex items-center gap-2 p-2 border-t" action="#" method="post">
            <input type="hidden" name="order_id" id="chat-order-id" />
            <input type="text" id="chat-input" class="flex-1 border rounded px-2 py-1 text-sm" placeholder="Type a message..." />
            <button type="submit" class="bg-indigo-500 text-white px-3 py-1 rounded text-sm">Send</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const panel = document.getElementById('chat-panel');
    const chatTitle = document.getElementById('chat-title');
    const chatMessages = document.getElementById('chat-messages');
    const chatClose = document.getElementById('chat-close');
    const chatRefresh = document.getElementById('chat-refresh');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatOrderId = document.getElementById('chat-order-id');
    const buyerId = Number({{ $buyerId ?? 'null' }}) || null;
    let currentSellerId = null;
    async function loadMessages(orderId){
        try {
            chatMessages.innerHTML = '<div class="text-gray-500 text-center text-xs py-2">Loading…</div>';
            const res = await fetch(`/user/${buyerId}/orders/${orderId}/messages`);
            if (!res.ok) throw new Error('Failed to load messages');
            const data = await res.json();
            chatMessages.innerHTML = '';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(m => {
                    const isMe = Number(m.sender_id) === buyerId;
                    const wrap = document.createElement('div');
                    wrap.className = isMe ? 'text-right' : 'text-left';
                    wrap.innerHTML = `<span class=\"inline-block ${isMe ? 'bg-indigo-500 text-white' : 'bg-gray-200 text-gray-900'} px-2 py-1 rounded\">${m.message}</span>`;
                    chatMessages.appendChild(wrap);
                });
            } else {
                chatMessages.innerHTML = '<div class="text-gray-400 text-center text-xs py-2">No messages yet.</div>';
            }
            chatMessages.scrollTop = chatMessages.scrollHeight;
        } catch (e) {
            chatMessages.innerHTML = '<div class="text-red-500 text-center text-xs py-2">Unable to load messages.</div>';
        }
    }

    function openChatForSeller(sellerId){
        const btn = document.querySelector(`.chat-seller-btn[data-seller-id="${sellerId}"]`);
        const orderId = btn?.getAttribute('data-order-id');
        const company = btn?.getAttribute('data-companyname') || 'Messages';
        // Determine receiver based on who is logged in vs order parties
        const buttonBuyerId = Number(btn?.getAttribute('data-buyer-id')) || null;
        const buttonSellerId = Number(btn?.getAttribute('data-seller-id')) || null;
        const sellerName = btn?.getAttribute('data-seller-name') || 'Seller';
        const buyerName = btn?.getAttribute('data-buyer-name') || 'Buyer';
        const receiverId = (buyerId === buttonBuyerId) ? buttonSellerId : buttonBuyerId;
        const receiverName = (receiverId === buttonSellerId) ? sellerName : buyerName;
        if (!orderId) return;
        // Prefer receiverName for the title; fallback to existing company label
        chatTitle.textContent = receiverName || company;
        panel.classList.remove('hidden');
        chatOrderId.value = orderId;
        currentSellerId = sellerId;
        loadMessages(orderId);
    }

    document.querySelectorAll('.chat-seller-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const sellerId = btn.getAttribute('data-seller-id');
            openChatForSeller(sellerId);
        });
    });

    chatClose?.addEventListener('click', () => {
        panel.classList.add('hidden');
    });

    chatRefresh?.addEventListener('click', () => {
        const orderId = chatOrderId.value;
        if (orderId) loadMessages(orderId);
    });

    chatForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = (chatInput.value || '').trim();
        const orderId = chatOrderId.value;
        if (!message || !orderId) return;
        const sendBtn = chatForm.querySelector('button[type="submit"]');
        try {
            if (sendBtn) { sendBtn.disabled = true; sendBtn.textContent = 'Sending…'; }
            const res = await fetch(`/user/${buyerId}/orders/${orderId}/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message })
            });
            if (res.status !== 201) throw new Error('Failed to send');
            // Optimistically append then refresh from server for canonical ordering
            const saved = await res.json().catch(() => ({ message }));
            const me = document.createElement('div');
            me.className = 'text-right';
            me.innerHTML = `<span class=\"inline-block bg-indigo-500 text-white px-2 py-1 rounded\">${saved.message || message}</span>`;
            chatMessages.appendChild(me);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            chatInput.value = '';
            // Note: no thread reload here; we keep the optimistic update for instant UX.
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
            // Use requestSubmit for reliable programmatic submission
            if (typeof chatForm.requestSubmit === 'function') {
                chatForm.requestSubmit();
            } else {
                chatForm.submit();
            }
        }
    });
});
</script>


