@extends('admin.layout')

@section('title', 'Quản lý Người dùng')
@section('header-title', 'Danh sách tài khoản')

@section('content')
<style>
    /* Custom CSS để giao diện tinh tế hơn */
    .avatar-circle {
        width: 40px;
        height: 40px;
        background-color: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        color: #495057;
        font-size: 0.9rem;
    }
    .table thead th {
        background-color: #f8fafc;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        border-top: none;
    }
    .badge-soft {
        font-weight: 600;
        padding: 0.5em 0.8em;
        border-radius: 6px;
    }
    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
    }
    .card-stats { border-radius: 12px; border: none; transition: transform 0.2s; }
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-stats shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Tổng người dùng</p>
                            <h3 class="mb-0">{{ $users->total() }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0 fw-bold">👥 Quản lý Người dùng</h4>
                </div>
                <div class="col-md-6 text-end">
                    @if(Route::has('admin.users.create'))
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary px-4 shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-plus-circle me-2"></i>Thêm người dùng
                        </a>
                    @endif
                </div>
            </div>
            <hr class="my-3 opacity-25">
            <div class="row">
                <div class="col-md-4">
                    <form action="{{ route('admin.users.list') }}" method="GET">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" value="{{ old('search', $search ?? request('search')) }}" class="form-control border-start-0 ps-0" placeholder="Tìm tên hoặc email...">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Thành viên</th>
                        <th>Vai trò</th>
                        <th>Ngày tham gia</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $roleColor = match($user->role) {
                                        'admin' => 'danger',
                                        'seller' => 'info',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge badge-soft bg-{{ $roleColor }}-soft text-{{ $roleColor }} border border-{{ $roleColor }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $user->created_at->format('d/m/Y') }} <br> <small>{{ $user->created_at->format('H:i') }}</small></td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    @if(Route::has('admin.users.show'))
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-light btn-action text-primary" title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endif

                                    @if(Route::has('admin.users.edit'))
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-light btn-action text-warning" title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    @if($user->id !== auth()->id() && Route::has('admin.users.delete'))
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-action text-danger" title="Xóa" onclick="return confirm('Bạn chắc chắn muốn xóa người dùng này?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                <p class="text-muted">Không tìm thấy người dùng nào phù hợp.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $users->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection