@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng | PetSHOP PRO')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-ocean">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-ocean">Quản lý</a></li>
            <li class="breadcrumb-item active">Chi tiết đơn hàng</li>
        </ol>
    </nav>

    <h2 class="mb-4 fw-bold text-ocean">Chi tiết đơn hàng #{{ $order->order_number ?? $order->id }}</h2>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="mb-3">Thông tin sản phẩm</h5>
                @php
                    $items = is_array($order->items) ? $order->items : (json_decode($order->items, true) ?? []);
                @endphp
                @foreach($items as $item)
                    @php
                        $display = [
                            'name' => $item['name'] ?? null,
                            'price' => $item['price'] ?? null,
                            'image' => $item['image'] ?? null,
                            'qty' => $item['qty'] ?? ($item['quantity'] ?? 1),
                        ];

                        // If name or image or price missing, try to resolve from models by type/id
                        if (empty($display['name']) || empty($display['image']) || empty($display['price'])) {
                            $type = $item['type'] ?? null;
                            $id = $item['id'] ?? null;
                            if ($type && $id) {
                                if ($type === 'pet') {
                                    $m = \App\Models\Pet::find($id);
                                    if ($m) {
                                        $display['name'] = $display['name'] ?? $m->name;
                                        $display['price'] = $display['price'] ?? $m->price;
                                        $display['image'] = $display['image'] ?? $m->image;
                                    }
                                } elseif ($type === 'accessory' || $type === 'food') {
                                    $m = \App\Models\Accessory::find($id);
                                    if ($m) {
                                        $display['name'] = $display['name'] ?? $m->name;
                                        $display['price'] = $display['price'] ?? $m->price;
                                        $display['image'] = $display['image'] ?? $m->image;
                                    }
                                }
                            }
                        }

                        // Fallbacks
                        $display['name'] = $display['name'] ?? 'Sản phẩm';
                        $display['price'] = $display['price'] ?? 0;
                        $display['image'] = $display['image'] ?? '/images/placeholder.png';
                    @endphp

                    @php
                        $img = $display['image'] ?? '/images/placeholder.png';
                        $imageUrl = preg_match('/^https?:\/\//', $img) ? $img : asset($img);
                    @endphp
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $imageUrl }}" style="width:80px;height:80px;object-fit:cover;" class="rounded-2 me-3">
                        <div>
                            <div class="fw-bold">{{ $display['name'] }}</div>
                            <div class="small text-muted">Số lượng: {{ $display['qty'] }} • Đơn giá: {{ number_format($display['price'],0,',','.') }}₫</div>
                        </div>
                        <div class="ms-auto fw-bold">{{ number_format($display['price'] * $display['qty'],0,',','.') }}₫</div>
                    </div>
                @endforeach
                <hr>
                <div class="text-end fs-4 fw-bold">Tổng: {{ number_format($order->total,0,',','.') }}₫</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="mb-3">Thông tin người mua</h5>
                <div><strong>Tên:</strong> {{ $order->name }}</div>
                <div><strong>Email:</strong> {{ $order->email }}</div>
                <div><strong>Điện thoại:</strong> {{ $order->phone }}</div>
                <div class="mt-2"><strong>Địa chỉ:</strong> {{ $order->address }}</div>
                <div class="mt-3"><strong>Trạng thái:</strong> {{ ucfirst($order->status) }}</div>
                <div class="mt-3 text-center">
                    <a href="/admin" class="btn btn-outline-ocean rounded-pill px-4">Quay lại</a>
                    @if(! in_array($order->status, ['completed','cancelled']))
                        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="d-inline ms-2">
                            @csrf
                            <button type="submit" class="btn btn-light text-danger rounded-pill px-4">Hủy đơn</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
