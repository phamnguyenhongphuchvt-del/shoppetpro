@extends('layouts.app')

@section('title', 'Đơn hàng của tôi | PetSHOP PRO')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('account.profile') }}" class="text-decoration-none text-muted">Tài khoản</a></li>
            <li class="breadcrumb-item active fw-bold text-ocean">Lịch sử đơn hàng</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="fw-bold text-ocean m-0">Lịch sử đơn hàng</h2>
                <span class="badge bg-ocean-subtle text-ocean rounded-pill px-3 py-2">
                    Tổng: {{ $orders->count() }} đơn hàng
                </span>
            </div>

            <!-- Tab Filter (Mockup - Cần xử lý logic Controller nếu muốn filter thực) -->
            <ul class="nav nav-pills mb-4 order-tabs p-1 bg-white shadow-sm rounded-pill">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 {{ request('status') ? '' : 'active' }}" href="{{ route('account.orders') }}">Tất cả</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 {{ request('status') === 'pending' ? 'active' : '' }}" href="{{ route('account.orders', ['status' => 'pending']) }}">Chờ xử lý</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 {{ request('status') === 'shipping' ? 'active' : '' }}" href="{{ route('account.orders', ['status' => 'shipping']) }}">Đang giao</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 {{ request('status') === 'completed' ? 'active' : '' }}" href="{{ route('account.orders', ['status' => 'completed']) }}">Hoàn thành</a>
                </li>
            </ul>

            @if($orders->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                    <div class="card-body">
                        <div class="empty-state-icon mb-4">
                            <i class="fas fa-box-open fa-4x text-ocean-subtle"></i>
                        </div>
                        <h4 class="fw-bold">Chưa có đơn hàng nào</h4>
                        <p class="text-muted">Có vẻ như bạn chưa thực hiện giao dịch nào với PetSHOP PRO.</p>
                        <a href="/" class="btn btn-ocean rounded-pill mt-2 px-5 py-2 shadow-sm">
                            Khám phá cửa hàng ngay
                        </a>
                    </div>
                </div>
            @else
                @foreach($orders as $order)
                    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden order-card border-start border-4 {{ $order->status == 'completed' ? 'border-success' : 'border-ocean' }}">
                        <div class="card-header bg-white border-0 py-3 px-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="order-icon-box bg-ocean-subtle text-ocean rounded-3 me-3">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="small text-muted text-uppercase fw-bold ls-1">Mã đơn hàng</div>
                                        <div class="fw-bold text-dark fs-5">#{{ $order->order_number ?? $order->id }}</div>
                                    </div>
                                </div>
                                <div class="text-md-end mt-2 mt-md-0">
                                    @php
                                        $statusConfig = [
                                            'pending' => ['class' => 'bg-warning text-white', 'label' => 'Chờ xác nhận', 'icon' => 'fa-clock'],
                                            'completed' => ['class' => 'bg-success text-white', 'label' => 'Đã hoàn thành', 'icon' => 'fa-check-circle'],
                                            'shipping' => ['class' => 'bg-info text-white', 'label' => 'Đang giao hàng', 'icon' => 'fa-truck'],
                                            'cancelled' => ['class' => 'bg-danger text-white', 'label' => 'Đã hủy', 'icon' => 'fa-times-circle']
                                        ][$order->status] ?? ['class' => 'bg-secondary text-white', 'label' => $order->status, 'icon' => 'fa-info-circle'];
                                    @endphp
                                    <span class="badge {{ $statusConfig['class'] }} rounded-pill px-3 py-2 shadow-sm">
                                        <i class="fas {{ $statusConfig['icon'] }} me-1"></i> {{ $statusConfig['label'] }}
                                    </span>
                                    <div class="small text-muted mt-1"><i class="far fa-calendar-alt me-1"></i> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body px-4 py-3">
                            <div class="row g-3">
                                @php
                                    $items = is_array($order->items) ? $order->items : (json_decode($order->items, true) ?? []);
                                @endphp
                                @foreach(array_slice($items, 0, 2) as $item) {{-- Hiển thị tối đa 2 sp đầu để tránh quá dài --}}
                                    <div class="col-12">
                                        <div class="d-flex align-items-center p-2 transition-subtle">
                                            <div class="flex-shrink-0">
                                                <img src="{{ $item['image'] ?? '/images/placeholder.png' }}" 
                                                     alt="{{ $item['name'] }}" 
                                                     class="rounded-3 object-fit-cover shadow-sm border"
                                                     style="width:60px; height:60px;">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0 fw-bold text-dark line-clamp-1">{{ $item['name'] ?? 'Sản phẩm' }}</h6>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">Số lượng: x{{ $item['qty'] ?? 1 }}</small>
                                                    <span class="fw-semibold text-dark">{{ number_format($item['price'] ?? 0, 0, ',', '.') }}₫</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                
                                @if(count($items) > 2)
                                    <div class="col-12 text-center py-1">
                                        <small class="text-muted italic">+ Xem thêm {{ count($items) - 2 }} sản phẩm khác</small>
                                    </div>
                                @endif
                            </div>

                            <div class="total-section mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted small">Phương thức thanh toán:</span>
                                    <span class="ms-1 small fw-bold">COD</span>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted me-2 small">Tổng cộng:</span>
                                    <span class="fs-4 fw-bold text-ocean">{{ number_format($order->total, 0, ',', '.') }}₫</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-light-subtle border-0 text-end pb-3 px-4">
                            <a href="{{ url('/account/orders/' . $order->id) }}" 
                               class="btn btn-white btn-sm rounded-pill px-4 shadow-sm border">
                                <i class="fas fa-eye me-1"></i> Chi tiết
                            </a>
                            
                            @if($order->status == 'pending')
                                <form action="{{ route('account.orders.cancel', $order->id) }}" method="POST" class="d-inline ms-2">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-4 shadow-sm"
                                            onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">
                                        Hủy đơn
                                    </button>
                                </form>
                            @endif
                            
                            @if($order->status == 'completed')
                                <a href="{{ url('/account/orders/' . $order->id) }}" class="btn btn-ocean btn-sm rounded-pill px-4 ms-2 shadow-sm">
                                    <i class="fas fa-redo me-1"></i> Mua lại
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');

    body { 
        background-color: #f4f7fa; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }
    
    /* Variables & Utilities */
    .text-ocean { color: #0284c7 !important; }
    .bg-ocean { background-color: #0284c7 !important; }
    .bg-ocean-subtle { background-color: #e0f2fe !important; }
    .btn-ocean { background-color: #0284c7; color: white; border: none; }
    .btn-ocean:hover { background-color: #0369a1; color: white; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2); }
    
    .ls-1 { letter-spacing: 0.5px; }
    .rounded-4 { border-radius: 1rem !important; }

    /* Tabs Styling */
    .order-tabs .nav-link {
        color: #64748b;
        font-weight: 600;
        transition: all 0.3s;
    }
    .order-tabs .nav-link.active {
        background-color: #0284c7 !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.2);
    }

    /* Icon Box */
    .order-icon-box {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    /* Order Card Animation */
    .order-card { 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .order-card:hover { 
        transform: translateY(-4px); 
        box-shadow: 0 12px 24px rgba(0,0,0,0.08) !important;
    }

    /* Line Clamp */
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Backgrounds */
    .bg-light-subtle { background-color: #f8fafc !important; }
    .btn-white { background: white; color: #475569; }
    .btn-white:hover { background: #f1f5f9; color: #0284c7; }

    .empty-state-icon {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
</style>
@endsection