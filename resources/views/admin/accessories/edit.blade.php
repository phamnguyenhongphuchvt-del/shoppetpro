@extends('admin.layout')

@section('title', 'Chỉnh sửa Phụ kiện')
@section('header-title', 'Chỉnh sửa Phụ kiện: ' . $accessory->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.accessories.update', $accessory->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Tên phụ kiện</label>
                <input type="text" name="name" class="form-control" value="{{ $accessory->name }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="5" required>{{ $accessory->description }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Giá</label>
                        <input type="number" name="price" class="form-control" value="{{ $accessory->price }}" step="0.01" required>
                        @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Số lượng tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="{{ $accessory->stock }}" required>
                        @error('stock') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh</label>
                @if($accessory->image)
                    <div class="mb-2">
                        <img src="{{ asset($accessory->image) }}" alt="{{ $accessory->name }}" style="max-width: 200px; max-height: 150px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Để trống nếu không muốn thay đổi</small>
                @error('image') <small class="text-danger d-block">{{ $message }}</small> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save"></i> Lưu thay đổi
                </button>
                <a href="{{ route('admin.accessories.list') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
