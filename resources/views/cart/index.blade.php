<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giỏ hàng | Shop Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #0077b6;
            --secondary-blue: #00b4d8;
            --light-bg: #f0f7fa;
            --navy: #03045e;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Quicksand', sans-serif;
            color: #444;
        }

        .cart-title {
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 30px;
        }

        /* Danh sách sản phẩm */
        .cart-item {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            background: #fff;
            border: 1px solid rgba(0, 119, 182, 0.1);
        }

        .cart-item:hover {
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.08);
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            background: var(--light-bg);
        }

        /* Cột thông tin thanh toán */
        .checkout-sidebar {
            background: #fff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(3, 4, 94, 0.05);
            position: sticky;
            top: 20px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--navy);
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            background-color: #fbfcfd;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.1);
            border-color: var(--secondary-blue);
        }

        /* Nút bấm */
        .btn-checkout {
            background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
            filter: brightness(1.1);
        }

        .empty-cart-card {
            border-radius: 20px;
            border: none;
            padding: 60px !important;
        }

        .price-text {
            color: var(--primary-blue);
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Trang chủ</a></li>
            <li class="breadcrumb-item active text-primary fw-bold" aria-current="page">Giỏ hàng</li>
        </ol>
    </nav>

    @if(session('message'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('message') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
        </div>
    @endif

    @if(session('removed_items') && count(session('removed_items')) > 0)
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="d-flex align-items-start">
                <i class="fa-solid fa-triangle-exclamation me-3 mt-1"></i>
                <div style="flex: 1;">
                    <h5 class="mb-2"><strong>⚠️ Thông báo: Sản phẩm không còn khả dụng</strong></h5>
                    <p class="mb-2 small">Các sản phẩm sau đây đã được loại bỏ khỏi giỏ hàng của bạn vì chúng không còn sẵn:</p>
                    <ul class="mb-0 small" style="padding-left: 20px;">
                        @foreach(session('removed_items') as $item)
                            <li>
                                <strong>{{ $item['name'] }}</strong>
                                @if($item['reason'] == 'deleted')
                                    - Sản phẩm đã bị xóa khỏi cửa hàng
                                @elseif($item['reason'] == 'unavailable')
                                    - Sản phẩm hiện không khả dụng
                                @elseif($item['reason'] == 'sold')
                                    - Sản phẩm đã hết hàng
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 mb-0 text-muted small">
                        Email thông báo chi tiết đã được gửi tới: <strong>{{ auth()->user()->email ?? 'email của bạn' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    @endif

    <h2 class="cart-title"><i class="fa-solid fa-cart-shopping me-2"></i>Giỏ hàng của bạn</h2>

    @if(empty($cart))
        <div class="card empty-cart-card text-center shadow-sm">
            <div class="mb-4">
                <i class="fa-solid fa-basket-shopping fa-5x text-light" style="color: #dee2e6 !important;"></i>
            </div>
            <h4>Giỏ hàng đang trống</h4>
            <p class="text-muted">Có vẻ như bạn chưa chọn được người bạn bốn chân nào.</p>
            <div class="mt-3">
                <a href="/pets" class="btn btn-primary px-4 py-2 rounded-pill">Tiếp tục mua sắm</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                    <span class="text-muted">{{ count($cart) }} sản phẩm</span>
                    <a href="/pets" class="text-decoration-none small fw-bold"><i class="fa-solid fa-plus me-1"></i>Thêm sản phẩm</a>
                </div>

                @foreach($cart as $item)
                @php
                    $imageUrl = $item['image'] ?? 'https://via.placeholder.com/80';
                    if (!preg_match('/^https?:\/\//', $imageUrl)) {
                        $imageUrl = asset($imageUrl);
                    }
                @endphp
                <div class="card cart-item p-3">
                    <div class="d-flex align-items-center">
                        <img src="{{ $imageUrl }}" class="product-img me-3" alt="pet">
                        
                        <div class="flex-grow-1">
                            <h5 class="mb-1 fw-bold text-dark">{{ $item['name'] }}</h5>

                            @if(isset($item['stock']))
                                <form action="{{ route('cart.update', $item['key'] ?? $item['id']) }}" method="POST" class="d-flex align-items-center gap-2 mb-1">
                                    @csrf
                                    <label class="text-muted small mb-0">Số lượng:</label>
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $item['stock'] }}" class="form-control form-control-sm" style="width: 90px;">
                                    <button class="btn btn-sm btn-outline-primary">Cập nhật</button>
                                </form>
                                <p class="text-muted small mb-0">Tối đa còn <strong>{{ $item['stock'] }}</strong></p>
                            @else
                                <p class="text-muted small mb-0">Số lượng: <span class="badge bg-light text-dark border">{{ $item['qty'] }}</span></p>
                            @endif
                        </div>

                        <div class="text-end">
                            <div class="price-text mb-2">{{ number_format($item['price'], 0, ',', '.') }} VND</div>
                            <form action="{{ route('cart.remove', $item['key'] ?? $item['id']) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger border-0">
                                    <i class="fa-regular fa-trash-can me-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card checkout-sidebar p-4 shadow-sm">
                    <h5 class="fw-bold mb-4">Thông tin đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <span>{{ number_format($total, 0, ',', '.') }} VND</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Phí vận chuyển:</span>
                        <span class="text-success small">Miễn phí</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">Tổng cộng:</span>
                        <h4 class="price-text mb-0">{{ number_format($total, 0, ',', '.') }} VND</h4>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input name="name" class="form-control" placeholder="Nhập tên người nhận" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" placeholder="Email của bạn" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input name="phone" type="tel" class="form-control" placeholder="Số điện thoại" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ chi tiết</label>
                            <input name="address" class="form-control" placeholder="Số nhà, tên đường..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tỉnh / Thành phố</label>
                            <input name="city" class="form-control" placeholder="Ví dụ: TP. Hồ Chí Minh">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ghi chú giao hàng</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Giao vào giờ hành chính..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-checkout w-100 shadow-sm">
                            XÁC NHẬN ĐẶT HÀNG <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="20" class="me-2 opacity-50" alt="paypal">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="20" class="opacity-50" alt="mastercard">
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>