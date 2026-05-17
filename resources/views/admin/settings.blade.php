@extends('admin.layout')

@section('title', 'Cài đặt hệ thống')
@section('header-title', 'Cài đặt Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Cột bên trái: Thông tin tổng quan -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <i class="fas fa-cog text-primary me-2"></i>
                    <h5 class="mb-0 fw-bold">Cấu hình hệ thống</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Card nhỏ: App Info -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light shadow-sm h-100">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">
                                    <i class="fas fa-info-circle me-1"></i> Thông tin ứng dụng
                                </h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tên ứng dụng:</span>
                                    <span class="badge bg-primary">PetShop Pro</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Phiên bản:</span>
                                    <span class="text-dark fw-medium">1.0.0</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Nền tảng:</span>
                                    <span class="text-dark fw-medium">Laravel Framework</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card nhỏ: Database Stats -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light shadow-sm h-100">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">
                                    <i class="fas fa-database me-1"></i> Thống kê dữ liệu
                                </h6>
                                <div class="row text-center">
                                    <div class="col-4 border-end">
                                        <div class="fw-bold text-dark h5 mb-0">{{ \App\Models\User::count() }}</div>
                                        <small class="text-muted">User</small>
                                    </div>
                                    <div class="col-4 border-end">
                                        <div class="fw-bold text-dark h5 mb-0">{{ \App\Models\Order::count() }}</div>
                                        <small class="text-muted">Đơn hàng</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold text-dark h5 mb-0">{{ \App\Models\Pet::count() + \App\Models\Accessory::count() + \App\Models\Service::count() }}</div>
                                        <small class="text-muted">Sản phẩm</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Danh sách quyền hạn với Checkbox giả lập để nhìn chuyên nghiệp hơn -->
                    <h6 class="mb-3 fw-bold"><i class="fas fa-user-shield me-2 text-danger"></i>Đặc quyền Quản trị viên (Admin)</h6>
                    <div class="row g-2">
                        @php
                            $permissions = [
                                'Quản lý người dùng', 'Duyệt & Sửa thú cưng', 'Cập nhật đơn hàng', 
                                'Tổ chức sự kiện', 'Quản lý dịch vụ', 'Quản lý phụ kiện', 
                                'Báo cáo doanh thu', 'Cấu hình hệ thống'
                            ];
                        @endphp
                        @foreach($permissions as $perm)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-2 border-bottom">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>{{ $perm }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột bên phải: Trạng thái & Action nhanh -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-heartbeat text-success me-2"></i>Trạng thái</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Server Status
                            <span class="badge rounded-pill bg-success">Online</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Database 
                            <span class="text-success">Kết nối tốt</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            SSL Certificate
                            <span class="text-primary">Đã kích hoạt</span>
                        </li>
                    </ul>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { border-radius: 12px; }
    .card-header { border-bottom: 1px solid #f0f0f0; }
    .badge { font-weight: 500; }
    .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important; }
</style>
@endsection