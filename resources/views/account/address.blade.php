@extends('layouts.app')

@section('title', 'Địa chỉ của tôi | PetSHOP PRO')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h5 class="mb-0 fw-bold text-ocean"><i class="fas fa-map-marker-alt me-2"></i>Quản lý địa chỉ</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    @if(session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('account.address.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" placeholder="Số điện thoại">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mã bưu chính</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', auth()->user()->postal_code) }}" placeholder="Mã bưu chính">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Địa chỉ chi tiết</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Số nhà, tên đường...">{{ old('address', auth()->user()->address) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tỉnh / Thành phố</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', auth()->user()->city) }}" placeholder="Ví dụ: TP. Hồ Chí Minh">
                        </div>

                        <button type="submit" class="btn btn-ocean rounded-pill px-4 py-2">Lưu địa chỉ</button>
                        <a href="{{ route('account.profile') }}" class="btn btn-link text-muted ms-3">Quay lại hồ sơ</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
