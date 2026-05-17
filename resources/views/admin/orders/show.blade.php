@extends('admin.layout')

@section('title', 'Chi tiết Đơn hàng')
@section('header-title', 'Chi tiết Đơn hàng #' . $order->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Cột trái: Thông tin sản phẩm & Khách hàng -->
        <div class="col-lg-8">
            <!-- Card: Thông tin khách hàng -->
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <i class="fas fa-user-circle text-primary me-2 fa-lg"></i>
                    <h5 class="mb-0 fw-bold">Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 border-end">
                            <p class="text-muted mb-1">Tên khách hàng</p>
                            <h6><a href="{{ route('admin.users.show', $order->user_id) }}" class="text-decoration-none fw-bold text-dark">{{ $order->user->name }}</a></h6>
                            
                            <p class="text-muted mb-1 mt-3">Email liên hệ</p>
                            <h6>{{ $order->user->email }}</h6>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <p class="text-muted mb-1">Mã đơn hàng</p>
                            <h6 class="text-primary fw-bold">#{{ $order->id }}</h6>

                            <p class="text-muted mb-1 mt-3">Tổng giá trị</p>
                            <h5 class="text-danger fw-bold">{{ number_format($order->total, 0, ',', '.') }} ₫</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Danh sách sản phẩm -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-box-open text-primary me-2"></i>Sản phẩm trong đơn</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $items = is_array($order->items) ? $order->items : (json_decode($order->items, true) ?? []);
                                @endphp
                                @forelse($items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                                <span class="fw-bold">{{ $item['name'] ?? 'Sản phẩm' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">x{{ $item['qty'] ?? $item['quantity'] ?? 1 }}</td>
                                        <td class="text-end">{{ number_format($item['price'] ?? 0, 0, ',', '.') }} ₫</td>
                                        <td class="text-end pe-4 fw-bold text-primary">{{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? $item['quantity'] ?? 1), 0, ',', '.') }} ₫</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Không có dữ liệu sản phẩm</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột phải: Trạng thái & Thao tác -->
        <div class="col-lg-4">
            <!-- Card: Trạng thái hiện tại -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-2">Trạng thái hiện tại</p>
                    @php
                        $statusLabels = [
                            'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-warning text-dark'],
                            'processing' => ['label' => 'Đang xử lý', 'class' => 'bg-info text-white'],
                            'shipped' => ['label' => 'Đã gửi', 'class' => 'bg-primary text-white'],
                            'completed' => ['label' => 'Hoàn thành', 'class' => 'bg-success text-white'],
                            'cancelled' => ['label' => 'Hủy đơn', 'class' => 'bg-danger text-white'],
                        ];
                        $curr = $statusLabels[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary text-white'];
                    @endphp
                    <span class="badge rounded-pill {{ $curr['class'] }} px-3 py-2 fs-6">
                        {{ $curr['label'] }}
                    </span>
                </div>
            </div>

            <!-- Card: Cập nhật -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 text-center">
                    <h5 class="mb-0 fw-bold">Xử lý đơn hàng</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Thay đổi trạng thái</label>
                            <select name="status" class="form-select border-0 bg-light shadow-none" required>
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Đã gửi hàng</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Hủy đơn hàng</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Ghi chú nội bộ</label>
                            <textarea name="note" class="form-control border-0 bg-light shadow-none" rows="3" placeholder="Ghi chú về việc giao hàng hoặc khách hàng...">{{ $order->note }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> Lưu cập nhật
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-white border-top-0 pb-4">
                    <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link text-danger w-100 btn-sm text-decoration-none" onclick="return confirm('Hành động này không thể hoàn tác. Bạn chắc chắn muốn xóa?')">
                            <i class="fas fa-trash-alt me-1"></i> Xóa vĩnh viễn đơn hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS bổ sung để giao diện mượt hơn */
    .card { border-radius: 12px; transition: 0.3s; }
    .form-select, .form-control { border-radius: 8px; padding: 10px 15px; }
    .btn-primary { background-color: #4e73df; border: none; }
    .btn-primary:hover { background-color: #2e59d9; }
    .table thead th { font-size: 0.85rem; text-uppercase; letter-spacing: 0.5px; }
    .badge { font-weight: 500; }
</style>
@endsection