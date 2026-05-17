@extends('admin.layout')

@section('title', 'Dịch vụ')

@section('content')
<!-- Header: Sử dụng cấu trúc chuẩn để khớp với Header chung của Admin -->
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title" style="font-weight: 600; font-size: 1.5rem;">
                {{ __('Quản lý Dịch vụ') }}
            </h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary px-3">
                <i class="fas fa-plus me-1"></i> Thêm mới
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color: #fcfcfc;">
                <tr>
                    <th width="80" class="ps-4 border-bottom-0 text-muted small text-uppercase">Ảnh</th>
                    <th class="border-bottom-0 text-muted small text-uppercase">Tên dịch vụ</th>
                    <th class="border-bottom-0 text-muted small text-uppercase">Giá</th>
                    <th class="border-bottom-0 text-muted small text-uppercase">Ngày tạo</th>
                    <th width="120" class="pe-4 border-bottom-0 text-end text-muted small text-uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td class="ps-4">
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" 
                                     alt="{{ $service->title }}" 
                                     style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 45px; height: 45px; border-radius: 6px; color: #ccc;">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $service->title }}</div>
                            <small class="text-muted">#{{ $service->id }}</small>
                        </td>
                        <td>
                            <span class="text-dark fw-500">{{ number_format($service->price, 0, ',', '.') }} ₫</span>
                        </td>
                        <td class="text-muted small">
                            {{ $service->created_at->format('d/m/Y') }}
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.services.edit', $service->id) }}" 
                                   class="btn btn-light btn-sm border" 
                                   style="width: 32px; height: 32px; padding: 0; line-height: 32px;">
                                    <i class="fas fa-pencil-alt text-warning"></i>
                                </a>
                                
                                <form action="{{ route('admin.services.delete', $service->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-light btn-sm border" 
                                            style="width: 32px; height: 32px; padding: 0; line-height: 32px;"
                                            onclick="return confirm('Xác nhận xóa?')">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            Chưa có dữ liệu dịch vụ nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center text-muted small">
        <div>Hiển thị {{ $services->count() }} trên tổng số {{ $services->total() }} dịch vụ</div>
        <div>{{ $services->links('pagination::bootstrap-4') }}</div>
    </div>
</div>

<style>
    /* Chỉ thêm các thuộc tính bổ trợ cực nhẹ để giữ tính đồng bộ */
    .table thead th { font-weight: 600; font-size: 11px; letter-spacing: 0.5px; }
    .btn-light:hover { background-color: #f0f0f0; border-color: #ddd; }
    .gap-2 { gap: 0.5rem !important; }
</style>
@endsection