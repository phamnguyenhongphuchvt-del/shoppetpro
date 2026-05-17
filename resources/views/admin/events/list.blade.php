@extends('admin.layout')

@section('title', 'Quản lý Sự kiện')
@section('header-title', 'Danh sách Sự kiện')

@section('content')
<style>
    :root {
        --event-card-radius: 15px;
        --event-primary: #4361ee;
    }

    .event-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }
    
    tr:hover .event-img {
        transform: scale(1.1);
    }

    .table thead th {
        background-color: #f8fafc;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
    }

    .status-badge {
        font-size: 0.75rem;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
    }

    .search-input {
        border-radius: 10px;
        padding-left: 35px;
        border: 1px solid #e2e8f0;
    }

    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        border: none;
        transition: all 0.2s;
    }

    .btn-action:hover {
        background: var(--event-primary);
        color: white !important;
        transform: translateY(-2px);
    }

    .btn-action.delete:hover {
        background: #ef4444;
    }
</style>

<div class="container-fluid py-4">
    <!-- Header & Action -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold mb-1">📅 Danh sách Sự kiện</h3>
            <p class="text-muted small mb-0">Bạn có tổng cộng {{ $events->total() }} sự kiện trong hệ thống</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            @if(Route::has('admin.events.create'))
                <a href="{{ route('admin.events.create') }}" class="btn btn-primary px-4 shadow-sm fw-bold" style="border-radius: 10px; background: var(--event-primary)">
                    <i class="fas fa-plus me-2"></i> Tạo mới
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body py-3">
            <form action="{{ route('admin.events.list') }}" method="GET" class="row g-3">
                <div class="col-md-4 position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" class="form-control search-input" placeholder="Tìm tên sự kiện, địa điểm..." value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select border-0 bg-light" style="border-radius: 10px;">
                        <option value="">Tất cả trạng thái</option>
                        <option value="upcoming" {{ ($status ?? '') === 'upcoming' ? 'selected' : '' }}>Sắp diễn ra</option>
                        <option value="ongoing" {{ ($status ?? '') === 'ongoing' ? 'selected' : '' }}>Đang diễn ra</option>
                        <option value="ended" {{ ($status ?? '') === 'ended' ? 'selected' : '' }}>Đã kết thúc</option>
                    </select>
                </div>
                <div class="col text-end">
                    <button type="submit" class="btn btn-light px-4 fw-bold" style="border-radius: 10px;">Lọc</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Table -->
    <div class="card shadow-sm border-0" style="border-radius: var(--event-card-radius); overflow: hidden;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Sự kiện</th>
                            <th>Thời gian</th>
                            <th>Địa điểm</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="position-relative">
                                            @if($event->image)
                                                <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="event-img">
                                            @else
                                                <div class="event-img bg-light d-flex align-items-center justify-content-center text-muted border">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ms-3">
                                            <div class="fw-bold text-dark mb-0">{{ $event->title }}</div>
                                            <span class="text-muted" style="font-size: 0.7rem;">ID: #{{ $event->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-secondary" style="font-size: 0.85rem;">
                                            <i class="far fa-calendar-check me-1 text-primary"></i>
                                            {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d/m/Y') : '--' }}
                                        </span>
                                        <span class="text-muted small">Tạo: {{ $event->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 180px;" title="{{ $event->location }}">
                                        <i class="fas fa-map-marker-alt me-1 text-danger opacity-75"></i>
                                        <span class="small">{{ $event->location ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    {{-- Logic ví dụ về trạng thái --}}
                                    @if($event->start_date > now())
                                        <span class="status-badge bg-info-subtle text-info">Sắp diễn ra</span>
                                    @else
                                        <span class="status-badge bg-success-subtle text-success">Đã hoàn thành</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if(Route::has('admin.events.edit'))
                                            <a href="{{ route('admin.events.edit', $event->id) }}" class="btn-action shadow-sm" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif

                                        @if(Route::has('admin.events.delete'))
                                            <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action delete shadow-sm text-danger" title="Xóa" onclick="return confirm('Xác nhận xóa sự kiện?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" width="80" class="opacity-25 mb-3" alt="Empty">
                                    <p class="text-muted fw-bold">Không tìm thấy sự kiện nào khớp với yêu cầu!</p>
                                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-primary">Làm mới danh sách</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($events->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Hiển thị bản ghi {{ $events->firstItem() }} đến {{ $events->lastItem() }}</span>
                    {{ $events->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection