@extends('admin.layout')

@section('title', 'Chỉnh sửa Thú cưng')
@section('header-title', 'Chỉnh sửa Thú cưng: ' . $pet->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pets.update', $pet->id) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Tên thú cưng</label>
                <input type="text" name="name" class="form-control" value="{{ $pet->name }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Giống loại</label>
                <input type="text" name="breed" class="form-control" value="{{ $pet->breed }}" required>
                @error('breed') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4">{{ $pet->description }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Giá</label>
                <input type="number" name="price" class="form-control" value="{{ $pet->price }}" required>
                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select" required>
                    <option value="available" {{ $pet->status === 'available' ? 'selected' : '' }}>Có sẵn</option>
                    <option value="sold" {{ $pet->status === 'sold' ? 'selected' : '' }}>Đã bán</option>
                    <option value="reserved" {{ $pet->status === 'reserved' ? 'selected' : '' }}>Đã đặt cọc</option>
                </select>
                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save"></i> Lưu thay đổi
                </button>
                <a href="{{ route('admin.pets.show', $pet->id) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
