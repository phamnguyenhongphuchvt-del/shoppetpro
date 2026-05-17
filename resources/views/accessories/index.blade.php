@extends('layouts.app')

@section('title', 'Cửa hàng Phụ kiện & Thức ăn Cao cấp')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">

@push('nav-extra')
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('cart.index') }}" class="cart-icon-wrapper position-relative text-decoration-none">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle" 
                  style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; border: 2px solid #fff; background: var(--pet-pink);">{{ count(session('cart', [])) }}</span>
        </a>
    </div>
@endpush

<div class="shop-content-wrapper bg-light-pattern py-5">
    <div class="container mb-5 text-center mt-3">
        <span class="badge badge-pet-soft mb-2 px-4 py-2 rounded-pill text-uppercase tracking-wider fw-bold">Best for Pets</span>
        <h1 class="display-4 fw-black text-dark-blue">Phụ kiện <span class="text-gradient-pet">&</span> Thức ăn</h1>
        <div class="mx-auto mt-3 divider-pet-horizontal"></div>
        <p class="lead text-muted-blue mt-3 col-lg-7 mx-auto">Khám phá bộ sưu tập sản phẩm cao cấp, an toàn và đầy phong cách dành riêng cho người bạn nhỏ của bạn.</p>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
            @forelse($items as $it)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="modern-product-card">
                    <div class="card-visual-container">
                        <span class="status-badge badge-new">Mới</span>
                        <img src="{{ $it->image ?? '/images/default-product.jpg' }}" alt="{{ $it->name }}" class="product-image">
                        
                        <div class="visual-hover-overlay">
                            <a href="/accessories/{{ $it->id }}" class="view-details-btn">
                                <i class="bi bi-search me-2"></i> Chi tiết
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-details">
                        <span class="category-tag text-pet-pink">Phụ kiện cao cấp</span>
                        <h3 class="product-title-text">{{ $it->name }}</h3>
                        
                        <div class="card-footer-action pt-3 mt-2 border-top border-light">
                            <div class="price-box-light">
                                <span class="price-number">{{ number_format($it->price, 0, ',', '.') }}</span>
                                <span class="price-currency">₫</span>
                            </div>
                            
                            <form action="{{ route('accessories.addToCart', $it->id) }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="qty" value="1">
                                <button class="btn-circle-add shadow-pet-soft" title="Thêm vào giỏ hàng">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-5 text-center">
                <div class="empty-state-card shadow-sm rounded-4 bg-white p-5 border border-light">
                    <i class="bi bi-dropbox display-2 text-pet-soft opacity-50"></i>
                    <p class="text-muted-blue fs-5 mt-4">Cửa hàng đang được cập nhật sản phẩm mới.</p>
                    <p class="text-muted small">Vui lòng quay lại sau ít phút hoặc liên hệ hỗ trợ.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<footer class="footer-light-mode pt-5 mt-5">
    <div class="container">
        <div class="newsletter-card-light p-4 p-md-5 mb-5 shadow-sm border border-light">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 text-center text-lg-start">
                    <h3 class="text-dark-blue fw-extrabold mb-1">Đăng ký nhận <span class="text-pet-pink">ưu đãi 15%</span></h3>
                    <p class="text-muted-blue mb-0">Cập nhật xu hướng và mã giảm giá mới nhất dành cho thú cưng.</p>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-input-group d-flex p-1 rounded-pill bg-white border">
                        <input type="email" class="form-control border-0 px-4 rounded-pill bg-transparent" placeholder="Email của bạn...">
                        <button type="submit" class="btn btn-subscribe-light rounded-pill px-4">Đăng ký</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="footer-main-links pb-4 border-top border-light pt-5">
            <div class="row text-dark-blue gy-4">
                <div class="col-md-4">
                    <h4 class="fw-bold mb-4 text-dark-blue">PETSHOP <span class="text-pet-pink">PRO</span></h4>
                    <p class="text-muted-blue small pe-lg-5">Thương hiệu uy tín cung cấp giải pháp chăm sóc thú cưng toàn diện, an toàn và đẳng cấp.</p>
                </div>
                <div class="col-md-4 text-md-center">
                    <h5 class="mb-4 fw-semibold text-dark-blue">Kết nối cộng đồng</h5>
                    <div class="d-flex justify-content-md-center gap-3">
                        <a href="https://www.facebook.com/HuuLoine" target="_blank" class="social-icon-light">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.tiktok.com/@huuloii.miio" target="_blank" class="social-icon-light">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="mb-4 fw-semibold text-dark-blue">Liên hệ hỗ trợ</h5>
                    <p class="text-pet-pink fw-extrabold fs-4 mb-1">0377 715 334</p>
                    <p class="text-muted-blue small">support@petshoppro.vn</p>
                </div>
            </div>
            <hr class="mt-5 border-light">
            <p class="text-center small text-muted-blue opacity-75 mb-0">© 2026 PetShop Pro. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap');

    :root {
        --pure-white: #ffffff;
        --light-bg: #fdfbff; /* Nền hơi ánh hồng cực nhạt */
        --dark-blue: #1e293b;
        --muted-blue: #64748b;
        
        /* 1. MÀU SẮC CHỦ ĐẠO TỪ LOGO */
        --pet-pink: #ff85a2;
        --pet-blue: #48cae4;
        --pet-gradient: linear-gradient(135deg, #ff85a2 0%, #48cae4 100%);
        --pet-soft-pink: rgba(255, 133, 162, 0.1);
    }

    body { background-color: var(--light-bg); font-family: 'Montserrat', sans-serif; color: var(--dark-blue); }

    /* Typography & Header */
    .bg-light-pattern { background-color: #fdfbff; background-image: radial-gradient(#ffe4ea 0.5px, #fdfbff 0.5px); background-size: 20px 20px; }
    .text-gradient-pet { background: var(--pet-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; }
    .text-pet-pink { color: var(--pet-pink); }
    .badge-pet-soft { background-color: var(--pet-soft-pink); color: var(--pet-pink); border: 1px solid rgba(255, 133, 162, 0.2); }
    .divider-pet-horizontal { width: 60px; height: 5px; background: var(--pet-gradient); border-radius: 10px; }
    .fw-black { font-weight: 900; }
    .fw-extrabold { font-weight: 800; }

    /* Modern Product Card */
    .modern-product-card {
        background: var(--pure-white);
        border-radius: 20px;
        padding: 15px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid #f1f5f9;
        height: 100%;
        position: relative;
    }
    .modern-product-card:hover {
        transform: translateY(-8px);
        border-color: var(--pet-pink);
        box-shadow: 0 15px 30px rgba(255, 133, 162, 0.1);
    }

    .card-visual-container {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: #fdfdfe;
        aspect-ratio: 1/1;
    }
    .product-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
    .modern-product-card:hover .product-image { transform: scale(1.08); }

    .status-badge {
        position: absolute; top: 12px; left: 12px; z-index: 2;
        font-size: 0.7rem; font-weight: 800; text-transform: uppercase; padding: 4px 12px; border-radius: 50px;
    }
    .badge-new { background-color: var(--dark-blue); color: var(--pure-white); }

    .visual-hover-overlay {
        position: absolute; inset: 0; background: rgba(255, 133, 162, 0.05); backdrop-filter: blur(3px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: all 0.4s ease; transform: translateY(10px);
    }
    .modern-product-card:hover .visual-hover-overlay { opacity: 1; transform: translateY(0); }
    
    .view-details-btn {
        background: var(--pure-white); color: var(--pet-pink);
        border-radius: 50px; padding: 8px 20px; text-decoration: none; font-size: 0.85rem; font-weight: 700;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: 0.3s;
    }
    .view-details-btn:hover { background: var(--pet-pink); color: var(--pure-white); }

    .card-details { padding: 15px 5px 5px; }
    .category-tag { font-size: 0.65rem; font-weight: 800; text-uppercase; letter-spacing: 1px; color: var(--pet-blue); }
    .product-title-text { color: var(--dark-blue); font-size: 1.05rem; font-weight: 700; margin-top: 5px; height: 2.6em; overflow: hidden; line-height: 1.3; }

    .card-footer-action { display: flex; justify-content: space-between; align-items: center; }
    .price-box-light { color: var(--dark-blue); }
    .price-number { font-size: 1.3rem; font-weight: 900; background: var(--pet-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .price-currency { color: var(--muted-blue); margin-left: 1px; font-weight: 600; font-size: 0.9rem; -webkit-text-fill-color: initial; }

    /* Nút thêm vào giỏ Gradient */
    .btn-circle-add {
        background: var(--pet-gradient); border: none; width: 44px; height: 44px;
        border-radius: 50%; color: var(--pure-white); font-size: 1.2rem; transition: 0.3s;
        display: flex; align-items: center; justify-content: center;
    }
    .btn-circle-add:hover { transform: scale(1.15) rotate(15deg); box-shadow: 0 5px 15px rgba(255, 133, 162, 0.4); }
    .shadow-pet-soft { box-shadow: 0 4px 12px rgba(255, 133, 162, 0.2); }

    /* Footer */
    .footer-light-mode { background: #fff; border-top: 1px solid #f1f5f9; }
    .newsletter-card-light { background: #fff; border-radius: 25px; }
    .btn-subscribe-light {
        background: var(--dark-blue); color: var(--pure-white); font-weight: 700; font-size: 0.9rem; transition: 0.3s;
    }
    .btn-subscribe-light:hover { background: var(--pet-pink); transform: scale(1.05); }

    .social-icon-light {
        width: 40px; height: 40px; background: #f8fafc;
        border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--dark-blue);
        transition: 0.3s; text-decoration: none; border: 1px solid #f1f5f9;
    }
    .social-icon-light:hover { background: var(--pet-gradient); color: var(--pure-white); transform: translateY(-3px); border-color: transparent; }

    .text-pet-soft { color: var(--pet-pink); opacity: 0.4; }
</style>
@endsection