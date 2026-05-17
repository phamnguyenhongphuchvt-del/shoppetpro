@extends('layouts.app')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* 2. THIẾT LẬP BIẾN & CORE */
    :root {
        --pet-pink: #ff85a2;
        --pet-pink-hover: #f75c82;
        --pet-blue: #48cae4;
        --pet-gradient: linear-gradient(135deg, #ff85a2 0%, #48cae4 100%);
        --pet-shadow: 0 15px 35px rgba(255, 133, 162, 0.2);
        --text-dark: #2d3436;
        --bg-light: #fdfbff;
    }

    .pet-service-page {
        background-color: var(--bg-light);
        font-family: 'Inter', -apple-system, sans-serif; /* Sửa lỗi font tại đây */
        color: var(--text-dark);
        line-height: 1.6;
    }

    /* 3. TIÊU ĐỀ */
    .section-title {
        font-weight: 800;
        letter-spacing: -1px;
        color: var(--text-dark);
    }

    .title-underline {
        width: 80px;
        height: 6px;
        background: var(--pet-gradient);
        margin: 15px auto 0;
        border-radius: 50px;
    }

    /* 4. INTRO CARD VIPRO */
    .intro-card {
        background: #fff;
        border: none;
        border-radius: 24px;
        box-shadow: var(--pet-shadow);
        border-left: 8px solid var(--pet-pink);
        transition: all 0.4s ease;
    }

    .intro-heading {
        color: var(--pet-pink-hover);
        font-weight: 800;
        font-size: 1.75rem;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-list li {
        margin-bottom: 15px;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .feature-list i {
        background: rgba(72, 202, 228, 0.15);
        color: var(--pet-blue);
        padding: 8px;
        border-radius: 10px;
        margin-right: 12px;
        font-size: 0.9rem;
    }

    .check-in-note {
        background: linear-gradient(to right, rgba(72, 202, 228, 0.05), rgba(255, 133, 162, 0.05));
        border-radius: 20px;
        padding: 25px;
        border: 2px dashed rgba(72, 202, 228, 0.3);
    }

    /* 5. SERVICE CARD NÂNG CẤP */
    .service-card {
        background: #fff;
        border: none;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
    }

    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: var(--pet-shadow);
    }

    .service-img-wrapper {
        position: relative;
        height: 240px;
        overflow: hidden;
    }

    .service-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .service-card:hover .service-img {
        transform: scale(1.15);
    }

    .price-tag {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(5px);
        color: var(--pet-pink-hover);
        padding: 6px 16px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* 6. BUTTONS */
    .btn-booking {
        background: var(--pet-gradient);
        color: white !important;
        border: none;
        padding: 14px 30px;
        border-radius: 50px;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(255, 133, 162, 0.3);
        transition: 0.3s;
    }

    .btn-booking:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 25px rgba(255, 133, 162, 0.5);
    }

    .btn-detail {
        color: var(--pet-pink-hover);
        text-decoration: none;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-detail i {
        transition: 0.3s;
    }

    .btn-detail:hover i {
        transform: translateX(5px);
    }

    .bg-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 150px;
        color: rgba(255, 133, 162, 0.05);
        transform: rotate(-15deg);
        pointer-events: none;
    }
    .btn-booking {
        position: relative;
        z-index: 9999;
        pointer-events: auto;
    }
</style>

<div class="pet-service-page">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title display-5">Dịch vụ của chúng tôi</h2>
            <div class="title-underline"></div>
            <p class="text-muted mt-3">Mang lại niềm vui và sự thoải mái tuyệt vời nhất cho thú cưng của bạn</p>
        </div>

        <div class="intro-card mb-5 position-relative" data-aos="zoom-in">
            <div class="intro-content p-4 p-md-5">
                <i class="fas fa-paw bg-icon"></i>
                <h4 class="intro-heading mb-4"> THIÊN ĐƯỜNG CHĂM SÓC THÚ CƯNG </h4>
                
                <p class="intro-subtext mb-4 fs-5">
                    Bạn đang tìm một nơi uy tín – sạch sẽ – tận tâm để chăm sóc cho boss? 
                    Hãy để chúng tôi mang đến trải nghiệm spa & chăm sóc đẳng cấp 
                </p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <ul class="feature-list">
                            <li><i class="fas fa-bath"></i> Tắm rửa sạch sẽ, thơm tho (Sản phẩm an toàn)</li>
                            <li><i class="fas fa-cut"></i> Cắt tỉa lông chuyên nghiệp, tạo kiểu xinh</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="feature-list">
                            <li><i class="fas fa-hand-holding-heart"></i> Vệ sinh toàn diện: tai, móng, răng miệng</li>
                            <li><i class="fas fa-home"></i> Dịch vụ gửi thú cưng (Thoáng mát như ở nhà)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="check-in-note d-flex align-items-center flex-wrap justify-content-between gap-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 shadow-sm me-3">
                            <i class="fas fa-camera-retro text-pink fa-lg" style="color: var(--pet-pink)"></i>
                        </div>
                        <p class="mb-0">Các bé còn được <strong>check-in xinh xắn</strong> sau khi làm đẹp nữa nha 😍</p>
                    </div>

                    <div class="d-flex gap-2 align-items-center">
                        <a href="{{ route('services.medical') }}" class="btn btn-booking">
                            <i class="fas fa-user-doctor me-2"></i> Y Tế
                        </a>

                        <a href="{{ route('services.safety') }}" class="btn btn-booking">
                            <i class="fas fa-shield-alt me-2"></i> An toàn
                        </a>

                        <a href="{{ route('services.fast') }}" class="btn btn-booking">
                            <i class="fas fa-bolt me-2"></i> Nhanh chóng
                        </a>

                        <a href="https://zalo.me/0377715334" class="btn btn-booking">
                            <i class="fab fa-facebook-messenger me-2"></i> Đặt lịch ngay cho Boss
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($services as $s)
                <div class="col-md-6 col-lg-4">
                    <div class="service-card shadow-sm">
                        <div class="service-img-wrapper">
                            @if($s->image)
                                <img src="{{ asset($s->image) }}" class="service-img" alt="{{ $s->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=800&q=80" class="service-img" alt="Pet Service">
                            @endif
                            <div class="price-tag">
                                {{ number_format($s->price, 0, ',', '.') }}đ
                            </div>
                        </div>
                        
                        <div class="service-info p-4">
                            <h5 class="fw-bold mb-2">{{ $s->title }}</h5>
                            <p class="text-muted small mb-4" style="height: 4.5em; overflow: hidden;">
                                {{ Str::limit($s->description, 100, '...') }}
                            </p>
                            <div class="pt-3 border-top">
                                <a href="{{ route('services.show', $s->id) }}" class="btn-detail">
                                    <span>Xem chi tiết dịch vụ</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm">
                        <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" width="100" class="mb-3 opacity-50">
                        <p class="text-muted fw-bold">Dữ liệu dịch vụ đang được cập nhật...</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection