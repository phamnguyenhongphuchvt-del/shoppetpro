@extends('admin.layout')

@section('title', 'Phụ kiện')
@section('header-title', 'Quản lý Phụ kiện')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách Phụ kiện</h3>
    <a href="{{ route('admin.accessories.create') }}" class="btn btn-admin-primary">
        <i class="fas fa-plus"></i> Tạo phụ kiện mới
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên phụ kiện</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accessories as $acc)
                        <tr>
                            <td>
                                @if($acc->image)
                                    <img src="{{ asset($acc->image) }}" alt="{{ $acc->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">Không có ảnh</span>
                                @endif
                            </td>
                            <td><strong>{{ $acc->name }}</strong></td>
                            <td>{{ number_format($acc->price, 0, ',', '.') }} ₫</td>
                            <td>{{ $acc->stock ?? 0 }}</td>
                            <td>{{ $acc->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.accessories.edit', $acc->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.accessories.delete', $acc->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Chưa có phụ kiện nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $accessories->links() }}
</div>
@endsection
