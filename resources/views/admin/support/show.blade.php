@extends('admin.layout')

@section('title', 'Chi tiết hỗ trợ')
@section('header-title', 'Yêu cầu hỗ trợ #' . $conversation->id)

@section('content')
<div class="container-fluid support-container">
    <div class="row">
        <!-- CỘT TRÁI: KHUNG CHAT CHÍNH (Chiếm 8 phần) -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 chat-wrapper">
                <!-- Header của khung chat -->
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center rounded-top-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar-chat me-3 bg-soft-primary rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fas fa-comments text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-dark">Lịch sử trò chuyện</h5>
                            <small class="text-muted">Mã phiên: #{{ $conversation->id }}</small>
                        </div>
                    </div>
                    <!-- Nút quay lại nhanh -->
                    <a href="{{ route('admin.support.list') }}" class="btn btn-sm btn-light border">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>

                <!-- Vùng chứa tin nhắn (Có thanh cuộn) -->
                <div class="card-body chat-body" id="chatWindow">
                    <div class="d-flex flex-column gap-3">
                        @foreach($conversation->messages as $message)
                            @if($message->sender === 'admin')
                                <!-- TIN NHẮN CỦA ADMIN (Nằm bên phải, màu xanh) -->
                                <div class="chat-message-item admin-msg ms-auto">
                                    <div class="message-meta text-end mb-1">
                                        <span class="fw-bold text-primary small">Bạn (Admin)</span>
                                        <span class="text-muted ms-2 style-time">{{ $message->created_at->format('H:i • d/m/Y') }}</span>
                                    </div>
                                    <div class="message-bubble bg-primary text-white p-3 rounded-4 shadow-sm">
                                        {{ $message->message }}
                                    </div>
                                </div>
                            @else
                                <!-- TIN NHẮN CỦA KHÁCH (Nằm bên trái, màu xám trắng) -->
                                <div class="chat-message-item user-msg me-auto">
                                    <div class="message-meta mb-1">
                                        <span class="fw-bold text-dark small">{{ $conversation->user?->name ?? 'Khách vãng lai' }}</span>
                                        <span class="text-muted ms-2 style-time">{{ $message->created_at->format('H:i • d/m/Y') }}</span>
                                    </div>
                                    <div class="message-bubble bg-light text-dark p-3 rounded-4 shadow-sm border">
                                        {{ $message->message }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Khung nhập câu trả lời -->
                <div class="card-footer bg-white border-top p-3 rounded-bottom-4">
                    <form action="{{ route('admin.support.reply', $conversation->id) }}" method="POST">
                        @csrf
                        @if($conversation->status === 'closed')
                            <div class="alert alert-warning py-2 mb-3 small mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Phiên đã đóng. Bạn vẫn có thể gửi phản hồi mới để mở lại phiên.
                            </div>
                        @endif
                        <div class="mb-3">
                            <textarea name="message" class="form-control border-0 bg-light p-3" rows="3" placeholder="Nhập nội dung phản hồi khách hàng tại đây..." style="resize: none; border-radius: 12px;" required>{{ old('message') }}</textarea>
                            @error('message') <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small"><i class="far fa-keyboard"></i> Nhấn nút Gửi để phản hồi ngay</span>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i> {{ $conversation->status === 'closed' ? 'Gửi và mở lại phiên' : 'Gửi câu trả lời' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: THÔNG TIN KHÁCH HÀNG & TRẠNG THÁI (Chiếm 4 phần) -->
        <div class="col-lg-4">
            <!-- Thẻ thông tin khách hàng -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">
                    <div class="avatar-lg bg-soft-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-user-tie text-secondary fa-2x"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $conversation->user?->name ?? 'Khách vãng lai' }}</h5>
                    <p class="text-muted small mb-3">{{ $conversation->user?->email ?? 'Không có email kết nối' }}</p>
                    
                    <hr class="my-3 opacity-50">

                    <!-- Trạng thái -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Trạng thái phiên:</span>
                        @if($conversation->status === 'open')
                            <span class="badge rounded-pill bg-soft-success text-success px-3 py-2">
                                ● Đang mở
                            </span>
                        @else
                            <span class="badge rounded-pill bg-soft-secondary text-secondary px-3 py-2">
                                ● Đã đóng
                            </span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Cập nhật cuối:</span>
                        <span class="small fw-semibold text-dark">{{ $conversation->updated_at->format('H:i - d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Thẻ hành động nhanh -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3">Thao tác nhanh</h6>
                    @if($conversation->status === 'open')
                        <form action="{{ route('admin.support.reply', $conversation->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="close" value="1">
                            <button type="submit" class="btn btn-outline-danger w-100 py-2 rounded-3 text-start d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle me-2"></i> Đóng / Đánh dấu xử lý</span>
                                <i class="fas fa-chevron-right small opacity-50"></i>
                            </button>
                        </form>
                    @else
                        <button class="btn btn-light w-100 py-2 rounded-3 text-start text-muted" disabled>
                            <i class="fas fa-lock me-2"></i> Phiên này đã đóng
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Độc quyền cho Live-chat -->
<style>
    .support-container {
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    /* Khung chat */
    .chat-wrapper {
        display: flex;
        flex-direction: column;
        height: 650px; /* Cố định chiều cao cho chuẩn app chat */
    }
    .chat-body {
        flex: 1;
        overflow-y: auto; /* Cuộn tin nhắn khi quá dài */
        background-color: #fcfcfd;
        padding: 1.5rem;
    }
    /* Bóng bong bóng chat */
    .chat-message-item {
        max-width: 75%;
    }
    .message-bubble {
        line-height: 1.5;
        font-size: 0.95rem;
        word-break: break-word;
    }
    /* Bo góc kiểu Messenger */
    .admin-msg .message-bubble {
        border-bottom-right-radius: 4px !important;
    }
    .user-msg .message-bubble {
        border-bottom-left-radius: 4px !important;
    }
    /* Avatar và Badge nhạt */
    .bg-soft-primary {
        background-color: #e7f1ff;
        width: 45px; height: 45px;
    }
    .bg-soft-secondary {
        background-color: #f0f2f5;
        width: 65px; height: 65px;
    }
    .bg-soft-success { background-color: #d1e7dd; }
    .badge { font-weight: 600; }
    .style-time { font-size: 0.75rem; }
    
    /* Tùy chỉnh thanh cuộn đẹp hơn */
    .chat-body::-webkit-scrollbar {
        width: 6px;
    }
    .chat-body::-webkit-scrollbar-thumb {
        background-color: #e2e8f0;
        border-radius: 10px;
    }
</style>

<!-- Tự động cuộn xuống tin nhắn cuối cùng khi load trang -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var chatWindow = document.getElementById("chatWindow");
        if(chatWindow) {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }
    });
</script>
@endsection