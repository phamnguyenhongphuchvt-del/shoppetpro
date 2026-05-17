@extends('layouts.app')

@section('content')
<style>
    .bg-safety-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    .safety-card {
        border: none;
        border-radius: 15px;
        background: #ffffff;
        transition: all 0.3s ease;
        border-bottom: 4px solid #1e3c72;
    }
    .safety-card:hover {
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        transform: translateY(-5px);
    }
    .check-icon {
        color: #28a745;
        background: #e8f5e9;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
</style>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-7">
            <h6 class="text-primary fw-bold text-uppercase tracking-wider">Chăm sóc tận tâm</h6>
            <h2 class="display-5 fw-bold mb-3" style="color: #1e3c72;">An toàn là trên hết</h2>
            <p class="lead text-secondary">
                Chúng tôi cam kết an toàn tuyệt đối: quy trình vệ sinh nghiêm ngặt, nhân viên chuyên nghiệp và môi trường thoáng đãng cho thú cưng của bạn.
            </p>
        </div>
        <div class="col-md-5 text-center">
            <div class="p-4 bg-safety-blue rounded-circle d-inline-block shadow-lg">
                <i class="fas fa-shield-alt fa-5x text-white"></i>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="safety-card p-4 shadow-sm h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="check-icon"><i class="fas fa-pump-soap"></i></div>
                    <h4 class="h5 mb-0 fw-bold">Quy trình vệ sinh</h4>
                </div>
                <p class="text-muted">Khử khuẩn toàn bộ trang thiết bị sau mỗi ca chăm sóc. Sử dụng dung dịch vệ sinh chuyên dụng không gây kích ứng cho thú cưng.</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="safety-card p-4 shadow-sm h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="check-icon"><i class="fas fa-user-md"></i></div>
                    <h4 class="h5 mb-0 fw-bold">Nhân viên chuyên nghiệp</h4>
                </div>
                <p class="text-muted">Đội ngũ được đào tạo bài bản về tâm lý động vật, biết cách xử lý các tình huống thú cưng bị căng thẳng hoặc hoảng sợ.</p>
            </div>
        </div>

        <div class="col-md-12">
            <div class="safety-card p-4 shadow-sm" style="border-bottom-color: #00d2ff;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-3">
                            <div class="check-icon"><i class="fas fa-wind"></i></div>
                            <h4 class="h5 mb-0 fw-bold">Môi trường thoáng đãng</h4>
                        </div>
                        <p class="text-muted mb-0">Hệ thống lọc không khí và điều hòa trung tâm luôn duy trì nhiệt độ lý tưởng, ngăn ngừa lây nhiễm chéo các bệnh về đường hô hấp.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary p-2">Tiêu chuẩn quốc tế</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection