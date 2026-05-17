@extends('admin.layout')

@section('title', 'Báo cáo & Thống kê')
@section('header-title', 'Báo cáo & Thống kê')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">📊 Doanh thu theo tháng (năm {{ date('Y') }})</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tháng</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthly_revenue as $revenue)
                                <tr>
                                    <td><strong>Tháng {{ $revenue->month }}</strong></td>
                                    <td>{{ number_format($revenue->revenue, 0, ',', '.') }} ₫</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Không có dữ liệu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">🐾 Top 10 Thú cưng bán chạy</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Số lần bán</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top_pets as $pet)
                                <tr>
                                    <td><strong>{{ $pet->name }}</strong></td>
                                    <td>{{ $pet->orders_count ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Không có dữ liệu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">📦 Top 10 Phụ kiện bán chạy</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Số lần bán</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top_accessories as $acc)
                                <tr>
                                    <td><strong>{{ $acc->name }}</strong></td>
                                    <td>{{ $acc->orders_count ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Không có dữ liệu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">📈 Thống kê trạng thái đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Trạng thái</th>
                                <th>Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order_status_stats as $stat)
                                <tr>
                                    <td><strong>{{ ucfirst($stat->status) }}</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $stat->status === 'completed' ? 'success' : ($stat->status === 'pending' ? 'warning' : 'info') }}">
                                            {{ $stat->count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Không có dữ liệu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
