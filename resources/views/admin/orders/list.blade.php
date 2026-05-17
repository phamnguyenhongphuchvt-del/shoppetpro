@extends('admin.layout')

@section('title', 'Đơn hàng')
@section('header-title', 'Quản lý đơn hàng')

@section('content')
<div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i>Danh sách đơn hàng</h6>
            <div class="card-tools">
                <form action="{{ route('admin.orders.list') }}" method="GET">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="table_search" value="{{ old('table_search', $search ?? request('table_search')) }}" class="form-control" placeholder="Tìm mã đơn, khách hàng...">
                        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="border-0 ps-4">Mã đơn</th>
                    <th class="border-0">Khách hàng</th>
                    <th class="border-0">Tổng tiền</th>
                    <th class="border-0">Trạng thái</th>
                    <th class="border-0">Ngày tạo</th>
                    <th class="border-0 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-light text-dark border fw-bold">#{{ $order->order_number ?? $order->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-2 bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #e7f1ff;">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $order->user->name ?? 'Khách vãng lai' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-dark fw-bold">{{ number_format($order->total, 0, ',', '.') }} ₫</span>
                    </td>
                    <td>
                        @php
                            $badgeClass = [
                                'completed' => 'success',
                                'pending'   => 'warning',
                                'cancelled' => 'danger'
                            ][$order->status] ?? 'info';
                            
                            $statusText = [
                                'completed' => 'Hoàn thành',
                                'pending'   => 'Chờ xử lý',
                                'cancelled' => 'Đã hủy'
                            ][$order->status] ?? $order->status;
                        @endphp
                        <span class="badge rounded-pill bg-{{ $badgeClass }} bg-opacity-10 text-{{ $badgeClass }} px-3">
                            {{ $statusText }}
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ $order->created_at->format('d/m/Y') }} <br>
                        <i class="far fa-clock"></i> {{ $order->created_at->format('H:i') }}
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary border-0 shadow-sm">
                            <i class="fas fa-eye me-1"></i> Xem
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                        <p>Chưa có đơn hàng nào hôm nay</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <span class="small text-muted">Hiển thị đơn hàng mới nhất</span>
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    /* Hiệu ứng di chuột vào dòng */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: 0.2s;
    }
    /* Chỉnh badge mềm mại hơn */
    .badge.bg-opacity-10 {
        background-color: rgba(var(--bs-primary-rgb), 0.1);
        border: 1px solid transparent;
    }
    .bg-success.bg-opacity-10 { background-color: rgba(40, 167, 69, 0.1) !important; color: #28a745 !important; }
    .bg-warning.bg-opacity-10 { background-color: rgba(255, 193, 7, 0.1) !important; color: #856404 !important; }
    .bg-danger.bg-opacity-10 { background-color: rgba(220, 53, 69, 0.1) !important; color: #dc3545 !important; }
</style>
@endsection