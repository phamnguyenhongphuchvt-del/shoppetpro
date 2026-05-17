# Hướng dẫn Hệ Thống Thanh Toán Shop Pet 🐾

## Tổng Quan

Hệ thống thanh toán Shop Pet đã được cấu hình để gửi email xác nhận thanh toán cho khách hàng với:
- ✅ Mã thanh toán duy nhất (Payment Code)
- ✅ Số tiền chính xác cần thanh toán
- ✅ Thông tin tài khoản ngân hàng chi tiết

## Tính Năng Chính

### 1. **Tạo Mã Thanh Toán Tự Động**
- Mỗi đơn hàng được gán một mã thanh toán duy nhất
- Định dạng: `PAY[YYYYMMDDHHMMSS][RANDOM]`
- Ví dụ: `PAY20260507143025A1B2`

### 2. **Email Thanh Toán**
- **Mail Class**: `PaymentMail`
- **Template**: `resources/views/emails/payment.blade.php`
- Được gửi tự động khi khách hàng tạo đơn hàng
- Chứa tất cả thông tin cần thiết: mã thanh toán, số tiền, thông tin ngân hàng

### 3. **Thông Tin Ngân Hàng**
- Tên ngân hàng
- Số tài khoản
- Tên chủ tài khoản
- Chi nhánh
- Tiền tệ (VND)

## Cấu Hình

### File: `.env`
```env
# Cấu hình thanh toán
BANK_NAME="Ngân hàng Á Châu (ACB)"
BANK_ACCOUNT_NUMBER="0377715334"
BANK_ACCOUNT_HOLDER="PHAM NGUYEN HONG PHUC"
BANK_BRANCH="Chi nhánh TP.HCM"
PAYMENT_PREFIX="PAY"
PAYMENT_EXPIRY_HOURS=48
```

### File: `config/payment.php`
Cấu hình thanh toán tập trung, sử dụng biến từ `.env`

## Cách Hoạt Động

### Quy Trình Đặt Hàng & Thanh Toán

```
1. Khách hàng điền thông tin và chọn "Thanh toán"
   ↓
2. OrderController::checkout() xử lý yêu cầu
   ↓
3. Tạo mã thanh toán duy nhất (generatePaymentCode)
   ↓
4. Lưu đơn hàng vào database với payment_code
   ↓
5. Gửi 2 email cho khách hàng:
   - OrderMail: Xác nhận đơn hàng
   - PaymentMail: Thông báo thanh toán (với mã + số tiền + ngân hàng)
   ↓
6. Xóa giỏ hàng trong session
```

### File Liên Quan

**Controller:**
- `app/Http/Controllers/OrderController.php`
  - `checkout()`: Xử lý đặt hàng
  - `generatePaymentCode()`: Tạo mã thanh toán

**Model:**
- `app/Models/Order.php`
  - Fields: `payment_code`, `payment_status`, `payment_date`

**Mail:**
- `app/Mail/PaymentMail.php`: Class gửi email thanh toán
- `resources/views/emails/payment.blade.php`: Template email

**Database:**
- Migration: `database/migrations/2026_05_07_000000_add_payment_code_to_orders_table.php`
  - Thêm 3 cột: `payment_code`, `payment_status`, `payment_date`

**Config:**
- `config/payment.php`: Cấu hình tập trung

## Email Template

Email thanh toán chứa:

### Thông Tin Chính
- ✅ Mã thanh toán (hiển thị lớn, dễ nhìn)
- ✅ Mã đơn hàng
- ✅ Thông tin người nhận (tên, số điện thoại, địa chỉ)
- ✅ Số tiền cần thanh toán

### Thông Tin Ngân Hàng
- 🏦 Tên ngân hàng
- 💳 Số tài khoản
- 👤 Chủ tài khoản
- 🏢 Chi nhánh
- 💰 Số tiền chuyển khoản
- ⚠️ **Nội dung chuyển khoản: [Payment Code]**

### Cảnh Báo & Hướng Dẫn
- Cách sử dụng mã thanh toán
- Kiểm tra số tiền chính xác
- Thời gian xác nhận
- Thông tin liên hệ hỗ trợ

## Cách Sử Dụng

### 1. **Cập Nhật Thông Tin Ngân Hàng**
Chỉnh sửa `.env`:
```env
BANK_NAME="Ngân hàng Tây Á Châu"
BANK_ACCOUNT_NUMBER="9876543210"
BANK_ACCOUNT_HOLDER="PHAM NGUYEN HONG PHUC"
BANK_BRANCH="Chi nhánh Hà Nội"
```

