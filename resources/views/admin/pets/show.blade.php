@extends('admin.layout')

@section('title', 'Chi tiết Thú cưng')
@section('header-title', 'Chi tiết Thú cưng: ' . ($pet->name ?? 'N/A'))

@section('content')
<div class="container-fluid">
    {{-- Nút quay lại an toàn --}}
    <div class="mb-3">
        <a href="{{ Route::has('admin.pets.index') ? route('admin.pets.index') : 'javascript:history.back()' }}" class="btn btn-sm btn-light border text-muted">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="row g-0">
                <!-- Cột trái: Hình ảnh -->
                <div class="col-md-5 col-lg-4 bg-light d-flex align-items-center justify-content-center" style="min-height: 350px;">
                    @if($pet->image && file_exists(public_path($pet->image)))
                        <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-paw fa-4x mb-3 opacity-25"></i>
                            <p class="small">Không có hình ảnh</p>
                        </div>
                    @endif
                </div>

                <!-- Cột phải: Thông tin -->
                <div class="col-md-7 col-lg-8 p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="badge bg-soft-primary text-primary mb-2 px-3 py-2 rounded-pill" style="background-color: #e7f1ff;">
                                <i class="fas fa-fingerprint me-1"></i> ID: #{{ $pet->id }}
                            </span>
                            <h2 class="fw-bold text-dark display-6 mb-0">{{ $pet->name }}</h2>
                        </div>
                        <div class="text-end">
                            <div class="text-primary h3 fw-bold mb-0">{{ number_format($pet->price ?? 0, 0, ',', '.') }} ₫</div>
                            <small class="text-muted fw-bold">GIÁ NIÊM YẾT</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="border-start border-4 border-info ps-3">
                                <small class="text-muted d-block text-uppercase fw-bold small">Giống loài</small>
                                <span class="fs-5 fw-semibold text-dark">{{ $pet->breed ?? 'Chưa xác định' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border-start border-4 border-success ps-3">
                                <small class="text-muted d-block text-uppercase fw-bold small">Trạng thái</small>
                                <span class="fs-5 fw-semibold text-dark text-capitalize">{{ $pet->status ?? 'available' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold text-dark mb-2"><i class="fas fa-info-circle me-2 text-muted"></i>Mô tả</label>
                        <div class="p-3 rounded-3 bg-light text-secondary border-0" style="min-height: 100px;">
                            {{ $pet->description ?: 'Không có mô tả chi tiết cho thú cưng này.' }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-5">
                        <div class="text-muted small">
                            <i class="far fa-clock me-1"></i> Cập nhật: {{ optional($pet->updated_at)->format('d/m/Y H:i') ?? 'N/A' }}
                        </div>
                        
                        <div class="d-flex gap-2">
                            {{-- Kiểm tra route edit --}}
                            @if(Route::has('admin.pets.edit'))
                                <a href="{{ route('admin.pets.edit', $pet->id) }}" class="btn btn-warning px-4 rounded-3 fw-bold">
                                    <i class="fas fa-edit me-1"></i> Sửa
                                </a>
                            @endif

                            {{-- Kiểm tra route delete --}}
                            @if(Route::has('admin.pets.delete') || Route::has('admin.pets.destroy'))
                                <form action="{{ Route::has('admin.pets.delete') ? route('admin.pets.delete', $pet->id) : route('admin.pets.destroy', $pet->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4 rounded-3" onclick="return confirm('Xác nhận xóa thú cưng này?')">
                                        <i class="fas fa-trash-alt me-1"></i> Xóa
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-4 { border-radius: 1.2rem !important; }
    .bg-soft-primary { background-color: #e7f1ff; color: #0d6efd; }
    .card { transition: all 0.3s ease; }
    body { background-color: #f4f7f6; }
</style>
@endsection