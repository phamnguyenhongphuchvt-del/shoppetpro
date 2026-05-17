<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán thành công | Shop Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #0077b6;
            --secondary-blue: #00b4d8;
            --success-color: #2ecc71;
            --navy: #03045e;
            --light-bg: #f0f7fa;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .success-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 119, 182, 0.1);
            background: #fff;
            overflow: hidden;
            max-width: 600px;
            margin: auto;
        }

        /* Phần đầu rực rỡ */
        .success-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            padding: 40px 20px;
            color: white;
            text-align: center;
        }

        .check-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            border: 4px solid #fff;
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }

        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Thông tin chi tiết */
        .order-info-box {
            background: #f8fbfe;
            border-radius: 15px;
            border: 1px dashed var(--secondary-blue);
            padding: 20px;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.9rem;
            width: 120px;
            display: inline-block;
        }

        .info-value {
            font-weight: 600;
            color: var(--navy);
        }

        .order-id-badge {
            background: var(--light-bg);
            color: var(--primary-blue);
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .total-price {
            font-size: 1.5rem;
            color: var(--primary-blue);
            font-weight: 700;
        }

        .btn-home {
            background: var(--navy);
            color: white;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
        }

        .btn-home:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
        }

        .shipping-step {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            position: relative;
        }
        
        .shipping-step::before {
            content: "";
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            background: #fff;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            border: 2px solid var(--secondary-blue);
            color: var(--secondary-blue);
        }
        
        .step-item.active {
            background: var(--secondary-blue);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card success-card shadow">
        <div class="success-header">
            <div class="check-icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 class="fw-bold mb-0">Đặt hàng thành công!</h2>
            <p class="opacity-75 mb-0 mt-2">Đơn hàng của bạn đã được hệ thống ghi nhận</p>
        </div>

        <div class="card-body p-4 p-md-5">
            <p class="text-center mb-4">
                Cảm ơn <strong>{{ $order->name }}</strong>, chúng tôi sẽ sớm liên hệ với bạn để xác nhận đơn hàng qua email <strong>{{ $order->email }}</strong>.
            </p>

            <div class="shipping-step">
                <div class="step-item active"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="step-item"><i class="fa-solid fa-box"></i></div>
                <div class="step-item"><i class="fa-solid fa-truck"></i></div>
                <div class="step-item"><i class="fa-solid fa-house-chimney"></i></div>
            </div>

            <div class="order-info-box mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-bold">THÔNG TIN ĐƠN HÀNG</span>
                    <span class="order-id-badge">#{{ $order->id }}</span>
                </div>

                <div class="mb-2">
                    <span class="info-label">Người nhận:</span>
                    <span class="info-value">{{ $order->name }}</span>
                </div>

                @if(!empty($order->phone))
                <div class="mb-2">
                    <span class="info-label">Số điện thoại:</span>
                    <span class="info-value">{{ $order->phone }}</span>
                </div>
                @endif

                @if(!empty($order->address))
                <div class="mb-2">
                    <span class="info-label">Địa chỉ:</span>
                    <span class="info-value">{{ $order->address }}, {{ $order->city }}</span>
                </div>
                @endif

                @if(!empty($order->note))
                <div class="mb-2 mt-3 p-2 bg-white rounded border">
                    <small class="text-muted d-block">Ghi chú:</small>
                    <span class="small">{{ $order->note }}</span>
                </div>
                @endif
            </div>

            <div class="text-center mb-4">
                <p class="text-muted mb-1 small">Số tiền thanh toán</p>
                <div class="total-price">{{ number_format($order->total,0,',','.') }} VND</div>
            </div>

            <div class="mb-4 p-4 rounded-4 bg-light border">
                <h5 class="fw-bold text-dark mb-3">Thông tin thanh toán chuyển khoản</h5>
                <p class="mb-2"><strong>Ngân hàng:</strong> {{ config('payment.bank.name') }}</p>
                <p class="mb-2"><strong>Số tài khoản:</strong> {{ config('payment.bank.account_number') }}</p>
                <p class="mb-2"><strong>Chủ tài khoản:</strong> {{ config('payment.bank.account_holder') }}</p>
                <p class="mb-2"><strong>Nội dung chuyển khoản:</strong> <span class="text-primary fw-bold">{{ $order->payment_code }}</span></p>
                <p class="mb-0 small text-muted">Vui lòng chuyển đúng số tiền: <strong>{{ number_format($order->total,0,',','.') }} {{ config('payment.currency') }}</strong></p>
            </div>

            @if(!empty($qrUrl))
            <div class="mb-4 p-4 rounded-4 bg-white border text-center">
                <h5 class="fw-bold text-dark mb-3">QR code thanh toán</h5>
                <img src="{{ $qrUrl }}" alt="QR thanh toán" class="img-fluid mx-auto" style="max-width: 320px;">
                <p class="small text-muted mt-3 mb-0">Quét QR để sao chép nội dung chuyển khoản nhanh chóng.</p>
            </div>
            @endif

            <div class="d-grid gap-2">
                <a href="/pets" class="btn btn-home">
                    <i class="fa-solid fa-basket-shopping me-2"></i>Tiếp tục mua sắm
                </a>
                <button onclick="window.print()" class="btn btn-link text-muted btn-sm text-decoration-none">
                    <i class="fa-solid fa-print me-1"></i> In hóa đơn
                </button>
            </div>
        </div>

        <div class="card-footer bg-light border-0 py-3 text-center">
            <small class="text-muted">Bạn có thắc mắc? <a href="#" class="text-primary text-decoration-none">Liên hệ: 0377715334</a></small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>