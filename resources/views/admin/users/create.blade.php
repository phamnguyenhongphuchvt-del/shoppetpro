@extends('admin.layout')

@section('title', 'Tạo Người dùng mới')
@section('header-title', 'Tạo tài khoản hệ thống')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary-soft text-primary me-3" style="width: 40px; height: 40px; background: #e0e7ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Thông tin người dùng mới</h5>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ Route::has('admin.users.store') ? route('admin.users.store') : '#' }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Họ và tên</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-start-0" value="{{ old('name') }}" placeholder="VD: Nguyễn Văn A" required>
                                </div>
                                @error('name') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Địa chỉ Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0" value="{{ old('email') }}" placeholder="email@example.com" required>
                                </div>
                                @error('email') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                                </div>
                                <small class="text-muted" style="font-size: 0.75rem;">Tối thiểu 8 ký tự bao gồm chữ và số.</small>
                                @error('password') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Xác nhận mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-shield-alt text-muted"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Phân quyền tài khoản</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check custom-option">
                                        <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" {{ old('role') === 'user' || !old('role') ? 'checked' : '' }}>
                                        <label class="form-check-label p-3 border rounded w-100 cursor-pointer" for="roleUser">
                                            <i class="fas fa-user-circle d-block mb-2 text-primary"></i>
                                            <span class="fw-bold d-block">Người dùng</span>
                                            <small class="text-muted">Khách mua hàng</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check custom-option">
                                        <input class="form-check-input" type="radio" name="role" id="roleSeller" value="seller" {{ old('role') === 'seller' ? 'checked' : '' }}>
                                        <label class="form-check-label p-3 border rounded w-100 cursor-pointer" for="roleSeller">
                                            <i class="fas fa-store d-block mb-2 text-info"></i>
                                            <span class="fw-bold d-block">Người bán</span>
                                            <small class="text-muted">Quản lý cửa hàng</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check custom-option">
                                        <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                                        <label class="form-check-label p-3 border rounded w-100 cursor-pointer" for="roleAdmin">
                                            <i class="fas fa-user-shield d-block mb-2 text-danger"></i>
                                            <span class="fw-bold d-block">Admin</span>
                                            <small class="text-muted">Toàn quyền hệ thống</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('role') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}" class="btn btn-light px-4 fw-bold text-muted">
                                <i class="fas fa-arrow-left me-2"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-2"></i> Hoàn tất tạo tài khoản
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Nâng cấp giao diện input */
    .form-control {
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
    }
    .form-control:focus {
        background-color: #fff !important;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .input-group-text {
        border: 1px solid #e2e8f0;
    }
    
    /* Hiệu ứng lựa chọn vai trò (Radio cards) */
    .custom-option input[type="radio"] {
        display: none;
    }
    .custom-option label {
        transition: all 0.2s;
        cursor: pointer;
        text-align: center;
        border: 2px solid #f1f5f9 !important;
    }
    .custom-option input[type="radio"]:checked + label {
        border-color: #6366f1 !important;
        background-color: #f8f9ff;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .cursor-pointer { cursor: pointer; }
    
    /* Layout chung */
    .bg-primary-soft { background-color: #eef2ff; }
</style>
@endsection