### 2. **Kiểm Tra Email Thanh Toán**
Khi khách hàng đặt hàng:
1. Kiểm tra email nhập (phải là email hợp lệ)
2. Xác nhận có nhận được email thanh toán
3. Kiểm tra mã thanh toán, số tiền, thông tin ngân hàng

### 3. **Theo Dõi Thanh Toán**
Database `orders` bảng có 3 trường:
- `payment_code`: Mã thanh toán (unique)
- `payment_status`: Trạng thái ('pending', 'completed', 'failed')
- `payment_date`: Ngày thanh toán

## Cách Chỉnh Sửa Email

Email template nằm tại: `resources/views/emails/payment.blade.php`

Bạn có thể chỉnh sửa:
- Màu sắc (CSS)
- Nội dung văn bản
- Bố cục thông tin
- Phong cách cảnh báo

## Quy Trình Xác Nhận Thanh Toán (Admin)

Sau khi khách hàng chuyển khoản, admin có thể:

1. Kiểm tra số tiền chuyển khoản
2. Tìm đơn hàng bằng **Payment Code** trong database
3. Cập nhật `payment_status` từ 'pending' → 'completed'
4. Cập nhật `payment_date`
5. Cập nhật `status` từ 'pending' → 'confirmed' hoặc 'processing'
6. (Tùy chọn) Gửi email xác nhận thanh toán thành công

## Biến Sử Dụng Trong Template

```blade
{{ $order->name }}           // Tên khách hàng
{{ $order->email }}          // Email khách hàng
{{ $order->phone }}          // Số điện thoại
{{ $order->address }}        // Địa chỉ
{{ $order->city }}           // Thành phố
{{ $order->order_number }}   // Mã đơn hàng
{{ $order->total }}          // Tổng tiền
{{ $order->note }}           // Ghi chú đơn hàng

{{ $paymentCode }}           // Mã thanh toán
{{ $bankInfo['name'] }}      // Tên ngân hàng
{{ $bankInfo['account_number'] }}     // Số tài khoản
{{ $bankInfo['account_holder'] }}     // Chủ tài khoản
{{ $bankInfo['branch'] }}    // Chi nhánh
{{ config('payment.currency') }}      // Tiền tệ (VND)
```

## Ví Dụ Email Thanh Toán

```
╔═══════════════════════════════════════╗
║  ✅ Vui lòng thanh toán!              ║
║  Để hoàn tất đơn hàng của bạn         ║
╚═══════════════════════════════════════╝

Xin chào Phạm Nguyễn Hồng Phúc,

Đơn hàng của bạn đã được tạo thành công. Vui lòng thanh toán theo thông tin dưới đây:

┌─ Mã thanh toán ─────────────────────┐
│  PAY20260507143025A1B2              │
│  (Sử dụng mã này trong nội dung      │
│   chuyển khoản)                     │
└─────────────────────────────────────┘

Mã đơn hàng: #ORD_12345678

Thông tin nhận:
  Người nhận: Phạm Nguyễn Hồng Phúc
  Số điện thoại: 0377715334
  Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM

Số tiền cần thanh toán: 5.000.000 VND

┌─ Thông tin chuyển khoản ────────────┐
│ 🏦 Ngân hàng: Ngân hàng Á Châu      │
│ 💳 Số tài khoản: 0377715334          │
│ 👤 Chủ tài khoản: PHAM NGUYEN...    │
│ 🏢 Chi nhánh: Chi nhánh TP.HCM      │
│ 💰 Số tiền: 5.000.000 VND           │
│ ⚠️ Nội dung: PAY20260507143025A1B2 │
└─────────────────────────────────────┘

⚠️ Lưu ý quan trọng:
  • Vui lòng sử dụng mã PAY20260507143025A1B2 
    trong phần nội dung chuyển khoản
  • Số tiền chuyển phải chính xác: 5.000.000 VND
  • Sau khi chuyển khoản, đơn hàng sẽ được xác nhận 
    trong vòng 2-4 giờ
  • Nếu có bất kỳ vấn đề nào, liên hệ: 0377715334
```

## Troubleshooting

### Email không gửi
1. Kiểm tra `.env` - MAIL_MAILER, MAIL_HOST, etc.
2. Kiểm tra `config/mail.php`
3. Xem logs: `storage/logs/laravel.log`

### Mã thanh toán bị trùng
- Mã được tạo bằng timestamp + random, khó trùng
- Được set UNIQUE trong database, ngăn trùng lặp

### Số tiền không khớp
- Kiểm tra phép tính: tổng = price × qty
- Kiểm tra loại dữ liệu trong database (bigInteger)

---

**Phiên bản**: 1.0  
**Cập nhật**: 2026-05-07  
**Tác giả**: Shop Pet Team
