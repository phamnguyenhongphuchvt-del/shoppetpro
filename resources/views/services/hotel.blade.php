@extends('layouts.app')

@section('content')
<style>
    /* Card design */
    .hotel-card {
        border: none;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        background: #fff;
    }

    .hotel-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
    }

    /* Tối ưu hiển thị ảnh */
    .hotel-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 250px;
    }

    .hotel-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .hotel-card:hover .hotel-img {
        transform: scale(1.1);
    }

    /* Button & Badge */
    .btn-zalo {
        background: linear-gradient(45deg, #0068ff, #00c6ff);
        border: none;
        border-radius: 50px;
        font-weight: 600;
        padding: 15px 40px;
        color: white !important;
    }

    .price-badge {
        background-color: #f0f7ff;
        padding: 8px 20px;
        border-radius: 50px;
        border: 1px solid #d1e7ff;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge rounded-pill bg-light text-primary px-3 py-2 mb-3 border">LUXURY CARE</span>
        <h1 class="display-5 fw-bold text-dark">🏨 Khách Sạn Thú Cưng</h1>
        <p class="text-muted">Nâng niu từng khoảnh khắc nghỉ dưỡng của Boss</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card hotel-card shadow-sm h-100">
                <div class="hotel-img-wrapper">
                    <img src="https://images.pexels.com/photos/4587995/pexels-photo-4587995.jpeg?auto=compress&cs=tinysrgb&w=800" class="hotel-img" alt="Standard Room">
                </div>
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold">Phòng Tiêu Chuẩn</h5>
                    <p class="text-muted small">Môi trường sạch sẽ, thân thiện, đầy đủ đồ chơi cho Boss.</p>
                    <div class="price-badge mt-3">
                        <span class="text-primary fw-bold fs-5">150.000đ</span> <small class="text-muted">/ ngày</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card hotel-card shadow-sm h-100 border-primary border-1">
                <div class="hotel-img-wrapper">
                    <div class="position-absolute top-0 start-0 m-3 badge bg-danger shadow" style="z-index: 2;">PHỔ BIẾN</div>
                    <img src="https://images.pexels.com/photos/373467/pexels-photo-373467.jpeg?auto=compress&cs=tinysrgb&w=800" class="hotel-img" alt="VIP Room">
                </div>
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold text-primary">Phòng VIP</h5>
                    <p class="text-muted small">Phòng riêng máy lạnh, nệm êm và Camera theo dõi 24/7.</p>
                    <div class="price-badge mt-3" style="background: #e7f1ff;">
                        <span class="text-primary fw-bold fs-5">300.000đ</span> <small class="text-muted">/ ngày</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card hotel-card shadow-sm h-100">
                <div class="hotel-img-wrapper">
                    <img src="https://images.pexels.com/photos/3299905/pexels-photo-3299905.jpeg?auto=compress&cs=tinysrgb&w=800" class="hotel-img" alt="Luxury Room">
                </div>
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold">Phòng Luxury</h5>
                    <p class="text-muted small">Chế độ chăm sóc đặc biệt, Spa và thực đơn riêng biệt.</p>
                    <div class="price-badge mt-3">
                        <span class="text-primary fw-bold fs-5">500.000đ</span> <small class="text-muted">/ ngày</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="https://zalo.me/0377715334" target="_blank" class="btn btn-zalo shadow-lg">
            <i class="bi bi-chat-dots-fill me-2"></i>Đặt phòng & Tư vấn ngay
        </a>
    </div>
</div>
@endsection