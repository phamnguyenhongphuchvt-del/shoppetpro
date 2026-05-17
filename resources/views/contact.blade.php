@extends('layouts.app')

@section('title', 'Liên hệ | PetSHOP PRO')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* 1. THIẾT LẬP HỆ MÀU Gradient Hồng - Xanh (Cập nhật mới) */
    :root {
        --pet-pink: #ff85a2;           /* Hồng cute như ảnh */
        --pet-pink-hover: #f75c82;    /* Hồng đậm hơn khi hover */
        --pet-blue: #48cae4;           /* Xanh trong ảnh */
        
        /* Gradient Hồng (Trái) - Xanh (Phải) y hệt logo */
        --pet-gradient: linear-gradient(135deg, #ff85a2 0%, #48cae4 100%);
        --pet-shadow: 0 10px 30px rgba(255, 133, 162, 0.2); /* Bóng đổ màu hồng nhạt */
        
        --text-dark: #1e293b;
        --text-secondary: #64748b;
        --bg-light: #fdfbff;
    }

    .contact-page {
        background-color: var(--bg-light);
        font-family: 'Inter', sans-serif;
        color: var(--text-dark);
        line-height: 1.5;
    }

    /* TIÊU ĐỀ */
    .section-title { font-weight: 800; letter-spacing: -1px; font-size: 1.75rem; color: var(--text-dark); }
    .title-underline {
        width: 40px;
        height: 4px;
        background: var(--pet-gradient);
        margin: 8px auto 0;
        border-radius: 50px;
    }

    /* CONTACT WRAPPER SIÊU GỌN */
    .contact-wrapper {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        border: 1px solid #edf2f7;
    }

    /* Bên trái: Thông tin */
    .contact-info-section {
        background: var(--pet-gradient); /* Chuyển nền sang Gradient Hồng-Xanh */
        color: white;
        padding: 2.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.2rem;
        transition: 0.3s ease;
    }
    .info-item:hover { transform: translateX(8px); }

    .info-icon {
        width: 44px;
        height: 44px;
        background: rgba(255,255,255,0.2); /* Nền icon mờ */
        backdrop-filter: blur(5px);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.1rem;
        color: white; /* Icon bên trong màu trắng */
    }

    /* Bên phải: Form */
    .contact-form-section {
        padding: 2.5rem;
        background: white;
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 0.7rem 1rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--pet-pink);
        box-shadow: 0 0 0 3px rgba(255, 133, 162, 0.15);
        background: white;
    }

    /* Nút gửi Gradient */
    .btn-send {
        background: var(--pet-gradient);
        border: none;
        border-radius: 10px;
        padding: 0.8rem;
        font-weight: 700;
        color: white;
        transition: 0.3s;
        font-size: 0.95rem;
        width: 100%;
    }

    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(255, 133, 162, 0.3);
        opacity: 0.95;
    }

    /* Link mạng xã hội mờ nhẹ */
    .social-link {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 1.3rem;
        transition: 0.3s;
    }
    .social-link:hover { color: white; transform: scale(1.1); }

    /* Icon chân trang card (paw) thu nhỏ */
    .bg-icon {
        position: absolute;
        right: -5px;
        bottom: -5px;
        font-size: 80px;
        color: rgba(255,255,255,0.03);
        transform: rotate(-15deg);
        pointer-events: none;
    }

    /* Map decoration thu nhỏ */
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        border: 4px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
</style>

<div class="contact-page">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-800 tracking-widest text-info mb-2" style="font-size: 0.8rem; letter-spacing: 2px;">Kết nối ngay</h6>
            <h2 class="section-title">Chúng tôi luôn lắng nghe bạn</h2>
            <div class="title-underline"></div>
        </div>

        <div class="contact-wrapper">
            <div class="row g-0">
                <div class="col-lg-5">
                    <div class="contact-info-section p-4 p-lg-5">
                        <i class="fas fa-paw bg-icon"></i>
                        <h4 class="fw-bold mb-3">Thông tin liên hệ</h4>
                        <p class="small opacity-75 mb-4" style="max-width: 300px;">
                            Mọi phản hồi của bạn giúp chúng tôi hoàn thiện không gian sống cho các bé hơn.
                        </p>
                        
                        <div class="info-item">
                            <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <div class="small opacity-75">Hotline 24/7</div>
                                <div class="fw-bold">0377 715 334</div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <div class="small opacity-75">Email hỗ trợ</div>
                                <div class="fw-bold fs-6">support@petshoppro.vn</div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <div class="small opacity-75">Địa chỉ</div>
                                <div class="fw-bold small">123 Đường Yêu Thương, TP. HCM</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <a href="https://www.facebook.com/HuuLoine" target="_blank" class="social-link"><i class="fab fa-facebook"></i></a>
                            <a href="https://www.tiktok.com/@huuloii.miio" target="_blank" class="social-link"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-form-section">
                        <h5 class="fw-bold mb-4 text-dark">Gửi phản hồi nhanh</h5>
                        
                        @if(session('message'))
                            <div class="alert alert-success py-2 small">{{ session('message') }}</div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Họ và tên</label>
                                    <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="name@gmail.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Chủ đề</label>
                                    <select name="subject" class="form-select">
                                        <option>Hỗ trợ mua sắm</option>
                                        <option>Tư vấn sức khỏe thú cưng</option>
                                        <option>Khiếu nại dịch vụ</option>
                                        <option>Hợp tác kinh doanh</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Lời nhắn</label>
                                    <textarea name="message" class="form-control" rows="4" placeholder="Bạn cần hỗ trợ gì..." required></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn-send w-100">
                                        Gửi tin nhắn <i class="fa-solid fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 g-4 align-items-center">
            <div class="col-md-7">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5263662659596!2d106.62744412346885!3d10.855384257390847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3175296efb0f5c2d%3A0x27ede4453a32c4ff!2sCao%20%C4%90%E1%BA%B3ng%20K%E1%BB%B9%20Thu%E1%BA%ADt%20-%20Du%20L%E1%BB%8Bch%20S%C3%A0i%20G%C3%B2n!5e0!3m2!1svi!2s!4v1621000000000" 
                    width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-md-5 ps-md-4">
                <div class="d-flex gap-3 mb-4">
                    <div class="text-pink fs-3" style="color: var(--pet-pink)"><i class="fa-solid fa-shield-dog"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Cam kết bảo mật</h6>
                        <p class="text-muted small mb-0">Mọi thông tin cá nhân của bạn sẽ được bảo mật theo chính sách quyền riêng tư.</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="text-pink fs-3" style="color: var(--pet-pink)"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Giờ mở cửa</h6>
                        <p class="text-muted small mb-0">
                            Thứ 2 - Thứ 7: 08:00 - 21:00<br>
                            Chủ nhật: 09:00 - 18:00
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection