<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PetShop Pro - Hệ thống quản lý thú cưng cao cấp</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-blue: #0077b6;
            --secondary-blue: #00b4d8;
            --dark-navy: #03045e;
            --light-bg: #f0f9ff;
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            overflow-x: hidden;
        }
        
        /* Glassmorphism Navbar */
        .navbar {
            backdrop-filter: blur(15px);
            background-color: rgba(255, 255, 255, 0.85) !important;
            padding: 0.8rem 0;
            transition: all 0.3s ease;
        }
        .navbar-brand { font-weight: 800;  font-size: 1.6rem; letter-spacing: -1px; }
       

        /* Modern Hero Section */
        .hero { 
            padding: 80px 0 120px;
            background: linear-gradient(135deg, #fff 0%, #e0f2fe 100%);
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, #fff, transparent);
        }
        .hero-title { font-weight: 800; line-height: 1.1; margin-bottom: 1.5rem; color: var(--dark-navy); }
        .hero-card { 
            border: 8px solid white;
            border-radius: 40px; 
            box-shadow: 0 30px 60px rgba(0,119,182,0.15); 
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .hero-card:hover { transform: scale(1.02) rotate(1deg); }
        .pet-hot-card {
            border-radius: 32px;
            overflow: hidden;
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .pet-hot-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px rgba(15, 23, 42, 0.12);
        }
        .pet-hot-card img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pet-hot-card .badge {
            font-size: 0.7rem;
            letter-spacing: 0.04em;
        }

        /* Stats Section */
        .stat-item h4 { color: var(--primary-blue); font-size: 2rem; }

        /* Event Cards */
        .pet-card {
            border: none;
            border-radius: 24px;
            transition: all 0.4s ease;
            background: #fff;
            border: 1px solid #f1f5f9;
            height: 100%;
        }
        .pet-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 119, 182, 0.12);
            border-color: var(--secondary-blue);
        }
        .card-img-top {
            border-radius: 24px 24px 0 0;
            height: 220px;
            object-fit: cover;
        }

        /* Buttons */
        .btn-primary { 
            background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
            border: none; 
            padding: 14px 32px; 
            border-radius: 14px; 
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.25);
        }
        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }
        .btn-outline-secondary { 
            border-radius: 14px; 
            padding: 14px 32px; 
            border: 2px solid #e2e8f0;
            font-weight: 600;
        }

        /* Features */
        .stat-card {
            background: #fff;
            padding: 3rem 2rem;
            border-radius: 30px;
            text-align: center;
            border: 1px solid #f8fafc;
            transition: 0.3s;
        }
        .stat-card:hover {
            background: var(--light-bg);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            font-size: 2rem;
        }

        footer { 
            background: var(--dark-navy); 
            color: #cbd5e1; 
            border-radius: 30px 30px 0 0;
            margin-top: 50px;
            padding: 2rem 0 !important;
        }
        .logo-text {
    background: linear-gradient(135deg, #ff85a2, #48cae4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    }
    /* icon mxh */
        .social-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none; /* Bỏ gạch chân nếu có */
            opacity: 0.6;
        }

        .social-icon:hover {
            background: rgba(255,255,255,0.2); /* Sáng hơn khi hover */
            transform: translateY(-3px);
            opacity: 1; /* Hiện rõ khi hover */
            color: white;
        }
            /* icon zalo  */
        .social-icon img.zalo-icon-unified {
            width: 22px; 
            height: 22px;
            object-fit: contain;
            /* Giữ màu trắng nhưng làm sắc nét đường nét */
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }

        .social-icon:hover img.zalo-icon-unified {
            filter: brightness(0) invert(1);
            opacity: 1;
        }

        /* Chatbox Styles */
        .chatbox {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 420px;
            height: 650px;
            background: white;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(0, 119, 182, 0.25), 0 8px 20px rgba(0, 0, 0, 0.08);
            display: none;
            flex-direction: column;
            z-index: 1000;
            font-family: 'Plus Jakarta Sans', sans-serif;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .chatbox.open {
            display: flex;
            opacity: 1;
            transform: scale(1);
        }

        .chatbox-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 24px 20px;
            border-radius: 28px 28px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .chatbox-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }

        .chatbox-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            position: relative;
            z-index: 1;
            letter-spacing: -0.3px;
        }

        .chatbox-status {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 4px;
            position: relative;
            z-index: 1;
        }

        .chatbox-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .chatbox-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .chatbox-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
        }

        .chatbox-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chatbox-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .chatbox-messages::-webkit-scrollbar-thumb {
            background: rgba(0, 119, 182, 0.2);
            border-radius: 3px;
        }

        .chatbox-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 119, 182, 0.4);
        }

        .message {
            margin-bottom: 0;
            padding: 12px 16px;
            border-radius: 16px;
            max-width: 85%;
            word-wrap: break-word;
            animation: slideIn 0.3s ease-out;
            line-height: 1.5;
            position: relative;
            font-size: 14px;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0056a3 100%);
            color: white;
            align-self: flex-end;
            margin-left: auto;
            border-radius: 16px 4px 16px 16px;
            box-shadow: 0 4px 12px rgba(0, 119, 182, 0.2);
            font-weight: 500;
        }

        .message.bot {
            background: white;
            color: #1e293b;
            border: 1px solid #e3eff8;
            box-shadow: 0 2px 8px rgba(0, 119, 182, 0.08);
            border-radius: 4px 16px 16px 16px;
        }

        .message-time {
            font-size: 11px;
            opacity: 0.6;
            margin-top: 4px;
            text-align: right;
        }

        .message-status {
            font-size: 11px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
        }

        .message-status.sent {
            color: rgba(255, 255, 255, 0.7);
        }

        .message-status.delivered {
            color: rgba(255, 255, 255, 0.9);
        }

        .typing-indicator {
            display: none;
            padding: 12px 16px;
            background: white;
            border: 1px solid #e3eff8;
            border-radius: 4px 16px 16px 16px;
            box-shadow: 0 2px 8px rgba(0, 119, 182, 0.08);
            max-width: 85%;
            animation: slideIn 0.3s ease-out;
        }

        .typing-dots {
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: var(--primary-blue);
            border-radius: 50%;
            animation: typing 1.4s ease-in-out infinite;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-8px); }
        }

        .chatbox-input {
            display: flex;
            padding: 16px;
            gap: 10px;
            border-top: 1px solid #e3eff8;
            background: #f8f9fa;
            border-radius: 0 0 28px 28px;
            position: relative;
        }

        .chatbox-input input {
            flex: 1;
            padding: 12px 18px;
            border: 2px solid #e3eff8;
            border-radius: 20px;
            font-size: 14px;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s ease;
            background: white !important;
            color: #1e293b !important;
            caret-color: var(--primary-blue) !important;
            -webkit-text-fill-color: #1e293b !important;
            text-fill-color: #1e293b !important;
        }

        .chatbox-input input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
            background: #ffffff !important;
        }

        .chatbox-input input::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .chatbox-input button {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0056a3 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 4px 12px rgba(0, 119, 182, 0.2);
            font-size: 14px;
            position: relative;
            overflow: hidden;
        }

        .chatbox-input button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .chatbox-input button:active::before {
            width: 300px;
            height: 300px;
        }

        .chatbox-input button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.3);
        }

        .chatbox-input button:active {
            transform: translateY(0);
        }

        .chatbox-input button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .chatbox-suggestions {
            max-height: 160px;
            overflow-y: auto;
            padding: 12px;
            display: flex;
            gap: 10px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-top: 1px solid #e3eff8;
            flex-wrap: wrap;
        }

        .chatbox-suggestions::-webkit-scrollbar {
            height: 5px;
        }

        .chatbox-suggestions::-webkit-scrollbar-track {
            background: transparent;
        }

        .chatbox-suggestions::-webkit-scrollbar-thumb {
            background: rgba(0, 119, 182, 0.2);
            border-radius: 3px;
        }

        .chatbox-suggestions::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 119, 182, 0.4);
        }

        .chatbox-suggestion {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #1e293b;
            flex-shrink: 0;
            padding: 12px;
            border-radius: 14px;
            background: white;
            border: 1px solid #e3eff8;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 2px 8px rgba(0, 119, 182, 0.05);
            animation: fadeInUp 0.4s ease-out;
            width: auto;
            min-width: auto;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chatbox-suggestion:hover {
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
            border-color: var(--primary-blue);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.15);
        }

        .chatbox-suggestion img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .chatbox-suggestion:hover img {
            transform: scale(1.05);
        }

        .chatbox-suggestion-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 0;
        }

        .chatbox-suggestion-name {
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            max-width: 80px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #0f172a;
        }

        .chatbox-suggestion-price {
            font-size: 12px;
            color: var(--primary-blue);
            font-weight: 800;
            margin-top: 4px;
        }

        .chatbox-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0056a3 100%);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 28px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(0, 119, 182, 0.3);
            z-index: 999;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: pulse 2s ease-in-out infinite;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 8px 24px rgba(0, 119, 182, 0.3);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 12px 32px rgba(0, 119, 182, 0.5);
                transform: scale(1.05);
            }
        }

        .chatbox-toggle:hover {
            transform: scale(1.12);
            box-shadow: 0 12px 32px rgba(0, 119, 182, 0.5);
            animation: none;
        }

        .chatbox-toggle:active {
            transform: scale(0.95);
        }

        .chatbox-toggle.unread::after {
            content: '';
            position: absolute;
            top: 8px;
            right: 8px;
            width: 12px;
            height: 12px;
            background: #ff4757;
            border-radius: 50%;
            border: 2px solid white;
            animation: notification 1s ease-in-out infinite;
        }

        @keyframes notification {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .quick-replies {
            display: none;
            padding: 12px;
            background: #f8f9fa;
            border-top: 1px solid #e3eff8;
            flex-wrap: wrap;
            gap: 8px;
        }

        .quick-reply {
            background: white;
            border: 1px solid #e3eff8;
            border-radius: 16px;
            padding: 8px 16px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #1e293b;
        }

        .quick-reply:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .chatbox {
                width: calc(100vw - 40px);
                height: calc(100vh - 40px);
                bottom: 20px;
                right: 20px;
                border-radius: 20px;
            }

            .chatbox-toggle {
                bottom: 20px;
                right: 20px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .chatbox {
                background: #1e293b;
                color: #f1f5f9;
            }

            .chatbox-messages {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            }

            .message.bot {
                background: #334155;
                color: #f1f5f9;
                border-color: #475569;
            }

            .chatbox-input {
                background: #0f172a;
            }

            .chatbox-input input {
                background: #334155;
                color: #f1f5f9;
                border-color: #475569;
            }

            .chatbox-input input::placeholder {
                color: #94a3b8;
            }
        }

    </style>
</head>
<body>

    @include('partials.navbar')

    <!-- Intro Section -->
    <section class="py-4 bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    
                    <p class="text-muted mb-0">PetShop Pro là nền tảng kết nối người yêu thú cưng, cung cấp dịch vụ chăm sóc, mua bán thú cưng, phụ kiện và thức ăn. Chúng tôi cam kết độ an toàn, nguồn gốc rõ ràng và trải nghiệm mua sắm thân thiện.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-none d-lg-block">
                    <!-- Buttons removed as requested -->
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section (moved to footer area) -->

    <main class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                    <div class="d-inline-flex align-items-center bg-white rounded-pill px-3 py-2 mb-4 shadow-sm border">
                        <span class="badge rounded-pill bg-primary me-2">Mới</span>
                        <small class="fw-bold text-muted">Cập nhật hơn 50+ thú cưng mỗi tuần</small>
                    </div>
                    <h1 class="display-3 hero-title">Người bạn nhỏ,<br><span class="text-primary">Hạnh phúc to</span></h1>
                    <p class="lead text-muted mb-5 pe-lg-5">Kết nối cộng đồng yêu thú cưng Việt Nam. Nơi tìm thấy niềm vui và sự an tâm tuyệt đối cho "boss" của bạn.</p>
                    
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="/pets" class="btn btn-primary btn-lg px-5">Bắt đầu ngay</a>
                        <a href="/events" class="btn btn-outline-secondary btn-lg px-5">Xem sự kiện</a>
                    </div>
                    
                    <div class="row mt-5 pt-4 g-4">
                        <div class="col-4 stat-item">
                            <h4 class="fw-800 mb-0">2.5k+</h4>
                            <small class="text-uppercase ls-1 fw-bold text-muted" style="font-size: 0.7rem;">Thành viên</small>
                        </div>
                        <div class="col-4 stat-item">
                            <h4 class="fw-800 mb-0">1.2k+</h4>
                            <small class="text-uppercase ls-1 fw-bold text-muted" style="font-size: 0.7rem;">Đã bán</small>
                        </div>
                        <div class="col-4 stat-item">
                            <h4 class="fw-800 mb-0">4.9★</h4>
                            <small class="text-uppercase ls-1 fw-bold text-muted" style="font-size: 0.7rem;">Tin cậy</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-primary opacity-10 rounded-circle filter-blur" style="filter: blur(80px); z-index: -1;"></div>
                        @if($hotPet)
                            <div class="hero-card shadow-2xl overflow-hidden" style="border-radius: 40px;">
                                <div class="position-relative" style="height: 450px; overflow: hidden;">
                                    <img src="{{ $hotPet->image ?: ($hotPet->images->first()->path ?? 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?q=80&w=1000&auto=format&fit=crop') }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $hotPet->name }}">
                                    <span class="badge bg-success position-absolute top-3 start-3 text-white px-3 py-2">HOT</span>
                                </div>
                                <div class="p-4 bg-white">
                                    <div class="d-flex justify-content-between align-items-start flex-column flex-md-row gap-3">
                                        <div>
                                            <h4 class="mb-2 fw-bold text-navy">{{ $hotPet->name }}</h4>
                                            <p class="text-muted small mb-1">{{ $hotPet->breed ?? 'Thú cưng' }}</p>
                                            <p class="text-success small mb-0"><i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> {{ $hotPet->status === 'available' ? 'Còn hàng' : 'Hết hàng' }}</p>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-primary fs-3">{{ number_format($hotPet->price, 0, ',', '.') }}₫</div>
                                            <a href="/pets/{{ $hotPet->id }}" class="text-decoration-none small text-secondary">Xem chi tiết <i class="fas fa-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="hero-card shadow-2xl text-center p-5">
                                <p class="mb-0 text-muted">Chưa có pet hot nào được cập nhật.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="row align-items-end mb-5">
                <div class="col-md-8">
                    <h2 class="fw-800 text-navy mb-2">Sự kiện nổi bật</h2>
                    <p class="text-muted mb-0">Tham gia cộng đồng và nhận nhiều ưu đãi hấp dẫn.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="/events" class="text-primary fw-bold text-decoration-none">Tất cả sự kiện <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>

            <div class="row g-4">
                @forelse($events ?? [] as $ev)
                    <div class="col-md-4">
                        <div class="card pet-card">
                            <div class="position-relative">
                                <img src="{{ asset($ev->image ?? 'https://via.placeholder.com/400x250') }}" class="card-img-top" alt="event">
                                <div class="position-absolute top-0 end-0 m-3 badge bg-white text-primary shadow-sm py-2 px-3 rounded-pill fw-bold">
                                    Sắp diễn ra
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <small class="text-primary fw-bold mb-2 d-block">
                                    <i class="far fa-calendar-alt me-1"></i> {{ $ev->start_date ? \Carbon\Carbon::parse($ev->start_date)->format('d/m/Y') : 'Coming soon' }}
                                </small>
                                <h5 class="fw-bold mb-3 text-navy">{{ $ev->title }}</h5>
                                <p class="text-muted small mb-4">{{ Str::limit($ev->description, 90) }}</p>
                                <a href="/events" class="btn btn-outline-primary w-100 rounded-pill">Chi tiết</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center p-5 bg-white rounded-4 border border-dashed">
                            <i class="fas fa-calendar-day fa-3x text-light mb-3"></i>
                            <p class="text-muted">Chưa có sự kiện mới. Vui lòng quay lại sau!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="icon-circle text-primary"><i class="fas fa-shield-heart"></i></div>
                        <a href="{{ route('services.safety') }}" class="btn btn-booking">
                            <i class="fas fa-shield-alt me-2"></i> An toàn
                        </a>
                        <p class="text-muted">Thông tin người bán và thú cưng được xác thực 100%.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="icon-circle text-info"><i class="fas fa-stethoscope"></i></div>
                        <a href="{{ route('services.medical') }}" class="btn btn-booking">
                            <i class="fas fa-user-doctor me-2"></i> Y Tế
                        </a>
                        <p class="text-muted">Hỗ trợ tư vấn sức khỏe trọn đời cho mọi thú cưng.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="icon-circle text-warning"><i class="fas fa-truck-fast"></i></div>
                        <a href="{{ route('services.fast') }}" class="btn btn-booking">
                            <i class="fas fa-bolt me-2"></i> Nhanh chóng
                        </a>
                        <p class="text-muted">Giao hàng và chuyển nhượng ngay trong ngày.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact moved to separate page (/contact) -->

    <footer class="py-4">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="logo-text fw-bold mb-3"> PetShop Pro</h4>
                    <p class="opacity-75 mb-3 small">Nâng tầm trải nghiệm nuôi thú cưng tại Việt Nam bằng công nghệ và sự tận tâm.</p>
                        <div class="d-flex gap-2 mt-3">
                        <a href="https://www.facebook.com/HuuLoine" target="_blank" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="https://www.tiktok.com/@huuloii.miio" target="_blank" class="social-icon">
                            <i class="fab fa-tiktok"></i>
                        </a>

                        <a href="https://zalo.me/0334587534" target="_blank" class="social-icon">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Icon_of_Zalo.svg" class="zalo-icon-unified" alt="Zalo">
                        </a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Dịch vụ</h6>
                        <ul class="list-unstyled opacity-75">
                            <li class="mb-2">
                                <a href="{{ route('pets') }}" class="text-reset text-decoration-none">Cửa hàng</a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('services') }}" class="text-reset text-decoration-none">Dịch vụ Spa</a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('services.hotel') }}">Khách sạn</a>
                            </li>
                        </ul>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Hỗ trợ</h6>
                    <ul class="list-unstyled opacity-75">
                        <li class="mb-2">
                            <a href="{{ url('/help') }}" class="text-reset text-decoration-none">Trợ giúp</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/policy') }}" class="text-reset text-decoration-none">Chính sách</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/privacy') }}" class="text-reset text-decoration-none">Bảo mật</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-4">
                    <h6 class="text-white fw-bold mb-3">Nhận bản tin</h6>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-transparent border-secondary text-white" placeholder="Email của bạn">
                        <button class="btn btn-primary">Gửi</button>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center opacity-50 small">
                © {{ date('Y') }} PetShop Pro. Crafted with <i class="fas fa-heart text-danger"></i> for Pets.
            </div>
        </div>
    </footer>

    <!-- Chatbox -->
    <div class="chatbox" id="chatbox">
        <div class="chatbox-header">
            <div>
                <h4>Chat với chúng tôi</h4>
                <div class="chatbox-status" id="chatbox-status">● Trực tuyến</div>
            </div>
            <button class="chatbox-close" id="chatbox-close">&times;</button>
        </div>
        <div class="chatbox-messages" id="chatbox-messages">
            <div class="message bot">Xin chào! Tôi có thể giúp gì cho bạn? 😊</div>
        </div>
        <div class="typing-indicator" id="typing-indicator">
            <div class="typing-dots">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        </div>
        <div class="quick-replies" id="quick-replies">
            <div class="quick-reply" data-message="Tôi muốn xem thú cưng">🐾 Xem thú cưng</div>
            <div class="quick-reply" data-message="Dịch vụ spa cho pet">✨ Dịch vụ Spa</div>
            <div class="quick-reply" data-message="Giá cả như thế nào">💰 Hỏi giá</div>
            <div class="quick-reply support-mode" data-message="Liên hệ hỗ trợ">📞 Hỗ trợ Admin</div>
        </div>
        <div class="chatbox-suggestions" id="chatbox-suggestions"></div>
        <div class="chatbox-input">
            <input type="text" id="chatbox-input" placeholder="Nhập tin nhắn...">
            <button id="chatbox-send"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <button class="chatbox-toggle" id="chatbox-toggle">
        <i class="fas fa-comments"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatbox = document.getElementById('chatbox');
            const toggle = document.getElementById('chatbox-toggle');
            const close = document.getElementById('chatbox-close');
            const input = document.getElementById('chatbox-input');
            const send = document.getElementById('chatbox-send');
            const messages = document.getElementById('chatbox-messages');
            const typingIndicator = document.getElementById('typing-indicator');
            const quickReplies = document.getElementById('quick-replies');
            const status = document.getElementById('chatbox-status');

            let messageHistory = [];
            let isTyping = false;
            let chatMode = 'shop';
            const currentUserId = @json(auth()->id());
            const historyStorageKey = currentUserId ? 'chatbox_history_user_' + currentUserId : 'chatbox_history_guest';
            const supportConversationStorageKey = currentUserId ? 'support_conversation_id_user_' + currentUserId : 'support_conversation_id_guest';
            let supportConversationId = localStorage.getItem(supportConversationStorageKey);
            let supportMessageIds = new Set();
            let supportPoll = null;

            loadMessageHistory();

            toggle.addEventListener('click', function() {
                chatbox.classList.toggle('open');
                if (chatbox.classList.contains('open')) {
                    input.focus();
                    toggle.classList.remove('unread');
                    if (messageHistory.length <= 1) {
                        showQuickReplies();
                    }
                }
            });

            close.addEventListener('click', function() {
                chatbox.classList.remove('open');
            });

            send.addEventListener('click', function() {
                sendMessage();
            });

            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });

            document.querySelectorAll('.quick-reply').forEach(reply => {
                reply.addEventListener('click', function() {
                    const message = this.getAttribute('data-message');
                    if (this.classList.contains('support-mode')) {
                        setChatMode('support');
                    }
                    input.value = message;
                    sendMessage();
                    hideQuickReplies();
                });
            });

            function setChatMode(mode) {
                chatMode = mode;
                if (mode === 'support') {
                    status.textContent = '● Đang gửi yêu cầu tới Admin';
                    status.style.color = '#28a745';
                    clearSuggestions();
                    startSupportPolling();
                } else {
                    status.textContent = '● Trực tuyến';
                    status.style.color = '#28a745';
                    stopSupportPolling();
                }
            }

            function sendMessage() {
                const text = input.value.trim();
                if (!text) {
                    return;
                }

                if (shouldUseSupport(text)) {
                    setChatMode('support');
                }

                addMessage(text, 'user');
                input.value = '';
                send.disabled = true;
                hideQuickReplies();
                showTypingIndicator();

                setTimeout(() => {
                    if (chatMode === 'support') {
                        sendSupportMessage(text);
                    } else {
                        sendShopMessage(text);
                    }
                }, 500 + Math.random() * 1000);
            }

            function sendShopMessage(text) {
                fetch('{{ url('/api/chatbox') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ message: text })
                })
                .then(response => response.json())
                .then(data => {
                    hideTypingIndicator();
                    send.disabled = false;

                    if (data.reply) {
                        addMessage(data.reply, 'bot');
                        playNotificationSound();
                    } else {
                        addMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại!', 'bot');
                    }

                    if (data.products && Array.isArray(data.products) && data.products.length) {
                        showSuggestions(data.products);
                    } else {
                        clearSuggestions();
                    }
                })
                .catch(error => {
                    hideTypingIndicator();
                    send.disabled = false;
                    console.error('Error:', error);
                    addMessage('Có lỗi kết nối. Vui lòng thử lại!', 'bot');
                    clearSuggestions();
                });
            }

            function sendSupportMessage(text) {
                fetch('{{ url('/api/support-chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ message: text, conversation_id: supportConversationId })
                })
                .then(response => {
                    if (!response.ok) {
                        clearStoredSupportConversation();
                        throw new Error('Support conversation không tồn tại hoặc không thuộc người dùng hiện tại.');
                    }
                    return response.json();
                })
                .then(data => {
                    hideTypingIndicator();
                    send.disabled = false;

                    if (data.conversation_id) {
                        supportConversationId = data.conversation_id;
                        localStorage.setItem(supportConversationStorageKey, supportConversationId);
                    }

                    if (data.message) {
                        addMessage(data.message, 'bot');
                    }

                    if (Array.isArray(data.messages)) {
                        data.messages.forEach(msg => {
                            supportMessageIds.add(msg.id);
                        });
                    }

                    startSupportPolling();
                    clearSuggestions();
                })
                .catch(error => {
                    hideTypingIndicator();
                    send.disabled = false;
                    console.error('Error:', error);
                    addMessage('Không thể gửi yêu cầu hỗ trợ. Vui lòng thử lại sau.', 'bot');
                });
            }

            function shouldUseSupport(text) {
                const triggerWords = ['hỗ trợ', 'liên hệ', 'admin', 'giúp đỡ', 'phản hồi', 'cần giúp', 'cần hỗ trợ'];
                const lower = text.toLowerCase();
                return triggerWords.some(word => lower.includes(word));
            }

            function startSupportPolling() {
                if (!supportConversationId) {
                    return;
                }

                if (supportPoll) {
                    clearInterval(supportPoll);
                }

                supportPoll = setInterval(() => {
                    fetch(`{{ url('/api/support-chat') }}?conversation_id=${supportConversationId}`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            clearStoredSupportConversation();
                            throw new Error('Support conversation không tồn tại hoặc không thuộc người dùng hiện tại.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!Array.isArray(data.messages)) {
                            return;
                        }

                        data.messages.forEach(msg => {
                            if (!supportMessageIds.has(msg.id)) {
                                supportMessageIds.add(msg.id);
                                if (msg.sender === 'admin') {
                                    addMessage('Admin: ' + msg.message, 'bot');
                                    playNotificationSound();
                                }
                            }
                        });
                    })
                    .catch(() => {
                        // ignore polling errors
                    });
                }, 5000);
            }

            function stopSupportPolling() {
                if (supportPoll) {
                    clearInterval(supportPoll);
                    supportPoll = null;
                }
            }

            function clearStoredSupportConversation() {
                supportConversationId = null;
                localStorage.removeItem(supportConversationStorageKey);
                supportMessageIds.clear();
                stopSupportPolling();
                if (chatMode === 'support') {
                    chatMode = 'shop';
                    status.textContent = '● Trực tuyến';
                    status.style.color = '#28a745';
                }
            }

            function addMessage(text, sender, timestamp = null) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${sender}`;

                const messageText = document.createElement('div');
                messageText.textContent = text;
                messageDiv.appendChild(messageText);

                const timeDiv = document.createElement('div');
                timeDiv.className = 'message-time';
                timeDiv.textContent = timestamp || new Date().toLocaleTimeString('vi-VN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                messageDiv.appendChild(timeDiv);

                if (sender === 'user') {
                    const statusDiv = document.createElement('div');
                    statusDiv.className = 'message-status sent';
                    statusDiv.innerHTML = '<i class="fas fa-check"></i>';
                    messageDiv.appendChild(statusDiv);

                    setTimeout(() => {
                        statusDiv.className = 'message-status delivered';
                        statusDiv.innerHTML = '<i class="fas fa-check-double"></i>';
                    }, 1000);
                }

                messages.appendChild(messageDiv);
                messages.scrollTop = messages.scrollHeight;

                messageHistory.push({
                    text: text,
                    sender: sender,
                    timestamp: timestamp || new Date().toISOString()
                });
                saveMessageHistory();
            }

            function showTypingIndicator() {
                typingIndicator.style.display = 'flex';
                messages.scrollTop = messages.scrollHeight;
                isTyping = true;
            }

            function hideTypingIndicator() {
                typingIndicator.style.display = 'none';
                isTyping = false;
            }

            function showQuickReplies() {
                quickReplies.style.display = 'flex';
            }

            function hideQuickReplies() {
                quickReplies.style.display = 'none';
            }

            function showSuggestions(products) {
                const suggestions = document.getElementById('chatbox-suggestions');
                suggestions.innerHTML = '';

                products.slice(0, 5).forEach(product => {
                    const link = document.createElement('a');
                    link.className = 'chatbox-suggestion';
                    let imageUrl = product.image || '/images/placeholder.png';
                    if (!imageUrl.startsWith('/') && !imageUrl.startsWith('http')) {
                        imageUrl = '/' + imageUrl;
                    }

                    const image = document.createElement('img');
                    image.src = imageUrl;
                    image.alt = product.name;
                    image.onerror = function() {
                        this.src = 'https://via.placeholder.com/64x64?text=No+Image';
                    };

                    const info = document.createElement('div');
                    info.className = 'chatbox-suggestion-info';

                    const name = document.createElement('div');
                    name.className = 'chatbox-suggestion-name';
                    name.textContent = product.name;

                    const price = document.createElement('div');
                    price.className = 'chatbox-suggestion-price';
                    price.textContent = `${Number(product.price).toLocaleString('vi-VN')} ₫`;

                    info.appendChild(name);
                    info.appendChild(price);

                    if (product.type === 'pet') {
                        link.href = `/pets/${product.id}`;
                    } else if (product.type === 'accessory') {
                        link.href = `/accessories/${product.id}`;
                    } else if (product.type === 'service') {
                        link.href = `/services/${product.id}`;
                    } else {
                        link.href = '#';
                    }
                    link.target = '_blank';
                    link.appendChild(image);
                    link.appendChild(info);
                    suggestions.appendChild(link);
                });

                suggestions.style.display = 'flex';
            }

            function clearSuggestions() {
                const suggestions = document.getElementById('chatbox-suggestions');
                suggestions.innerHTML = '';
                suggestions.style.display = 'none';
            }

            function playNotificationSound() {
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();

                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);

                    oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                    oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);

                    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);

                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + 0.3);
                } catch (e) {
                    // Fallback: no sound if Web Audio API not supported
                }
            }

            function saveMessageHistory() {
                try {
                    localStorage.setItem(historyStorageKey, JSON.stringify(messageHistory.slice(-50)));
                } catch (e) {
                    // localStorage not available
                }
            }

            function loadMessageHistory() {
                try {
                    const history = localStorage.getItem(historyStorageKey);
                    if (history) {
                        messageHistory = JSON.parse(history);
                        messageHistory.forEach(msg => {
                            addMessage(msg.text, msg.sender, new Date(msg.timestamp).toLocaleTimeString('vi-VN', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }));
                        });
                    }
                } catch (e) {
                    // localStorage not available or corrupted
                }
            }

            // Auto-scroll when new messages arrive
            const observer = new MutationObserver(() => {
                if (!isTyping) {
                    messages.scrollTop = messages.scrollHeight;
                }
            });
            observer.observe(messages, { childList: true });

            // Status updates
            function updateStatus() {
                const now = new Date();
                const hour = now.getHours();
                if (hour >= 8 && hour <= 18) {
                    status.textContent = '● Trực tuyến';
                    status.style.color = '#10b981';
                } else {
                    status.textContent = '● Offline';
                    status.style.color = '#6b7280';
                }
            }

            updateStatus();
            setInterval(updateStatus, 60000); // Update every minute

            // Handle page visibility for notifications
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden && messageHistory.length > 0) {
                    toggle.classList.add('unread');
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>