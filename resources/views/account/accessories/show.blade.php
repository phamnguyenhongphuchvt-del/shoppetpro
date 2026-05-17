@extends('layouts.app')

@section('title', $item->name)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ $item->image ?? '/images/default-product.jpg' }}" class="img-fluid" alt="{{ $item->name }}">
        </div>
        <div class="col-md-6">
            <h2>{{ $item->name }}</h2>
            <p class="text-success fw-bold">{{ number_format($item->price,0,',','.') }} VND</p>
            <p>{!! nl2br(e($item->description)) !!}</p>

            <form action="{{ route('accessories.addToCart', $item->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="qty" class="form-control" value="1" min="1" max="{{ $item->stock }}">
                </div>
                <button class="btn btn-primary">Thêm vào giỏ hàng</button>
            </form>
        </div>
    </div>
</div>
@endsection
