@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <!-- Header Section -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('account.orders') }}" class="text-decoration-none text-muted">Đơn hàng</a></li>
                        <li class="breadcrumb-item active fw-bold text-ocean">Chi tiết #{{ $order->id }}</li>
                    </ol>
                    <h2 class="fw-bold m-0 text-dark">Đơn hàng <span class="text-ocean">#{{ $order->id }}</span></h2>
                </nav>
                <div class="d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-white shadow-sm rounded-pill px-3">
                        <i class="bi bi-printer me-2"></i>In hóa đơn
                    </button>
                    @if($order->status == 'completed')
                    <a href="{{ route('account.orders.reorder', $order->id) }}" class="btn btn-ocean shadow-sm rounded-pill px-3 text-white">
                        <i class="bi bi-arrow-repeat me-2"></i>Mua lại
                    </a>
                    @endif
                </div>
            </div>

            <!-- Order Status Timeline (MỚI) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="order-tracking d-flex justify-content-between position-relative">
                        @php
                            $steps = [
                                'pending' => ['label' => 'Đã đặt hàng', 'icon' => 'bi-file-earmark-text'],
                                'processing' => ['label' => 'Đang xử lý', 'icon' => 'bi-gear'],
                                'shipping' => ['label' => 'Đang giao', 'icon' => 'bi-truck'],
                                'completed' => ['label' => 'Hoàn thành', 'icon' => 'bi-check2-circle']
                            ];
                            $currentStatusIndex = array_search($order->status, array_keys($steps));
                            if($order->status == 'cancelled') $currentStatusIndex = -1;
                        @endphp

                        @foreach($steps as $key => $step)
                            @php
                                $index = array_search($key, array_keys($steps));
                                $isActive = $index <= $currentStatusIndex;
                            @endphp
                            <div class="step-item text-center {{ $isActive ? 'active' : '' }}">
                                <div class="step-icon shadow-sm mx-auto mb-2">
                                    <i class="bi {{ $step['icon'] }}"></i>
                                </div>
                                <div class="step-text fw-bold small text-muted">{{ $step['label'] }}</div>
                            </div>
                        @endforeach
                        <div class="progress-line"></div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column: Products -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 px-4 border-bottom">
                            <h5 class="mb-0 fw-bold">Sản phẩm ({{ count(is_array($order->items) ? $order->items : json_decode($order->items, true)) }})</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="bg-light-subtle">
                                        <tr class="small text-muted text-uppercase">
                                            <th class="ps-4 py-3 border-0">Sản phẩm</th>
                                            <th class="text-center border-0">Số lượng</th>
                                            <th class="text-end pe-4 border-0">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $items = is_array($order->items) ? $order->items : json_decode($order->items, true);
                                        @endphp
                                        @foreach($items as $item)
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset($item['image'] ?? 'images/placeholder.png') }}" 
                                                             class="rounded-3 border shadow-sm me-3 object-fit-cover" 
                                                             style="width: 64px; height: 64px;">
                                                        <div>
                                                            <div class="fw-bold text-dark mb-0">{{ $item['name'] }}</div>
                                                            <small class="text-muted">{{ number_format($item['price']) }}₫</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center fw-semibold">x{{ $item['qty'] }}</td>
                                                <td class="text-end pe-4 fw-bold text-ocean">{{ number_format($item['price'] * $item['qty']) }}₫</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white p-4 border-top">
                            <div class="row justify-content-end">
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Tạm tính:</span>
                                        <span class="fw-semibold text-dark">{{ number_format($order->total) }}₫</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Phí vận chuyển:</span>
                                        <span class="text-success fw-bold small">MIỄN PHÍ</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                        <span class="fw-bold fs-5">Tổng cộng:</span>
                                        <span class="fw-bold fs-3 text-ocean">{{ number_format($order->total) }}₫</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Customer Info -->
                <div class="col-lg-4">
                    <!-- Shipping Info -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3 d-flex align-items-center">
                                <i class="bi bi-geo-alt me-2 text-ocean"></i>Địa chỉ nhận hàng
                            </h6>
                            <p class="mb-1 fw-bold text-dark">{{ Auth::user()->name }}</p>
                            <p class="mb-1 text-muted small"><i class="bi bi-telephone me-2"></i>{{ Auth::user()->phone ?? 'Chưa cập nhật' }}</p>
                            <p class="mb-0 text-muted small"><i class="bi bi-house-door me-2"></i>{{ $order->address ?? 'Địa chỉ mặc định' }}</p>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3 d-flex align-items-center">
                                <i class="bi bi-credit-card me-2 text-ocean"></i>Phương thức thanh toán
                            </h6>
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light-subtle border mb-3">
                                <i class="bi bi-bank2 fs-4 me-3 text-ocean"></i>
                                <div>
                                    <div class="fw-bold small">Chuyển khoản ngân hàng</div>
                                    <div class="small text-muted mt-1">Trạng thái: 
                                        <span class="text-{{ $order->status == 'completed' ? 'success' : 'warning' }} fw-bold">
                                            {{ $order->status == 'completed' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="p-3 rounded-3 bg-white border">
                                        <div class="small text-muted mb-1">Ngân hàng</div>
                                        <div class="fw-bold">{{ config('payment.bank.name') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 bg-white border">
                                        <div class="small text-muted mb-1">Số tài khoản</div>
                                        <div class="fw-bold">{{ config('payment.bank.account_number') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 bg-white border">
                                        <div class="small text-muted mb-1">Chủ tài khoản</div>
                                        <div class="fw-bold">{{ config('payment.bank.account_holder') }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-3 rounded-3 bg-white border">
                                        <div class="small text-muted mb-1">Số tiền</div>
                                        <div class="fw-bold">{{ number_format($order->total, 0, ',', '.') }} {{ config('payment.currency') }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-3 rounded-3 bg-white border">
                                        <div class="small text-muted mb-1">Nội dung chuyển khoản</div>
                                        <div class="fw-bold text-primary">{{ $order->payment_code ?? 'Chưa có mã thanh toán' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(!empty($qrUrl))
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body text-center p-4">
                            <h6 class="fw-bold mb-3">Quét QR để thanh toán nhanh</h6>
                            <img src="{{ $qrUrl }}" alt="QR thanh toán" class="img-fluid mx-auto" style="max-width: 280px;">
                            <p class="small text-muted mt-3 mb-0">Quét mã QR để lấy thông tin chuyển khoản nhanh chóng.</p>
                        </div>
                    </div>
                    @endif

                    <!-- Support Box -->
                    <div class="card bg-ocean text-white border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 text-center">
                            <h6 class="fw-bold">Bạn gặp vấn đề?</h6>
                            <p class="small opacity-75 mb-3">Liên hệ với chúng tôi để được hỗ trợ về đơn hàng này.</p>
                            <a href="{{ route('contact') }}" class="btn btn-light rounded-pill btn-sm px-4 fw-bold">Liên hệ ngay</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('account.orders') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-2"></i>QUAY LẠI LỊCH SỬ ĐƠN HÀNG
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Biến màu sắc */
    :root {
        --ocean-blue: #0284c7;
        --ocean-light: #e0f2fe;
    }

    body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
    .text-ocean { color: var(--ocean-blue) !important; }
    .bg-ocean { background-color: var(--ocean-blue) !important; }
    .bg-light-subtle { background-color: #f8fafc !important; }
    .btn-white { background: white; border: 1px solid #e2e8f0; }
    .btn-white:hover { background: #f8fafc; }

    /* Timeline Styling */
    .order-tracking { height: 100px; }
    .step-item { z-index: 2; width: 100px; position: relative; }
    .step-icon {
        width: 45px; height: 45px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #94a3b8;
        transition: all 0.3s ease;
    }
    .step-item.active .step-icon {
        background: var(--ocean-blue);
        border-color: var(--ocean-blue);
        color: white;
        box-shadow: 0 0 15px rgba(2, 132, 199, 0.3);
    }
    .step-item.active .step-text { color: var(--ocean-blue) !important; }
    
    .progress-line {
        position: absolute;
        top: 22px;
        left: 5%;
        width: 90%;
        height: 3px;
        background: #e2e8f0;
        z-index: 1;
    }
    .step-item.active ~ .progress-line { /* Logic CSS để tô màu thanh line sẽ cần chút JS hoặc logic render Blade phức tạp hơn, ở đây demo background tĩnh */ }

    /* UI Components */
    .card { border: none; }
    .rounded-4 { border-radius: 1rem !important; }
    .object-fit-cover { object-fit: cover; }
    
    @media print {
        .btn, .order-tracking, .breadcrumb, footer, .support-box { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #eee !important; }
    }
</style>
@endsection