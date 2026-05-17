{{-- AI chat widget partial: include this before </body> in your layout --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    #ai-chat-widget { position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: sans-serif; }
    #ai-chat-toggle { background:#0069d9;color:#fff;padding:10px 14px;border-radius:8px;cursor:pointer;box-shadow:0 6px 18px rgba(0,0,0,0.2)}
    #ai-chat-panel { width: 340px; max-height: 480px; background: #fff; border-radius: 8px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); overflow: hidden; display:none; margin-bottom:8px }
    #ai-chat-messages { padding:10px; height:320px; overflow:auto }
    .ai-msg { margin-bottom:10px }
    .ai-msg.bot { color:#111 }
    .ai-msg.user { text-align:right; color:#0069d9 }
    #ai-chat-input { display:flex; padding:8px; border-top:1px solid #eee }
    #ai-chat-input input { flex:1; padding:8px 10px; border:1px solid #ddd;border-radius:6px }
    #ai-chat-input button { margin-left:8px; padding:8px 10px; background:#0069d9;color:#fff;border-radius:6px;border:0 }
    .ai-product { display:flex; gap:8px; border-top:1px solid #f0f0f0; padding:8px }
    .ai-product img{width:48px;height:48px;object-fit:cover;border-radius:6px}
</style>

<div id="ai-chat-widget">
    <div id="ai-chat-panel">
        <div id="ai-chat-messages"></div>
        <div id="ai-chat-input">
            <input id="ai-chat-text" placeholder="Bạn cần tìm gì? (ví dụ: thức ăn chó 2kg)" />
            <button id="ai-chat-send">Gửi</button>
        </div>
    </div>
    <div id="ai-chat-toggle">Hỗ trợ mua hàng</div>
</div>

<script>
    window.aiChatUrl = "/api/chatbox";
    window.aiChatCsrf = "{{ csrf_token() }}";
</script>
<script src="/js/ai-chat-widget.js"></script>
