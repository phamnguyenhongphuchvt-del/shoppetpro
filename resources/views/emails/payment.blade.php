<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo thanh toán | Shop Pet</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', Arial, sans-serif;
            background-color: #f0f7fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            padding: 40px 20px;
            text-align: center;
            color: #ffffff;
        }
        .content {
            padding: 30px;
            line-height: 1.6;
            color: #333333;
        }
        .payment-box {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            text-align: center;
        }
        .payment-code-title {
            font-size: 13px;
            color: #856404;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .payment-code {
            font-size: 28px;
            font-weight: 800;
            color: #d39e00;
            letter-spacing: 2px;
            margin-bottom: 5px;
            font-family: 'Courier New', monospace;
        }
        .bank-info-box {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
        }
        .bank-info-title {
            font-weight: 700;
            color: #0077b6;
            margin-bottom: 15px;
            font-size: 16px;
            border-bottom: 2px solid #0077b6;
            padding-bottom: 10px;
        }
        .bank-info-row {
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .bank-label {
            font-weight: 600;
            color: #6c757d;
            flex: 0 0 40%;
        }
        .bank-value {
            font-weight: 700;
            color: #03045e;
            text-align: right;
            flex: 1;
            padding-left: 10px;
        }
        .order-summary {
            background-color: #f8fbfe;
            border: 1px dashed #00b4d8;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
        }
        .item-list {
            margin-top: 20px;
        }
        .item-row {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
        }
        .item-row img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 15px;
            border: 1px solid #dbeafe;
        }
        .item-details {
            flex: 1;
            min-width: 0;
        }
        .item-name {
            font-weight: 700;
            color: #03045e;
            margin-bottom: 4px;
        }
        .item-meta {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
        }
        .info-row {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }
        .label {
            font-weight: 600;
            color: #6c757d;
        }
        .value {
            font-weight: 700;
            color: #03045e;
        }
        .total-amount {
            font-size: 22px;
            color: #0077b6;
            font-weight: 800;
            text-align: center;
            margin-top: 15px;
            padding: 15px;
            background-color: #e0f2fe;
            border-radius: 10px;
        }
        .warning-box {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            color: #721c24;
            font-size: 13px;
            line-height: 1.5;
        }
        .note-text {
            font-size: 12px;
            color: #666;
            font-style: italic;
            margin-top: 10px;
        }
        .footer {
            background-color: #f1f1f1;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
        }
        .success-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1 style="margin: 0; font-size: 24px;">Vui lòng thanh toán!</h1>
            <p style="margin: 10px 0 0; opacity: 0.9;">Để hoàn tất đơn hàng của bạn</p>
        </div>

        <div class="content">
            <p>Xin chào <strong>{{ $order->name }}</strong>,</p>
            <p>Đơn hàng của bạn đã được tạo thành công. Vui lòng thanh toán theo thông tin dưới đây để hoàn tất:</p>

            <!-- Mã thanh toán -->
            <div class="payment-box">
                <div class="payment-code-title">Mã thanh toán</div>
                <div class="payment-code">{{ $paymentCode }}</div>
                <div class="note-text">Sử dụng mã này trong mô tả thanh toán</div>
            </div>

            @if(!empty($qrUrl))
            <div style="text-align:center; margin-bottom:20px;">
                <img src="{{ $qrUrl }}" alt="QR thanh toán" width="280" style="border-radius: 15px; border: 1px solid #e2e8f0;">
                <p style="margin: 12px 0 0; font-size: 13px; color: #6c757d;">Quét mã QR để sao chép nhanh thông tin chuyển khoản.</p>
            </div>
            @endif

            <!-- Số tiền thanh toán -->
            <div class="order-summary">
                <div style="text-align: center; margin-bottom: 15px;">
                    <span style="background: #e0f2fe; color: #0077b6; padding: 5px 15px; border-radius: 20px; font-weight: bold;">
                        Mã đơn hàng: #{{ $order->order_number ?? $order->id }}
                    </span>
                </div>

                <table width="100%" border="0" cellspacing="0" cellpadding="5">
                    <tr>
                        <td class="label">Người nhận:</td>
                        <td class="value" align="right">{{ $order->name }}</td>
                    </tr>
                    @if(!empty($order->phone))
                    <tr>
                        <td class="label">Số điện thoại:</td>
                        <td class="value" align="right">{{ $order->phone }}</td>
                    </tr>
                    @endif
                    @if(!empty($order->address))
                    <tr>
                        <td class="label">Địa chỉ:</td>
                        <td class="value" align="right">{{ $order->address }}, {{ $order->city }}</td>
                    </tr>
                    @endif
                </table>

                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;">

                <div style="text-align: center;">
                    <p style="margin-bottom: 5px; color: #6c757d;">Số tiền cần thanh toán:</p>
                    <div class="total-amount">{{ number_format($order->total, 0, ',', '.') }} {{ config('payment.currency') }}</div>
                </div>
            </div>

            @if(!empty($order->items) && is_array($order->items))
            <div class="item-list">
                <h3 style="margin-bottom: 15px; color: #0077b6;">Sản phẩm trong đơn hàng</h3>
                @foreach($order->items as $item)
                @php
                    $imageUrl = $item['image'] ?? 'https://via.placeholder.com/90';
                    if (!preg_match('/^https?:\/\//', $imageUrl)) {
                        $imageUrl = asset($imageUrl);
                    }
                @endphp
                <div class="item-row">
                    <img src="{{ $imageUrl }}" alt="{{ $item['name'] ?? 'Sản phẩm' }}">
                    <div class="item-details">
                        <div class="item-name">{{ $item['name'] ?? 'Sản phẩm' }}</div>
                        <div class="item-meta">Số lượng: {{ $item['qty'] ?? 1 }}</div>
                        <div class="item-meta">Giá: {{ number_format($item['price'] ?? 0,0,',','.') }} {{ config('payment.currency') }}</div>
                        @if(!empty($item['type']))
                        <div class="item-meta">Loại: {{ ucfirst($item['type']) }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Thông tin ngân hàng -->
            <div class="bank-info-box">
                <div class="bank-info-title">💳 Thông tin chuyển khoản ngân hàng</div>

                <div class="bank-info-row">
                    <span class="bank-label">Ngân hàng:</span>
                    <span class="bank-value">{{ $bankInfo['name'] }}</span>
                </div>

                <div class="bank-info-row">
                    <span class="bank-label">Số tài khoản:</span>
                    <span class="bank-value" style="font-family: 'Courier New', monospace; letter-spacing: 1px;">
                        {{ $bankInfo['account_number'] }}
                    </span>
                </div>

                <div class="bank-info-row">
                    <span class="bank-label">Chủ tài khoản:</span>
                    <span class="bank-value">{{ $bankInfo['account_holder'] }}</span>
                </div>

                <div class="bank-info-row">
                    <span class="bank-label">Chi nhánh:</span>
                    <span class="bank-value">{{ $bankInfo['branch'] }}</span>
                </div>

                <div class="bank-info-row">
                    <span class="bank-label">Số tiền:</span>
                    <span class="bank-value" style="font-size: 14px; color: #d39e00;">
                        {{ number_format($order->total, 0, ',', '.') }} {{ config('payment.currency') }}
                    </span>
                </div>

                <hr style="border: 0; border-top: 1px solid #b3d9ff; margin: 15px 0;">

                <div class="bank-info-row">
                    <span class="bank-label" style="font-weight: 700; color: #d39e00;">Nội dung chuyển khoản:</span>
                    <span class="bank-value" style="font-family: 'Courier New', monospace; letter-spacing: 1px; color: #d39e00; font-weight: 700;">
                        {{ $paymentCode }}
                    </span>
                </div>
            </div>

            <!-- Cảnh báo -->
            <div class="warning-box">
                ⚠️ <strong>Lưu ý quan trọng:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Vui lòng sử dụng mã thanh toán <strong>{{ $paymentCode }}</strong> trong phần nội dung chuyển khoản</li>
                    <li>Số tiền chuyển phải chính xác: <strong>{{ number_format($order->total, 0, ',', '.') }} {{ config('payment.currency') }}</strong></li>
                    <li>Sau khi chuyển khoản, đơn hàng sẽ được xác nhận trong vòng 2-4 giờ</li>
                    <li>Nếu có bất kỳ vấn đề nào, vui lòng liên hệ: <strong>0377715334</strong></li>
                </ul>
            </div>

            @if(!empty($order->note))
            <div style="font-style: italic; font-size: 13px; color: #666; margin-bottom: 20px;">
                <strong>Ghi chú đơn hàng:</strong> {{ $order->note }}
            </div>
            @endif
        </div>

        <div class="footer">
            <p>Đây là email tự động, vui lòng không phản hồi email này.</p>
            <p>Mọi thắc mắc vui lòng liên hệ: <strong>0377715334</strong></p>
            <p>&copy; 2026 Shop Pet. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
