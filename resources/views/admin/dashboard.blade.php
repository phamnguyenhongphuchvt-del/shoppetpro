@extends('admin.layout')

@section('title', 'Bảng điều khiển')
@section('header-title', 'Tổng quan hệ thống')

@section('content')
<style>
    .card-hover { transition: all 0.3s ease; border: none; border-radius: 12px; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .icon-box { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .stat-val { font-size: 1.4rem; font-weight: 700; color: #2d3748; }
    .stat-tit { color: #718096; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; }
    .badge-soft { padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; }
</style>

<div class="container-fluid py-4">
    <!-- Thống kê nhanh -->
    <div class="row mb-4">
        @php
            $cards = [
                ['label' => 'Người dùng', 'value' => $stats['total_users'], 'icon' => 'fa-users', 'bg' => '#e0e7ff', 'color' => '#4338ca'],
                ['label' => 'Đơn hàng', 'value' => $stats['total_orders'], 'icon' => 'fa-shopping-cart', 'bg' => '#e0f2fe', 'color' => '#0369a1'],
                ['label' => 'Thú cưng', 'value' => $stats['total_pets'], 'icon' => 'fa-paw', 'bg' => '#fef3c7', 'color' => '#b45309'],
                ['label' => 'Doanh thu', 'value' => number_format($stats['total_revenue'], 0, ',', '.') . ' ₫', 'icon' => 'fa-wallet', 'bg' => '#dcfce7', 'color' => '#15803d'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="col-md-3 mb-3">
            <div class="card card-hover shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box me-3" style="background: {{ $card['bg'] }}; color: {{ $card['color'] }};">
                        <i class="fas {{ $card['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="stat-tit">{{ $card['label'] }}</div>
                        <div class="stat-val">{{ $card['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <!-- Bảng Đơn hàng -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">📋 Đơn hàng gần đây</h5>
                    @if(Route::has('admin.orders.index'))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light">Xem tất cả</a>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Mã</th>
                                <th>Khách hàng</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_orders as $order)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'Khách vãng lai' }}</td>
                                <td class="text-primary fw-bold">{{ number_format($order->total, 0, ',', '.') }} ₫</td>
                                <td>
                                    <span class="badge badge-soft bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(Route::has('admin.orders.show'))
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary border-0">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4">Chưa có đơn hàng nào</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bảng Người dùng -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-dark">👥 Người dùng mới</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($recent_users as $user)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3 border-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-user text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ $user->name }}</h6>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                        @if(Route::has('admin.users.show'))
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-link btn-sm text-decoration-none">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @endif
                    </div>
                    @empty
                    <p class="text-center py-3">Trống</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection