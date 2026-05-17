(() => {
    const toggle = document.getElementById('ai-chat-toggle');
    const panel = document.getElementById('ai-chat-panel');
    const messages = document.getElementById('ai-chat-messages');
    const input = document.getElementById('ai-chat-text');
    const send = document.getElementById('ai-chat-send');

    function appendMessage(text, cls='bot'){
        const d = document.createElement('div'); d.className = 'ai-msg ' + cls; d.textContent = text; messages.appendChild(d); messages.scrollTop = messages.scrollHeight;
    }

    function appendProduct(product) {
        const el = document.createElement('div'); 
        el.className = 'ai-product-card';
        
        const img = document.createElement('img'); 
        img.src = product.image || '/images/placeholder.png';
        img.alt = product.name;
        
        const info = document.createElement('div');
        info.className = 'ai-product-info';
        
        const name = document.createElement('div'); 
        name.className = 'ai-product-name';
        name.textContent = product.name;
        
        const breed = document.createElement('div'); 
        breed.className = 'ai-product-breed';
        breed.textContent = product.breed || '';
        
        const price = document.createElement('div'); 
        price.className = 'ai-product-price';
        price.textContent = product.price ? (Number(product.price).toLocaleString('vi-VN') + ' đ') : '';
        
        const btn = document.createElement('a'); 
        btn.className = 'ai-product-btn';
        if (product.type === 'pet') {
            btn.href = '/pets/' + product.id;
            btn.textContent = 'Xem chi tiết';
        } else if (product.type === 'accessory') {
            btn.href = '/accessories/' + product.id;
            btn.textContent = 'Xem chi tiết';
        } else if (product.type === 'service') {
            btn.href = '/services/' + product.id;
            btn.textContent = 'Xem dịch vụ';
        } else {
            btn.href = '#';
            btn.textContent = 'Xem chi tiết';
        }
        
        info.appendChild(name);
        if (breed.textContent) info.appendChild(breed);
        info.appendChild(price);
        info.appendChild(btn);
        
        el.appendChild(img);
        el.appendChild(info);
        
        messages.appendChild(el);
    }

    toggle.addEventListener('click', () => {
        panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
        if (panel.style.display === 'block') input.focus();
    });

    async function sendMessage(){
        const text = input.value.trim(); if(!text) return;
        appendMessage(text, 'user'); input.value = '';
        appendMessage('Đang xử lý...');

        const url = window.aiChatUrl || '/api/chatbox';
        const token = window.aiChatCsrf || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try{
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            // remove last 'đang xử lý' message
            const last = messages.querySelector('.ai-msg.bot:last-child'); if(last && last.textContent === 'Đang xử lý...') last.remove();
            appendMessage(data.reply || 'Không có phản hồi');
            if (data.products && data.products.length){
                data.products.slice(0,5).forEach(p => {
                    appendProduct(p);
                });
                messages.scrollTop = messages.scrollHeight;
            }
        }catch(e){
            appendMessage('Lỗi khi gửi yêu cầu: ' + (e.message || e));
        }
    }

    send.addEventListener('click', sendMessage);
    input.addEventListener('keydown', (e) => { if(e.key === 'Enter'){ sendMessage(); } });
})();
