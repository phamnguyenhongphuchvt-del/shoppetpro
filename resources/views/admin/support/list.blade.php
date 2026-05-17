@extends('admin.layout')

@section('title', 'Hỗ trợ khách hàng')
@section('header-title', 'Hỗ trợ khách hàng')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h3 class="fw-bold text-dark mb-0">Trung tâm Hỗ trợ</h3>
            <p class="text-muted small mb-0">Quản lý và phản hồi các yêu cầu từ người dùng.</p>
        </div>
       
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-uppercase small">Tổng yêu cầu</h6>
                    <h2 class="mb-0 fw-bold">{{ $conversations->total() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small">Đang mở (Open)</h6>
                    <h2 class="mb-0 fw-bold">{{ $conversations->where('status', 'open')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-secondary border-4">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small">Đã đóng</h6>
                    <h2 class="mb-0 fw-bold">{{ $conversations->where('status', 'closed')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 fw-bold">Danh sách hội thoại</h5>
                </div>
                <div class="col-auto">
                    <form method="GET" action="{{ route('admin.support.list') }}" class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm kiếm...">
                        <button class="btn btn-white border-start" type="submit">
                            <i class="fas fa-search text-muted"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4" style="width: 80px;">ID</th>
                            <th>Khách hàng</th>
                            <th>Nội dung yêu cầu</th>
                            <th class="text-center">Trạng thái</th>
                            <th>Cập nhật cuối</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($conversations as $conversation)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">#{{ $conversation->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; background-color: #e7f1ff;">
                                        {{ strtoupper(substr($conversation->user?->name ?? 'K', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold mb-0 text-dark">{{ $conversation->user?->name ?? 'Khách vãng lai' }}</div>
                                        <div class="small text-muted">{{ $conversation->user?->email ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-truncate" style="max-width: 300px;">
                                    {{ \Illuminate\Support\Str::limit($conversation->last_message, 80) }}
                                </p>
                            </td>
                            <td class="text-center">
                                @php
                                    $statusClass = [
                                        'open' => 'bg-success',
                                        'pending' => 'bg-warning text-dark',
                                        'closed' => 'bg-secondary'
                                    ][$conversation->status] ?? 'bg-light text-dark';
                                @endphp
                                <span class="badge rounded-pill {{ $statusClass }} px-3 py-2" style="font-size: 0.75rem;">
                                    {{ strtoupper($conversation->status) }}
                                </span>
                            </td>
                            <td class="small">
                                <div class="text-dark">{{ $conversation->updated_at->format('d/m/Y') }}</div>
                                <div class="text-muted">{{ $conversation->updated_at->format('H:i') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.support.show', $conversation->id) }}" class="btn btn-sm btn-white border shadow-sm px-3 hover-primary">
                                    <i class="fas fa-reply me-1 text-primary"></i> Phản hồi
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No data" style="width: 80px; opacity: 0.5;">
                                <p class="mt-3 text-muted">Chưa có yêu cầu nào cần xử lý hôm nay.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <span class="small text-muted">Hiển thị bản ghi {{ $conversations->firstItem() }} đến {{ $conversations->lastItem() }}</span>
                <div>
                    {{ $conversations->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { border-radius: 12px; transition: all 0.3s ease; }
    .table thead th { font-weight: 600; border-top: none; }
    .table tbody tr:hover { background-color: #f8f9fa; }
    .hover-primary:hover { background-color: #0d6efd !important; color: white !important; }
    .hover-primary:hover i { color: white !important; }
    .avatar-sm { font-size: 0.9rem; flex-shrink: 0; }
    .bg-soft-primary { background-color: #e7f1ff; color: #0d6efd; }
    .pagination { margin-bottom: 0; }
</style>
@endsection