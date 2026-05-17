@extends('admin.layout')

@section('title', 'Chi tiết Người dùng')
@section('header-title', 'Hồ sơ người dùng')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Profile -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; background: linear-gradient(to right, #ffffff, #f8f9fa);">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="avatar-xl rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold shadow" style="width: 80px; height: 80px; font-size: 2rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <div class="col ms-2">
                    <h3 class="mb-1 fw-bold text-dark">{{ $user->name }}</h3>
                    <p class="text-muted mb-0"><i class="fas fa-envelope me-2"></i>{{ $user->email }}</p>
                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'seller' ? 'info' : 'secondary') }} mt-2">
                        {{ strtoupper($user->role) }}
                    </span>
                </div>
                <div class="col-auto">
                    @if(Route::has('admin.users.edit'))
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-warning btn-sm px-3 rounded-pill">
                            <i class="fas fa-edit me-1"></i> Sửa hồ sơ
                        </a>
                    @endif
                    
                    @if($user->id !== auth()->id() && Route::has('admin.users.delete'))
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="d-inline ms-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill" onclick="return confirm('Xóa người dùng này?')">
                                <i class="fas fa-trash me-1"></i> Xóa
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 pt-3">
            <ul class="nav nav-tabs nav-tabs-bordered border-bottom-0" id="userTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold px-4" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Thông tin chung</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">Đơn hàng ({{ count($orders) }})</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4" id="pets-tab" data-bs-toggle="tab" data-bs-target="#pets" type="button" role="tab">Thú cưng ({{ count($pets) }})</button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content pt-2" id="userTabContent">
                
                <!-- Tab: Thông tin chung -->
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small text-uppercase fw-bold">Ngày đăng ký</label>
                            <p class="fw-bold">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small text-uppercase fw-bold">Trạng thái tài khoản</label>
                            <p><span class="badge bg-light text-success border border-success px-3">Hoạt động</span></p>
                        </div>
                    </div>
                </div>

                <!-- Tab: Đơn hàng -->
                <div class="tab-pane fade" id="orders" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Mã đơn</th>
                                    <th class="border-0">Tổng tiền</th>
                                    <th class="border-0">Trạng thái</th>
                                    <th class="border-0 text-end">Ngày tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td class="fw-bold text-primary">
                                        @if(Route::has('admin.orders.show'))
                                            <a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a>
                                        @else
                                            #{{ $order->id }}
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark">{{ number_format($order->total_price ?? $order->total, 0, ',', '.') }} ₫</td>
                                    <td><span class="badge rounded-pill bg-success-soft text-success border border-success">{{ $order->status }}</span></td>
                                    <td class="text-end text-muted">{{ $order->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted small italic">Chưa có lịch sử giao dịch</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab: Thú cưng -->
                <div class="tab-pane fade" id="pets" role="tabpanel">
                    <div class="d-flex justify-content-end mb-3">
                        @if(Route::has('admin.users.pets.create'))
                            <a href="{{ route('admin.users.pets.create', $user->id) }}" class="btn btn-success btn-sm rounded-pill shadow-sm">
                                <i class="fas fa-plus me-1"></i> Thêm thú cưng mới
                            </a>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Thú cưng</th>
                                    <th class="border-0">Loại/Giống</th>
                                    <th class="border-0">Giá niêm yết</th>
                                    <th class="border-0 text-center">Trạng thái</th>
                                    <th class="border-0 text-end">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pets as $pet)
                                <tr>
                                    <td>
                                        @if(Route::has('admin.pets.show'))
                                            <a href="{{ route('admin.pets.show', $pet->id) }}" class="fw-bold">{{ $pet->name }}</a>
                                        @else
                                            <span class="fw-bold">{{ $pet->name }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $pet->breed }}</td>
                                    <td class="text-success fw-bold">{{ number_format($pet->price, 0, ',', '.') }} ₫</td>
                                    <td class="text-center">
                                        @php
                                            $petStatusColor = match($pet->status) {
                                                'sold' => 'danger',
                                                'available' => 'success',
                                                default => 'warning'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $petStatusColor }}">{{ $pet->status ?? 'Chờ' }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if($pet->status !== 'available' && Route::has('admin.pets.publish'))
                                            <form action="{{ route('admin.pets.publish', $pet->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm rounded-pill">
                                                    <i class="fas fa-upload me-1"></i> Đăng bán
                                                </button>
                                            </form>
                                        @elseif($pet->status === 'available')
                                            <span class="text-success small fw-bold"><i class="fas fa-check-circle"></i> Đang bán</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted small italic">Người dùng này chưa có thú cưng</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Tabs styling */
    .nav-tabs-bordered .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        transition: all 0.3s;
    }
    .nav-tabs-bordered .nav-link.active {
        color: #0d6efd;
        border-bottom: 3px solid #0d6efd;
        background: transparent;
    }
    .bg-success-soft { background-color: #e8f5e9; }
    .avatar-xl { border: 4px solid #fff; }
    .table thead th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .nav-link:hover { border-bottom: 3px solid #dee2e6; }
</style>
@endsection