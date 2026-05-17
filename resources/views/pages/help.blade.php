@extends('layouts.app')

@section('content')
<div class="bg-primary py-5 mb-5 text-white shadow-sm">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="display-5 fw-bold mb-3">Chúng tôi có thể giúp gì cho bạn?</h1>
                <p class="lead mb-4 text-white-50">Tìm kiếm câu trả lời nhanh chóng về dịch vụ khách sạn và sản phẩm pet shop.</p>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-0" placeholder="Nhập câu hỏi của bạn tại đây...">
                    <button class="btn btn-warning px-4 fw-bold">Tìm kiếm</button>
                </div>
            </div>
            <div class="col-md-5 d-none d-md-block text-center">
                <i class="bi bi-patch-question-fill text-white-50" style="font-size: 150px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Chủ đề phổ biến</h2>
        <div class="mx-auto bg-primary" style="width: 50px; height: 3px;"></div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="rounded-circle bg-light-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-house-heart fs-1 text-primary"></i>
                </div>
                <h5 class="fw-bold">Khách sạn & Đặt phòng</h5>
                <p class="text-muted small">Quy trình nhận/trả boss, các yêu cầu về tiêm chủng và chế độ ăn.</p>
                <a href="#" class="text-decoration-none fw-bold">Xem thêm <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="rounded-circle bg-light-success mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-truck fs-1 text-success"></i>
                </div>
                <h5 class="fw-bold">Giao hàng & Thanh toán</h5>
                <p class="text-muted small">Thông tin về phí vận chuyển, thời gian giao hàng và các hình thức thanh toán.</p>
                <a href="#" class="text-decoration-none fw-bold text-success">Xem thêm <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                <div class="rounded-circle bg-light-info mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-person-gear fs-1 text-info"></i>
                </div>
                <h5 class="fw-bold">Tài khoản & Bảo mật</h5>
                <p class="text-muted small">Quản lý thông tin cá nhân, tích điểm thành viên và lấy lại mật khẩu.</p>
                <a href="#" class="text-decoration-none fw-bold text-info">Xem thêm <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4"><i class="bi bi-chat-left-dots-fill me-2 text-primary"></i>Câu hỏi thường gặp</h4>
            <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden" id="accordionFAQ">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Làm sao để đặt phòng VIP cho thú cưng?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            Bạn có thể truy cập vào mục "Khách sạn", chọn loại phòng VIP và điền thông tin thú cưng. Chúng tôi sẽ gọi lại xác nhận trong vòng 15 phút.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Thú cưng cần tiêm chủng những gì trước khi vào khách sạn?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            Để đảm bảo sức khỏe cộng đồng, các boss cần có sổ tiêm chủng ngừa dại và các bệnh phổ biến (5 bệnh cho chó, 4 bệnh cho mèo) còn thời hạn trên 6 tháng.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 p-5 bg-light rounded-4 text-center border">
        <h4 class="fw-bold">Vẫn không tìm thấy câu trả lời?</h4>
        <p class="text-muted">Đội ngũ hỗ trợ của chúng tôi luôn sẵn sàng giúp đỡ bạn 24/7.</p>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="https://zalo.me/0377715334" class="btn btn-primary px-4 py-2 rounded-pill shadow">
                <i class="bi bi-chat-text me-2"></i>Nhắn qua Zalo
            </a>
            <a href="tel:0377715334" class="btn btn-outline-dark px-4 py-2 rounded-pill">
                <i class="bi bi-telephone me-2"></i>Gọi 0377.715.334
            </a>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: #e7f1ff; }
    .bg-light-success { background-color: #eafaf1; }
    .bg-light-info { background-color: #e1f5fe; }
    
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: var(--bs-primary);
    }
</style>
@endsection