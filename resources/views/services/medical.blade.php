@extends('layouts.app')

@section('content')
<style>
    :root {
        --medical-blue: #0ea5e9;
        --soft-blue: #f0f9ff;
    }
    .medical-header {
        background: linear-gradient(rgba(14, 165, 233, 0.9), rgba(14, 165, 233, 0.9)), 
                    url('https://img.freepik.com/free-vector/abstract-medical-wallpaper-template-design_53876-61802.jpg');
        background-size: cover;
        background-position: center;
        border-radius: 24px;
    }
    .service-pill {
        background: var(--soft-blue);
        border: 1px solid #bae6fd;
        border-radius: 50px;
        color: #0369a1;
        font-weight: 500;
        transition: all 0.2s;
    }
    .service-pill:hover {
        background: var(--medical-blue);
        color: white;
    }
    .health-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }
    .health-card .card-header-icon {
        font-size: 2rem;
        color: var(--medical-blue);
    }
</style>

<div class="container py-5">
    <div class="medical-header p-5 text-white shadow-lg mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-light text-primary mb-2 px-3 py-2 rounded-pill">Chăm sóc chuẩn Y Khoa</span>
                <h2 class="display-5 fw-bold mb-3">Y Tế Cho Thú Cưng</h2>
                <p class="lead mb-0 opacity-90">
                    Bảo vệ sức khỏe bền vững cho "boss" với quy trình khám chuyên sâu, tiêm chủng định kỳ và tư vấn từ bác sĩ chuyên khoa.
                </p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fas fa-heartbeat fa-5x opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="health-card p-4 bg-white shadow-sm h-100">
                <div class="card-header-icon mb-3">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h4 class="fw-bold h5">Kiểm tra định kỳ</h4>
                <p class="text-muted">Tầm soát tổng quát, xét nghiệm máu và siêu âm để phát hiện sớm các nguy cơ tiềm ẩn.</p>
                <hr>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Khám tổng quát</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Tư vấn cân nặng</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="health-card p-4 bg-white shadow-sm h-100">
                <div class="card-header-icon mb-3">
                    <i class="fas fa-syringe"></i>
                </div>
                <h4 class="fw-bold h5">Tiêm phòng & Tẩy giun</h4>
                <p class="text-muted">Lịch tiêm chủng chuẩn quốc tế giúp thú cưng phòng ngừa các bệnh truyền nhiễm nguy hiểm.</p>
                <hr>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Vaccine 5 bệnh/7 bệnh</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Ngừa dại & Ký sinh trùng</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="health-card p-4 bg-white shadow-sm h-100">
                <div class="card-header-icon mb-3">
                    <i class="fas fa-band-aid"></i>
                </div>
                <h4 class="fw-bold h5">Điều trị & Hồi phục</h4>
                <p class="text-muted">Xử lý vết thương chuyên nghiệp và chăm sóc hậu phẫu tận tâm cho thú cưng.</p>
                <hr>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Sơ cứu khẩn cấp</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Chăm sóc vết thương</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center">
        <h5 class="mb-4 fw-bold text-secondary">Từ khóa dịch vụ</h5>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <span class="service-pill px-4 py-2 shadow-sm">#KhamSucKhoe</span>
            <span class="service-pill px-4 py-2 shadow-sm">#TiemPhongBoss</span>
            <span class="service-pill px-4 py-2 shadow-sm">#DinhDuongThuCung</span>
            <span class="service-pill px-4 py-2 shadow-sm">#BacSiThuY</span>
        </div>
    </div>
</div>
@endsection