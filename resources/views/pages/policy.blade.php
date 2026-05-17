@extends('layouts.app')

@section('content')
<style>
    /* Hiệu ứng tiêu đề */
    .policy-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 40px;
        border-left: 5px solid #0d6efd;
    }

    /* Card chính sách */
    .policy-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        height: 100%;
        background: #ffffff;
    }

    .policy-card:hover {
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }

    /* Icon trang trí */
    .icon-shape {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .text-justify {
        text-align: justify;
    }

    /* Mục lục nhanh */
    .policy-nav .nav-link {
        color: #495057;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 5px;
        transition: 0.2s;
    }

    .policy-nav .nav-link:hover, .policy-nav .nav-link.active {
        background: #0d6efd;
        color: white;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 d-none d-lg-block">
            <div class="sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-3">Mục lục</h5>
                <nav class="nav flex-column policy-nav">
                    <a class="nav-link active" href="#shipping">Chính sách vận chuyển</a>
                    <a class="nav-link" href="#return">Chính sách đổi trả</a>
                    <a class="nav-link" href="#privacy">Bảo mật thông tin</a>
                    <a class="nav-link" href="#payment">Thanh toán</a>
                </nav>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="policy-header">
                <h1 class="fw-bold">Chính sách & Quy định</h1>
                <p class="text-muted mb-0">Cập nhật lần cuối: Ngày 22 tháng 04 năm 2026</p>
            </div>

            <section id="shipping" class="mb-5">
                <div class="card policy-card shadow-sm p-4">
                    <div class="icon-shape bg-primary text-white">
                        <i class="bi bi-truck fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-3">1. Chính sách vận chuyển</h3>
                    <div class="text-muted text-justify">
                        <p>Chúng tôi cam kết giao hàng nhanh chóng và an toàn đến tận tay khách hàng:</p>
                        <ul>
                            <li><strong>Nội thành:</strong> Giao nhanh trong vòng 2h - 4h đối với đơn hàng hỏa tốc.</li>
                            <li><strong>Toàn quốc:</strong> Thời gian từ 2-4 ngày làm việc tùy khu vực.</li>
                            <li><strong>Miễn phí vận chuyển:</strong> Áp dụng cho đơn hàng từ 500.000đ trở lên.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="return" class="mb-5">
                <div class="card policy-card shadow-sm p-4">
                    <div class="icon-shape bg-success text-white">
                        <i class="bi bi-arrow-left-right fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-3">2. Chính sách đổi trả</h3>
                    <div class="text-muted text-justify">
                        <p>Nhằm đảm bảo quyền lợi khách hàng, chúng tôi áp dụng chính sách đổi trả linh hoạt:</p>
                        <ul>
                            <li>Đổi trả trong vòng <strong>7 ngày</strong> kể từ khi nhận hàng.</li>
                            <li>Sản phẩm còn nguyên tem mác, chưa qua sử dụng.</li>
                            <li>Lỗi do nhà sản xuất hoặc hư hỏng trong quá trình vận chuyển sẽ được đổi mới miễn phí.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="privacy" class="mb-5">
                <div class="card policy-card shadow-sm p-4">
                    <div class="icon-shape bg-warning text-white">
                        <i class="bi bi-shield-lock fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-3">3. Bảo mật thông tin</h3>
                    <p class="text-muted text-justify">
                        Chúng tôi tôn trọng quyền riêng tư của bạn. Mọi thông tin cá nhân như số điện thoại, địa chỉ, email chỉ được sử dụng cho mục đích xác nhận đơn hàng và nâng cao trải nghiệm dịch vụ. Chúng tôi cam kết không chia sẻ thông tin cho bên thứ ba khi chưa có sự đồng ý của bạn.
                    </p>
                </div>
            </section>

            <div class="alert alert-primary rounded-4 border-0 p-4 d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-2 me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Bạn cần hỗ trợ thêm?</h5>
                    <p class="mb-0 small">Nếu có bất kỳ thắc mắc nào về chính sách, vui lòng liên hệ hotline: <strong>0377.715.334</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection