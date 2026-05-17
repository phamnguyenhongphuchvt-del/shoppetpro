@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* 1. BIẾN MÀU SẮC & PHÔNG CHỮ */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass-bg: rgba(255, 255, 255, 0.9);
        --text-main: #2d3436;
        --price-color: #ff4757;
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Inter', sans-serif;
        color: var(--text-main);
    }

    /* 2. STYLE CHO CARD CHI TIẾT (CỘT TRÁI) */
    .col-md-6:first-child .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .card-img-top {
        height: 400px;
        object-fit: cover;
        border-bottom: 5px solid #764ba2;
    }

    .card-body {
        padding: 2.5rem !important;
    }

    .card-body h3 {
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 0.5rem;
    }

    .card-body .text-muted {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--price-color) !important;
        margin-bottom: 1.5rem;
        display: block;
    }

    .card-body div {
        line-height: 1.8;
        color: #636e72;
        font-size: 1.05rem;
    }

    /* 3. STYLE CHO CARD LIÊN HỆ (CỘT PHẢI) */
    .col-md-6:last-child .card {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: sticky;
        top: 20px; /* Giúp card bám theo khi cuộn trang */
    }

    .col-md-6:last-child h5 {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
        color: #764ba2;
    }

    .col-md-6:last-child p {
        color: #636e72;
        margin-bottom: 2rem !important;
    }

    /* 4. NÚT BẤM VIPRO */
    .btn-primary {
        background: var(--primary-gradient);
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
        opacity: 0.95;
    }

    /* Thêm icon mail bằng CSS cho nút nếu muốn */
    .btn-primary::before {
        content: "\f0e0";
        font-family: "Font Awesome 6 Free";
        margin-right: 10px;
        font-weight: 900;
    }

    /* Responsive cho di động */
    @media (max-width: 768px) {
        .card-img-top {
            height: 250px;
        }
        .card-body {
            padding: 1.5rem !important;
        }
    }

    /* Chatbox Styles */
    .chatbox {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 380px;
        height: 600px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 60px rgba(0, 119, 182, 0.25), 0 8px 20px rgba(0, 0, 0, 0.08);
        display: none;
        flex-direction: column;
        z-index: 1000;
        font-family: 'Inter', sans-serif;
        opacity: 0;
        transform: scale(0.8);
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .chatbox.open {
        display: flex;
        opacity: 1;
        transform: scale(1);
    }

    .chatbox-header {
        background: var(--primary-gradient);
        color: white;
        padding: 24px 20px;
        border-radius: 24px 24px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .chatbox-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .chatbox-header h4 {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        position: relative;
        z-index: 1;
        letter-spacing: -0.3px;
    }

    .chatbox-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .chatbox-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .chatbox-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .chatbox-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chatbox-messages::-webkit-scrollbar-track {
        background: transparent;
    }

    .chatbox-messages::-webkit-scrollbar-thumb {
        background: rgba(0, 119, 182, 0.2);
        border-radius: 3px;
    }

    .chatbox-messages::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 119, 182, 0.4);
    }

    .message {
        margin-bottom: 0;
        padding: 12px 16px;
        border-radius: 16px;
        max-width: 85%;
        word-wrap: break-word;
        animation: slideIn 0.3s ease-out;
        line-height: 1.5;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .message.user {
        background: var(--primary-gradient);
        color: white;
        align-self: flex-end;
        margin-left: auto;
        border-radius: 16px 4px 16px 16px;
        box-shadow: 0 4px 12px rgba(118, 75, 162, 0.2);
        font-weight: 500;
    }

    .message.bot {
        background: white;
        color: var(--text-main);
        border: 1px solid #e3eff8;
        box-shadow: 0 2px 8px rgba(0, 119, 182, 0.08);
        border-radius: 4px 16px 16px 16px;
    }

    .chatbox-input {
        display: flex;
        padding: 16px;
        gap: 10px;
        border-top: 1px solid #e3eff8;
        background: #f8f9fa;
        border-radius: 0 0 24px 24px;
    }

    .chatbox-input input {
        flex: 1;
        padding: 12px 18px;
        border: 2px solid #e3eff8;
        border-radius: 20px;
        font-size: 14px;
        outline: none;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
        background: white;
        color: var(--text-main);
    }

    .chatbox-input input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: #ffffff;
    }

    .chatbox-input input::placeholder {
        color: #94a3b8;
    }

    .chatbox-input button {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 4px 12px rgba(118, 75, 162, 0.2);
        font-size: 14px;
    }

    .chatbox-input button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
    }

    .chatbox-input button:active {
        transform: translateY(0);
    }

    .chatbox-suggestions {
        max-height: 140px;
        overflow-y: auto;
        padding: 12px;
        display: flex;
        gap: 10px;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-top: 1px solid #e3eff8;
        flex-wrap: wrap;
    }

    .chatbox-suggestions::-webkit-scrollbar {
        height: 5px;
    }

    .chatbox-suggestions::-webkit-scrollbar-track {
        background: transparent;
    }

    .chatbox-suggestions::-webkit-scrollbar-thumb {
        background: rgba(0, 119, 182, 0.2);
        border-radius: 3px;
    }

    .chatbox-suggestions::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 119, 182, 0.4);
    }

    .chatbox-suggestion {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: var(--text-main);
        flex-shrink: 0;
        padding: 12px;
        border-radius: 14px;
        background: white;
        border: 1px solid #e3eff8;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 2px 8px rgba(0, 119, 182, 0.05);
        animation: fadeInUp 0.4s ease-out;
        width: auto;
        min-width: auto;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chatbox-suggestion:hover {
        background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
        border-color: #667eea;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
    }

    .chatbox-suggestion img {
        width: 64px;
        height: 64px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }

    .chatbox-suggestion-info {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 0;
    }

    .chatbox-suggestion-name {
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        max-width: 80px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #0f172a;
    }

    .chatbox-suggestion-price {
        font-size: 12px;
        color: #667eea;
        font-weight: 800;
        margin-top: 4px;
    }

    .chatbox-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 64px;
        height: 64px;
        background: var(--primary-gradient);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 28px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(118, 75, 162, 0.3);
        z-index: 999;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 8px 24px rgba(118, 75, 162, 0.3);
        }
        50% {
            box-shadow: 0 12px 32px rgba(118, 75, 162, 0.5);
        }
    }

    .chatbox-toggle:hover {
        transform: scale(1.12);
        box-shadow: 0 12px 32px rgba(118, 75, 162, 0.5);
        animation: none;
    }

    .chatbox-toggle:active {
        transform: scale(0.95);
    }
</style>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                @if($service->image)
                    <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->title }}">
                @endif
                <div class="card-body">
                    <h3 class="fw-bold">{{ $service->title }}</h3>
                    <p class="text-muted">{{ number_format($service->price,0,',','.') }} VND</p>
                    <div>{!! $service->description !!}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Liên hệ đặt lịch</h5>
                <p class="mb-1">Đội ngũ của chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7. Hãy gửi mail để nhận tư vấn chi tiết nhất.</p>
                <a href="mailto:{{ env('ADMIN_EMAIL', 'info@example.com') }}" class="btn btn-primary">Gửi Email Ngay</a>
            </div>
        </div>
    </div>
</div>

<!-- Chatbox -->
<div class="chatbox" id="chatbox">
    <div class="chatbox-header">
        <div>
            <h4>Chat với chúng tôi</h4>
            <div class="chatbox-status" id="chatbox-status">● Trực tuyến</div>
        </div>
        <button class="chatbox-close" id="chatbox-close">&times;</button>
    </div>
    <div class="chatbox-messages" id="chatbox-messages">
        <div class="message bot">Xin chào! Tôi có thể giúp gì cho bạn?</div>
    </div>
    <div class="typing-indicator" id="typing-indicator">
        <div class="typing-dots">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    </div>
    <div class="quick-replies" id="quick-replies">
        <div class="quick-reply" data-message="Tôi muốn xem thú cưng">🐾 Xem thú cưng</div>
        <div class="quick-reply" data-message="Dịch vụ spa cho pet">✨ Dịch vụ Spa</div>
        <div class="quick-reply" data-message="Giá cả như thế nào">💰 Hỏi giá</div>
        <div class="quick-reply support-mode" data-message="Liên hệ hỗ trợ">📞 Hỗ trợ Admin</div>
    </div>
    <div class="chatbox-suggestions" id="chatbox-suggestions"></div>
    <div class="chatbox-input">
        <input type="text" id="chatbox-input" placeholder="Nhập tin nhắn...">
        <button id="chatbox-send"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<button class="chatbox-toggle" id="chatbox-toggle">
    <i class="fas fa-comments"></i>
</button>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatbox = document.getElementById('chatbox');
        const toggle = document.getElementById('chatbox-toggle');
        const close = document.getElementById('chatbox-close');
        const input = document.getElementById('chatbox-input');
        const send = document.getElementById('chatbox-send');
        const messages = document.getElementById('chatbox-messages');
        const suggestions = document.getElementById('chatbox-suggestions');
        const typingIndicator = document.getElementById('typing-indicator');
        const quickReplies = document.getElementById('quick-replies');
        const status = document.getElementById('chatbox-status');

        let chatMode = 'shop';
        const currentUserId = @json(auth()->id());
        const supportConversationStorageKey = currentUserId ? 'support_conversation_id_user_' + currentUserId : 'support_conversation_id_guest';
        let supportConversationId = localStorage.getItem(supportConversationStorageKey);
        let supportMessageIds = new Set();
        let supportPoll = null;

        toggle.addEventListener('click', function() {
            chatbox.classList.toggle('open');
            if (chatbox.classList.contains('open')) {
                input.focus();
                if (supportConversationId && chatMode === 'support') {
                    startSupportPolling();
                }
            }
        });

        close.addEventListener('click', function() {
            chatbox.classList.remove('open');
        });

        send.addEventListener('click', sendMessage);

        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        document.querySelectorAll('.quick-reply').forEach(reply => {
            reply.addEventListener('click', function() {
                const message = this.getAttribute('data-message');
                if (this.classList.contains('support-mode')) {
                    setChatMode('support');
                }
                input.value = message;
                sendMessage();
                hideQuickReplies();
            });
        });

        function setChatMode(mode) {
            chatMode = mode;
            if (mode === 'support') {
                status.textContent = '● Đang gửi yêu cầu tới Admin';
                status.style.color = '#198754';
                clearSuggestions();
                startSupportPolling();
            } else {
                status.textContent = '● Trực tuyến';
                status.style.color = '#198754';
                stopSupportPolling();
            }
        }

        function sendMessage() {
            const text = input.value.trim();
            if (!text) return;

            if (shouldUseSupport(text)) {
                setChatMode('support');
            }

            addMessage(text, 'user');
            input.value = '';
            send.disabled = true;
            showTypingIndicator();

            setTimeout(() => {
                if (chatMode === 'support') {
                    sendSupportMessage(text);
                } else {
                    sendShopMessage(text);
                }
            }, 500 + Math.random() * 1000);
        }

        function sendShopMessage(text) {
            fetch('{{ url('/api/chatbox') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ message: text })
            })
            .then(response => response.json())
            .then(data => {
                hideTypingIndicator();
                send.disabled = false;
                if (data.reply) {
                    addMessage(data.reply, 'bot');
                } else {
                    addMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại!', 'bot');
                }
                if (data.products && Array.isArray(data.products) && data.products.length) {
                    showSuggestions(data.products);
                } else {
                    clearSuggestions();
                }
            })
            .catch(error => {
                hideTypingIndicator();
                send.disabled = false;
                console.error('Error:', error);
                addMessage('Có lỗi kết nối. Vui lòng thử lại!', 'bot');
                clearSuggestions();
            });
        }

        function sendSupportMessage(text) {
            fetch('{{ url('/api/support-chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ message: text, conversation_id: supportConversationId })
            })
