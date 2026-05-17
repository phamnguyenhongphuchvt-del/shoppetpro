<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding: 20px 0;
            background-color: #4facfe;
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
            text-align: center;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4facfe;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ShopPetPro</h1>
            <p>Đặt lại mật khẩu của bạn</p>
        </div>
        <div class="content">
            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
            <p>Nhấp vào nút bên dưới để đặt lại mật khẩu:</p>
            <a href="{{ $resetUrl }}" class="button">Đặt lại mật khẩu</a>
            <p>Nếu nút không nhấp được, sao chép đường dẫn bên dưới và dán vào trình duyệt của bạn:</p>
            <p style="word-break: break-all; color: #1a202c;">{{ $resetUrl }}</p>
            <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
            <p>Liên kết này sẽ hết hạn trong 60 phút.</p>
        </div>
        <div class="footer">
            <p>&copy; 2024 ShopPetPro. Tất cả quyền được bảo lưu.</p>
        </div>
    </div>
</body>
</html>