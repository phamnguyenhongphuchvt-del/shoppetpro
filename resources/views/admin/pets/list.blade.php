@extends('admin.layout')

@section('title', 'Quản lý Thú cưng')
@section('header-title', 'Danh sách Thú cưng')

@section('content')
<div class="container-fluid">
    <!-- Header & Action Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Quản lý kho thú cưng</h3>
            <p class="text-muted small mb-0">Bạn đang có tổng cộng {{ $pets->total() }} thú cưng trong hệ thống.</p>
        </div>
        <a href="{{ route('admin.pets.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="fas fa-plus-circle me-2"></i>Thêm thú cưng mới
        </a>
    </div>

    <!-- Filter Bar (Optional but Recommended) -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pets.list') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="table_search" value="{{ old('table_search', $search ?? request('table_search')) }}" class="form-control border-start-0 ps-0 shadow-none" placeholder="Tìm tên hoặc giống loài...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select shadow-none">
                        <option value="all" {{ ($status ?? request('status')) === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                        <option value="available" {{ ($status ?? request('status')) === 'available' ? 'selected' : '' }}>Có sẵn</option>
                        <option value="sold" {{ ($status ?? request('status')) === 'sold' ? 'selected' : '' }}>Đã bán</option>
                        <option value="pending" {{ ($status ?? request('status')) === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-light w-100">Lọc dữ liệu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold text-muted" style="width: 80px;">Ảnh</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Thông tin Thú cưng</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Giống loại</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Giá niêm yết</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Người đăng</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted text-center">Trạng thái</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pets as $pet)
                            <tr>
                                <td class="ps-4">
                                    @if($pet->image)
                                        <img src="{{ asset($pet->image) }}" class="rounded-3 shadow-sm border" alt="{{ $pet->name }}" style="width: 55px; height: 55px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 bg-light d-flex align-items-center justify-content-center border" style="width: 55px; height: 55px;">
                                            <i class="fas fa-paw text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $pet->name }}</div>
                                    <div class="text-muted small">ID: #PET-{{ $pet->id }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">{{ $pet->breed }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">{{ number_format($pet->price, 0, ',', '.') }} ₫</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-xs me-2">
                                            <span class="avatar-title rounded-circle bg-soft-primary text-primary small p-1 border">
                                                {{ strtoupper(substr($pet->user->name ?? 'N', 0, 1)) }}
                                            </span>
                                        </div>
                                        <span class="small">{{ $pet->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass = [
                                            'available' => 'bg-success-soft text-success',
                                            'sold' => 'bg-danger-soft text-danger',
                                            'pending' => 'bg-warning-soft text-warning'
                                        ][$pet->status ?? 'available'] ?? 'bg-secondary-soft text-secondary';
                                        
                                        $statusName = [
                                            'available' => 'Có sẵn',
                                            'sold' => 'Đã bán',
                                            'pending' => 'Chờ duyệt'
                                        ][$pet->status ?? 'available'] ?? ($pet->status ?? 'available');
                                    @endphp
                                    <span class="badge rounded-pill {{ $statusClass }} px-3 py-2">
                                        <i class="fas fa-circle me-1 small"></i> {{ $statusName }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <a href="{{ route('admin.pets.show', $pet->id) }}" class="btn btn-white btn-sm" title="Xem chi tiết">
                                            <i class="fas fa-eye text-info"></i>
                                        </a>
                                        <a href="{{ route('admin.pets.edit', $pet->id) }}" class="btn btn-white btn-sm" title="Chỉnh sửa">
                                            <i class="fas fa-edit text-warning"></i>
                                        </a>
                                        <form action="{{ route('admin.pets.delete', $pet->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-white btn-sm text-danger" onclick="return confirm('Bạn chắc chắn muốn xóa thú cưng này?')" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No data" style="width: 100px; opacity: 0.5;">
                                    <p class="mt-3 text-muted">Chưa có thú cưng nào được đăng bán.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            Hiển thị từ {{ $pets->firstItem() }} đến {{ $pets->lastItem() }} của {{ $pets->total() }} thú cưng
        </div>
        <div>
            {{ $pets->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<style>
    /* Custom Soft Badges */
    .bg-success-soft { background-color: #e1f6e1; color: #28a745; }
    .bg-danger-soft { background-color: #fce8e8; color: #dc3545; }
    .bg-warning-soft { background-color: #fff9e6; color: #ffc107; }
    .bg-secondary-soft { background-color: #f8f9fa; color: #6c757d; }
    .bg-soft-primary { background-color: #eef2ff; color: #4e73df; }
    
    .btn-white { background: #fff; border: 1px solid #e3e6f0; }
    .btn-white:hover { background: #f8f9fa; color: inherit; }
    
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: 0.2s; }
    .avatar-xs { width: 24px; height: 24px; display: inline-block; line-height: 24px; text-align: center; }
    
    .pagination { margin-bottom: 0; }
</style>
@endsection