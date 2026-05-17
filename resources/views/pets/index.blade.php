<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PetSHOP PRO | Ultra Premium</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* 1. THIẾT LẬP LẠI HỆ MÀU HỒNG - XANH Y HỆT LOGO */
        :root {
            --pet-pink: #ff85a2;
            --pet-blue: #48cae4;
            --primary-gradient: linear-gradient(135deg, #ff85a2 0%, #48cae4 100%);
            --glass-bg: rgba(255, 255, 255, 0.7);
            --surface-color: #ffffff;
            --bg-color: #f8fafc;
            --text-main: #1e293b;
            --accent: #48cae4; /* Màu nhấn là xanh dương */
        }

        body { 
            background: radial-gradient(circle at top right, #fff5f7 0%, #f0f9ff 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            letter-spacing: -0.01em;
            min-height: 100vh;
        }

        /* --- Scrollbar hồng nhạt --- */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #ffcfd9; border-radius: 10px; }

        /* --- Navbar --- */
        .navbar {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1rem 0;
        }

        .cart-icon-wrapper {
            background: white;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(255, 133, 162, 0.1);
            cursor: pointer;
            transition: 0.3s;
            color: var(--pet-pink);
        }
        .cart-icon-wrapper:hover { transform: scale(1.1); color: var(--pet-blue); }

        /* --- Hero Section --- */
        .page-header { padding: 60px 0 40px; }

        /* --- Pet Card --- */
        .pet-card { 
            border: none;
            border-radius: 30px;
            background: var(--surface-color);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        
        .pet-card:hover { 
            transform: translateY(-12px);
            box-shadow: 0 30px 60px rgba(72, 202, 228, 0.15);
            border-color: rgba(72, 202, 228, 0.2);
        }

        .pet-img-wrapper {
            height: 280px;
            margin: 12px;
            border-radius: 22px;
            overflow: hidden;
            position: relative;
        }
        
        .pet-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }
        .pet-card:hover .pet-img-wrapper img { transform: scale(1.1); }

        /* Badge Status */
        .status-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 800;
            z-index: 2;
            text-transform: uppercase;
        }
        .bg-available { background: #e0faff; color: #0077b6; border: 1px solid #caf0f8; }
        .bg-sold-out { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        /* Content Area */
        .price-tag { 
            font-size: 1.6rem;
            font-weight: 800; 
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .pet-type {
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.1em;
            color: var(--pet-blue);
            margin-bottom: 0.4rem;
            display: block;
        }

        /* Buttons */
        .btn-action {
            height: 50px;
            border-radius: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .btn-buy {
            background: var(--primary-gradient);
            color: white;
            border: none;
            box-shadow: 0 8px 20px rgba(255, 133, 162, 0.25);
        }
        .btn-buy:hover {
            box-shadow: 0 12px 25px rgba(255, 133, 162, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        .btn-view {
            background: #fff;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }
        .btn-view:hover {
            background: #fdfbff;
            color: var(--pet-pink);
            border-color: var(--pet-pink);
        }

        /* Logo Text Style */
        .logo-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .btn-back:hover { color: var(--pet-pink); transform: translateX(-5px); }

        .sold { opacity: 0.7; filter: grayscale(0.5); }
    </style>
</head>
<body>

@push('nav-extra')
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('cart.index') }}" class="cart-icon-wrapper position-relative text-decoration-none">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle" 
                  style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; border: 2px solid #fff; background: var(--pet-pink);">{{ count(session('cart', [])) }}</span>
        </a>
        <form action="{{ route('pets') }}" method="GET" class="d-flex align-items-center d-none d-md-flex">
            <input name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm shadow-sm" placeholder="Tìm người bạn mới..." style="width:200px; border-radius: 10px;" />
            <button class="btn btn-sm ms-2" type="submit" style="color: var(--pet-blue)"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
@endpush

@include('partials.navbar')

    <div class="container">
        <header class="page-header">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <button class="btn-back mb-2" onclick="history.back()" style="border:none; background:none; color:#94a3b8; font-weight:600; transition:0.3s;">
                        <i class="fa-solid fa-arrow-left-long me-2"></i> Trở lại
                    </button>
                    <h1 class="display-4 fw-800 mb-2" style="font-weight: 800; color: #1e293b;">Bộ sưu tập<span class="logo-text"> Thú Cưng</span></h1>
                    <p class="text-muted lead mb-0">Nâng tầm trải nghiệm tìm kiếm người bạn đồng hành mới.</p>
                </div>
                <div class="col-lg-5 text-lg-end d-none d-lg-block">
                    <div class="d-inline-flex align-items-center px-4 py-2 bg-white rounded-pill shadow-sm border">
                        <span class="text-muted fw-500">Tìm thấy <strong style="color: var(--pet-pink)">{{ count($pets) }}</strong> kết quả</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="row g-4 pb-5">
            @foreach($pets as $p)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card pet-card h-100 {{ $p->status == 'sold' ? 'sold' : '' }}">
                        <div class="pet-img-wrapper">
                            <span class="status-badge {{ $p->status == 'available' ? 'bg-available' : 'bg-sold-out' }}">
                                <i class="fa-solid {{ $p->status == 'available' ? 'fa-check-circle' : 'fa-circle-xmark' }} me-1"></i>
                                {{ $p->status == 'available' ? 'Có sẵn' : 'Đã bán' }}
                            </span>
                            
                            @php $petImage = $p->images?->first()?->image ?? $p->image ?? null; @endphp
                            @if(!empty($petImage))
                                <img src="{{ asset($petImage) }}" alt="{{ $p->name }}" loading="lazy">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                    <i class="fa-solid fa-paw fa-3x text-secondary opacity-25"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-body p-4 pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="pet-type">{{ $p->type }}</span>
                                    <h3 class="h5 fw-700 mb-0">{{ $p->name }}</h3>
                                </div>
                                <div class="small bg-light px-2 py-1 rounded-2" style="color: #f59e0b">
                                    @php $avg = $p->averageRating; $count = $p->ratingCount; @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= floor($avg) ? '' : 'opacity-50' }}"></i>
                                    @endfor
                                    <span class="text-dark fw-bold ms-1">{{ number_format($avg, 1) }}</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                <i class="fa-solid fa-fingerprint me-1"></i> ID: #{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}
                                @if($count > 0)
                                    • {{ $count }} đánh giá
                                @else
                                    • Chưa có đánh giá
                                @endif
                            </p>
                            
                            <div class="price-tag">
                                {{ number_format($p->price, 0, ',', '.') }} <small class="text-muted" style="font-size: 0.8rem; -webkit-text-fill-color: #94a3b8;">VND</small>
                            </div>
                            
                            <div class="row g-2">
                                <div class="col-3">
                                    <a class="btn-action btn-view w-100" href="{{ route('pets.show', $p->id) }}">
                                        <i class="fa-solid fa-expand-alt"></i>
                                    </a>
                                </div>
                                <div class="col-9">
                                    @if($p->status == 'available')
                                        <a class="btn-action btn-buy w-100 text-decoration-none" href="/buy/{{ $p->id }}">
                                            Mua ngay <i class="fa-solid fa-arrow-right ms-2"></i>
                                        </a>
                                    @else
                                        <button class="btn-action btn-view w-100" disabled>Hết hàng</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>