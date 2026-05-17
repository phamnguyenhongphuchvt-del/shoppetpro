@extends('layouts.app')

@section('content')
<style>
    /* Header bảo mật */
    .security-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        border-radius: 24px;
        padding: 60px 40px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .security-hero::after {
        content: "\F52E"; /* Bootstrap icon shield-check */
        font-family: "bootstrap-icons";
        position: absolute;
        right: -20px;
        bottom: -30px;
        font-size: 200px;
        color: rgba(255, 255, 255, 0.05);
    }

    /* Các khối nội dung */
    .privacy-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .privacy-section:hover {
        border-color: #3b82f6;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    /* Icon trang trí */
    .icon-box-circle {
        width: 60px;
        height: 60px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .list-security li {
        margin-bottom: 12px;
        padding-left: 5px;
    }

    .list-security li::marker {
        color: #2563eb;
    }
</style>

<div class="container py-5">
    <div class="security-hero text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill">An toàn & Tin cậy</span>
                <h1 class="display-4 fw-bold">Quyền riêng tư của bạn là ưu tiên hàng đầu</h1>
                <p class="lead text-white-50">Chúng tôi cam kết bảo vệ dữ liệu cá nhân của bạn bằng những tiêu chuẩn an ninh cao nhất.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="privacy-section h-100 shadow-sm">
                <div class="icon-box-circle">
                    <i class="bi bi-person-check fs-3"></i>
                </div>
                <h4 class="fw-bold">1. Thông tin chúng tôi thu thập</h4>
                <p class="text-muted text-justify">Để cung cấp dịch vụ tốt nhất, chúng tôi chỉ thu thập các thông tin cần thiết khi bạn đặt phòng khách sạn hoặc mua sắm:</p>
                <ul class="list-security text-muted">
                    <li>Họ tên, số điện thoại và địa chỉ giao hàng.</li>
                    <li>Thông tin về thú cưng của bạn (tên, giống, tình trạng sức khỏe).</li>
                    <li>Lịch sử đơn hàng và các phản hồi dịch vụ.</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="privacy-section h-100 shadow-sm">
                <div class="icon-box-circle">
                    <i class="bi bi-shield-lock fs-3"></i>
                </div>
                <h4 class="fw-bold">2. Cách chúng tôi bảo vệ bạn</h4>
                <p class="text-muted text-justify">Dữ liệu của bạn được mã hóa và lưu trữ trên hệ thống máy chủ an toàn với các biện pháp bảo mật đa tầng:</p>
                <ul class="list-security text-muted">
                    <li>Công nghệ mã hóa SSL/TLS cho mọi giao dịch trực tuyến.</li>
                    <li>Không bao giờ chia sẻ thông tin cho bên thứ ba vì mục đích quảng cáo.</li>
                    <li>Chỉ nhân viên có thẩm quyền mới được truy cập dữ liệu để hỗ trợ bạn.</li>
                </ul>
            </div>
        </div>

        <div class="col-12">
            <div class="privacy-section shadow-sm border-start border-primary border-4">
                <div class="row align-items-center">
                    <div class="col-md-1">
                        <i class="bi bi-fingerprint text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <div class="col-md-11 ps-md-4">
                        <h4 class="fw-bold">3. Quyền của người dùng</h4>
                        <p class="text-muted mb-0">Bạn có quyền yêu cầu truy cập, chỉnh sửa hoặc xóa vĩnh viễn thông tin cá nhân của mình khỏi hệ thống bất cứ lúc nào. Mọi yêu cầu hỗ trợ về bảo mật vui lòng gửi về email: <strong>phucw2@gmail.com</strong> hoặc liên hệ trực tiếp hotline.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ url('/') }}" class="btn btn-outline-dark px-5 py-2 rounded-pill">
            <i class="bi bi-house me-2"></i> Quay lại Trang chủ
        </a>
    </div>
</div>
@endsection