.then(response => {
                    if (!response.ok) {
                        clearStoredSupportConversation();
                        throw new Error('Support conversation không tồn tại hoặc không thuộc người dùng hiện tại.');
                    }
                    return response.json();
                })
                .then(data => {
                    hideTypingIndicator();
                    send.disabled = false;

                    if (data.conversation_id) {
                        supportConversationId = data.conversation_id;
                        localStorage.setItem(supportConversationStorageKey, supportConversationId);
                }

                if (data.message) {
                    addMessage(data.message, 'bot');
                }

                if (Array.isArray(data.messages)) {
                    data.messages.forEach(msg => supportMessageIds.add(msg.id));
                }

                startSupportPolling();
                clearSuggestions();
            })
            .catch(error => {
                hideTypingIndicator();
                send.disabled = false;
                console.error('Error:', error);
                addMessage('Không thể gửi yêu cầu hỗ trợ. Vui lòng thử lại sau.', 'bot');
            });
        }

        function shouldUseSupport(text) {
            const triggers = ['hỗ trợ', 'liên hệ', 'admin', 'giúp đỡ', 'phản hồi', 'cần giúp', 'cần hỗ trợ'];
            const lower = text.toLowerCase();
            return triggers.some(keyword => lower.includes(keyword));
        }

        function startSupportPolling() {
            if (!supportConversationId) return;
            if (supportPoll) clearInterval(supportPoll);
            supportPoll = setInterval(() => {
                fetch(`{{ url('/api/support-chat') }}?conversation_id=${supportConversationId}`)
                .then(response => {
                    if (!response.ok) {
                        clearStoredSupportConversation();
                        throw new Error('Support conversation không tồn tại hoặc không thuộc người dùng hiện tại.');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!Array.isArray(data.messages)) return;
                    data.messages.forEach(msg => {
                        if (!supportMessageIds.has(msg.id)) {
                            supportMessageIds.add(msg.id);
                            if (msg.sender === 'admin') {
                                addMessage('Admin: ' + msg.message, 'bot');
                            }
                        }
                    });
                })
                .catch(() => {});
            }, 5000);
        }

        function stopSupportPolling() {
            if (supportPoll) {
                clearInterval(supportPoll);
                supportPoll = null;
            }
        }

        function clearStoredSupportConversation() {
            supportConversationId = null;
            localStorage.removeItem(supportConversationStorageKey);
            supportMessageIds.clear();
            stopSupportPolling();
            if (chatMode === 'support') {
                chatMode = 'shop';
                status.textContent = '● Trực tuyến';
                status.style.color = '#198754';
            }
        }

        function addMessage(text, sender) {
            const message = document.createElement('div');
            message.className = `message ${sender}`;
            message.textContent = text;
            messages.appendChild(message);
            messages.scrollTop = messages.scrollHeight;
        }

        function showSuggestions(products) {
            suggestions.innerHTML = '';
            products.slice(0, 5).forEach(product => {
                const link = document.createElement('a');
                link.className = 'chatbox-suggestion';
                let imageUrl = product.image || '/images/placeholder.png';
                if (!imageUrl.startsWith('/') && !imageUrl.startsWith('http')) {
                    imageUrl = '/' + imageUrl;
                }
                const image = document.createElement('img');
                image.src = imageUrl;
                image.alt = product.name;

                const info = document.createElement('div');
                info.className = 'chatbox-suggestion-info';

                const name = document.createElement('div');
                name.className = 'chatbox-suggestion-name';
                name.textContent = product.name;

                const price = document.createElement('div');
                price.className = 'chatbox-suggestion-price';
                price.textContent = `${Number(product.price).toLocaleString('vi-VN')} ₫`;

                info.appendChild(name);
                info.appendChild(price);

                if (product.type === 'pet') {
                    link.href = `/pets/${product.id}`;
                } else if (product.type === 'accessory') {
                    link.href = `/accessories/${product.id}`;
                } else if (product.type === 'service') {
                    link.href = `/services/${product.id}`;
                } else {
                    link.href = '#';
                }
                link.target = '_blank';
                link.appendChild(image);
                link.appendChild(info);
                suggestions.appendChild(link);
            });
        }

        function clearSuggestions() {
            suggestions.innerHTML = '';
        }
    });
</script>

@endsection