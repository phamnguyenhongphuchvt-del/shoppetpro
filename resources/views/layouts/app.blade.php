<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetShop Pro')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --nav-glass: rgba(255,255,255,0.75);
            --nav-border: rgba(0,0,0,0.05);
        }

        /* Thicker left area for logo */
        .nav-left {
            min-width: 260px; /* make left area wider */
            display: flex;
            align-items: center;
            padding-right: 1rem;
        }

        /* Make navbar match pets page: glass + blur */
        .navbar {
            background: var(--nav-glass) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--nav-border);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-weight: 800;
            color: #1f2937 !important;
            text-decoration: none;
            font-size: 1.05rem;
        }

        .navbar-brand img { height: 36px; width: auto; }

        @media (max-width: 767px) {
            .nav-left { min-width: 160px; }
            .navbar-brand img { height: 28px; }
        }
         .logo-text {
    background: linear-gradient(135deg, #ff85a2, #48cae4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    }


.navbar-brand:hover .logo-text {
    transform: scale(1.05);
    opacity: 0.85;
}

.navbar-brand img {
    border-radius: 50%;
    transition: 0.3s;
}

.navbar-brand:hover img {
    transform: rotate(-5deg) scale(1.05);
}
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container d-flex align-items-center">
            <div class="nav-left">
                @include('partials.logo')
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="/pets">Cửa hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="/accessories">Phụ kiện & Thức ăn</a></li>
                    <li class="nav-item"><a class="nav-link" href="/services">Dịch vụ</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Liên hệ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('account.orders') }}">Đơn hàng</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Đăng ký</a></li>
                    @endguest
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}">Thông tin tài khoản</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @if(session('message'))
            <div class="container">
                <div class="alert alert-success">{{ session('message') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
