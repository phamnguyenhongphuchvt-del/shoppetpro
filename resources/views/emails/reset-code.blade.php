<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mã xác thực đặt lại mật khẩu</title>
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
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #0077b6;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0077b6;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 20px 0;
            text-align: center;
            line-height: 1.6;
        }
        .content p {
            color: #333;
            font-size: 16px;
            margin: 10px 0;
        }
        .code-box {
            background: linear-gradient(135deg, #0077b6 0%, #00b4d8 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        .code-box .label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        .code-box .code {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 8px;
            font-family: monospace;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔒 ShopPetPro</h1>
            <p style="margin: 5px 0; color: #0077b6;">Xác thực đặt lại mật khẩu</p>
        </div>

        <div class="content">
            <p>Xin chào,</p>
            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Vui lòng sử dụng mã xác thực bên dưới:</p>
            
            <div class="code-box">
                <div class="label">Mã xác thực của bạn:</div>
                <div class="code">{{ $code }}</div>
            </div>

            <div class="warning">
                <strong>⚠️ Chú ý:</strong> Mã này sẽ hết hạn trong <strong>5 phút</strong>. Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.
            </div>

            <p>Nếu bạn không thực hiện yêu cầu này, mật khẩu của bạn sẽ vẫn giữ nguyên.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} ShopPetPro. Tất cả quyền được bảo lưu.</p>
            <p>Đây là email tự động, vui lòng không trả lời email này.</p>
        </div>
    </div>
</body>
</html>
