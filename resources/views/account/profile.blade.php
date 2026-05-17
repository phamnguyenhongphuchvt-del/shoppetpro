@extends('layouts.app')

@section('title', 'Tài khoản của tôi | PetSHOP PRO')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="profile-cover"></div> <div class="card-body text-center p-4">
                    <div class="avatar-placeholder mb-3 mt-n5">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0ea5e9&color=fff&size=128" 
                             class="rounded-circle shadow border border-4 border-white" alt="Avatar" style="width: 100px; height: 100px;">
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    
                    <div class="nav flex-column nav-pills text-start bg-light p-2 rounded-3">
                        <a class="nav-link active mb-1" href="#"><i class="fas fa-user-circle me-2"></i> Hồ sơ cá nhân</a>
                        <a class="nav-link mb-1 text-dark hover-blue" href="{{ route('account.orders') }}"><i class="fas fa-box-open me-2"></i> Đơn hàng đã mua</a>
                        <a class="nav-link mb-1 text-dark hover-blue" href="{{ route('account.address') }}"><i class="fas fa-map-marker-alt me-2"></i> Địa chỉ nhận hàng</a>
                        <hr class="my-2">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="nav-link text-danger hover-red btn btn-link p-0 d-inline-flex align-items-center" style="font-size: 0.95rem;">
                                <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 py-4 px-4">
                            <h5 class="mb-0 fw-bold text-ocean"><i class="fas fa-user-circle me-2"></i>Thông tin cá nhân</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="info-group mb-3">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Họ và tên</label>
                                <div class="fs-6 fw-bold p-3 bg-light rounded-3 text-dark">{{ $user->name }}</div>
                            </div>
                            <div class="info-group mb-3">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Email</label>
                                <div class="fs-6 fw-bold p-3 bg-light rounded-3 text-dark">{{ $user->email }}</div>
                            </div>
                            <div class="info-group mb-0">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Số điện thoại</label>
                                <div class="fs-6 p-3 bg-light rounded-3 text-dark">{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 py-4 px-4">
                            <h5 class="mb-0 fw-bold text-ocean"><i class="fas fa-shield-alt me-2"></i>Tài khoản</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="info-group mb-3">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Ngày đăng ký</label>
                                <div class="fs-6 p-3 bg-light rounded-3">{{ $user->created_at->format('d/m/Y') }}</div>
                            </div>
                            <div class="info-group mb-3">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Cấp thành viên</label>
                                <div class="p-3 bg-light rounded-3">
                                    <span class="badge bg-ocean-subtle text-ocean border border-ocean">{{ ucfirst($user->role ?? 'Khách hàng') }}</span>
                                </div>
                            </div>
                            <div class="info-group mb-0">
                                <label class="text-muted small text-uppercase fw-bold mb-1">Mã người dùng</label>
                                <div class="fs-6 p-3 bg-light rounded-3">#{{ $user->id }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 py-4 px-4">
                            <h5 class="mb-0 fw-bold text-ocean"><i class="fas fa-bolt me-2"></i>Truy cập nhanh</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <a href="{{ route('account.orders') }}" class="quick-card d-block text-center p-3 rounded-4 bg-ocean-subtle text-ocean text-decoration-none">
                                        <div class="fs-4 mb-2"><i class="fas fa-box-open"></i></div>
                                        <div class="fw-bold">Đơn hàng</div>
                                        <div class="small text-muted">Xem lịch sử mua hàng</div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('account.address') }}" class="quick-card d-block text-center p-3 rounded-4 bg-light text-dark text-decoration-none">
                                        <div class="fs-4 mb-2"><i class="fas fa-map-marker-alt"></i></div>
                                        <div class="fw-bold">Địa chỉ</div>
                                        <div class="small text-muted">Cập nhật địa chỉ mới</div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('account.password') }}" class="quick-card d-block text-center p-3 rounded-4 bg-light text-dark text-decoration-none">
                                        <div class="fs-4 mb-2"><i class="fas fa-key"></i></div>
                                        <div class="fw-bold">Mật khẩu</div>
                                        <div class="small text-muted">Đổi mật khẩu an toàn</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f7ff; font-family: 'Inter', sans-serif; }
    
    /* Màu xanh nước biển chủ đạo */
    .text-ocean { color: #0284c7 !important; }
    .bg-ocean { background-color: #0284c7 !important; }
    .bg-ocean-subtle { background-color: #e0f2fe !important; }
    .border-ocean { border-color: #bae6fd !important; }
    
    .profile-cover { height: 80px; background: linear-gradient(90deg, #0284c7 0%, #38bdf8 100%); }
    .mt-n5 { margin-top: -3rem !important; }
    
    .nav-pills .nav-link.active { background-color: #0284c7; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3); }
    .hover-blue:hover { background-color: #f1f5f9; color: #0284c7 !important; }
    
    .btn-ocean { background-color: #0284c7; color: white; border: none; transition: all 0.3s; }
    .btn-ocean:hover { background-color: #0369a1; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2); }
    
    .quick-card {
        transition: all 0.3s ease;
    }
    .quick-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(2, 132, 199, 0.12);
    }
    .border-dashed { border-style: dashed !important; }
    .rounded-4 { border-radius: 1.25rem !important; }
    .card { border: none; }
</style>
@endsection