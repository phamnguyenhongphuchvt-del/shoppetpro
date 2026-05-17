@extends('layouts.app')

@section('content')
<style>
    .bg-ocean-gradient {
        background: linear-gradient(135deg, #0061ff 0%, #60efff 100%);
    }
    .service-card {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
        border-left: 6px solid #0061ff;
    }
    .service-card:hover {
        transform: translateY(-10px);
    }
    .icon-box {
        width: 60px;
        height: 60px;
        background: #e0f2fe;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0061ff;
        font-size: 1.5rem;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="p-5 mb-4 bg-ocean-gradient text-white rounded-5 shadow-lg position-relative overflow-hidden">
                <div style="position: relative; z-index: 2;">
                    <h2 class="display-4 fw-bold mb-3 text-uppercase">Nhanh chóng</h2>
                    <p class="lead opacity-90 mb-0">
                        Dịch vụ thần tốc, quy trình tinh gọn. Chúng tôi trân trọng từng giây phút của bạn và thú cưng.
                    </p>
                </div>
                <div class="position-absolute top-0 end-0 translate-middle opacity-25" style="width: 300px; height: 300px; background: white; border-radius: 50%;"></div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="service-card p-4 shadow-sm h-100">
                        <div class="icon-box mb-3 shadow-sm">🚀</div>
                        <h5 class="fw-bold text-primary">Đặt lịch 30s</h5>
                        <p class="text-muted small">Hệ thống tự động hóa giúp bạn xác nhận lịch hẹn ngay lập tức qua tin nhắn.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card p-4 shadow-sm h-100" style="border-left-color: #00d2ff;">
                        <div class="icon-box mb-3 shadow-sm" style="color: #00d2ff;">⏱️</div>
                        <h5 class="fw-bold text-primary">Thời gian rõ ràng</h5>
                        <p class="text-muted small">Cam kết hoàn thành đúng tiến độ. Bạn có thể theo dõi trạng thái Real-time.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card p-4 shadow-sm h-100" style="border-left-color: #00ff87;">
                        <div class="icon-box mb-3 shadow-sm" style="color: #28a745;">✅</div>
                        <h5 class="fw-bold text-primary">Chất lượng 5⭐</h5>
                        <p class="text-muted small">Nhanh nhưng không ẩu. Đội ngũ bác sĩ vẫn thực hiện đầy đủ quy trình kiểm tra.</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 p-4 border-start border-4 border-primary bg-light rounded shadow-sm">
                <p class="mb-0 italic text-secondary">
                    <strong>* Cam kết:</strong> Hoàn tiền 100% nếu thời gian chờ đợi vượt quá 20 phút so với lịch hẹn mà không có thông báo trước.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection