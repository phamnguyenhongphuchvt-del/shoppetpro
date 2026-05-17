<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng | Shop Pet</title>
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
        .order-box {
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
        .total-price {
            font-size: 20px;
            color: #0077b6;
            font-weight: 800;
            text-align: center;
            margin-top: 15px;
        }
        .footer {
            background-color: #f1f1f1;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #03045e;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">🎉 Đặt hàng thành công!</h1>
            <p style="margin: 10px 0 0; opacity: 0.9;">Cảm ơn bạn đã tin tưởng Shop Pet</p>
        </div>

        <div class="content">
            <p>Xin chào <strong>{{ $order->name }}</strong>,</p>
            <p>Chúng tôi đã nhận được đơn hàng của bạn và đang chuẩn bị để gửi đi sớm nhất có thể.</p>

            <div class="order-box">
                <div style="text-align: center; margin-bottom: 15px;">
                    <span style="background: #e0f2fe; color: #0077b6; padding: 5px 15px; border-radius: 20px; font-weight: bold;">
                        Mã đơn hàng: #{{ $order->id }}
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

                <div class="text-center">
                    <p style="margin-bottom: 5px; color: #6c757d; text-align: center;">Tổng cộng thanh toán:</p>
                    <div class="total-price">{{ number_format($order->total,0,',','.') }} VND</div>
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
                        <div class="item-meta">Giá: {{ number_format($item['price'] ?? 0,0,',','.') }} VND</div>
                        @if(!empty($item['type']))
                        <div class="item-meta">Loại: {{ ucfirst($item['type']) }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            @if(!empty($order->note))
            <div style="font-style: italic; font-size: 13px; color: #666; margin-bottom: 20px;">
                <strong>Ghi chú:</strong> {{ $order->note }}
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