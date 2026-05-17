<nav class="navbar navbar-expand-lg sticky-top navbar-light">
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
                @auth
                    @if(method_exists(Auth::user(), 'isAdmin') && Auth::user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="/admin">Quản lý</a></li>
                    @endif
                @endauth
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
            {{-- place for page-specific extra nav content (cart, search, etc) --}}
            @stack('nav-extra')
        </div>
    </div>
</nav>