Hướng dẫn: Chatbot AI hỗ trợ bán hàng (Gemini)

1) Biến môi trường cần thiết (thêm vào `.env`):

GEMINI_API_KEY=your_api_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta2/models/gemini-2.5:generate
GEMINI_MODEL=gemini-2.5

Ghi chú: nếu bạn không cấu hình `GEMINI_API_KEY` và `GEMINI_API_URL`, hệ thống sẽ tự dùng phương án gợi ý đơn giản từ dữ liệu sản phẩm trong DB.

Nếu bạn dùng API key Google Gemini, bạn có thể đặt `GEMINI_API_URL` mà không cần thêm `?key=...` bởi controller sẽ tự thêm key vào URL khi cần.

2) Chèn widget vào layout

Mở file layout chính (ví dụ `resources/views/layouts/app.blade.php`) và trước `</body>` thêm:

@include('partials.ai-chat')

3) Tạo file JS và CSS

File `public/js/ai-chat-widget.js` đã được thêm sẵn. Nếu cần, chạy `npm run dev`/`vite` theo workflow của dự án để build assets.

4) Test nhanh

Chạy server và truy cập website, click nút "Hỗ trợ mua hàng" góc phải.

5) Gợi ý nâng cao

- Bảo vệ endpoint nếu bạn muốn chỉ cho user đã đăng nhập truy cập: thêm middleware `auth` vào route `/ai-chat`.
- Tùy chỉnh prompt gửi tới Gemini trong `app/Http/Controllers/AIChatController.php`.
