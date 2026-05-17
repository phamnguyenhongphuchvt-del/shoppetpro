<div style="font-family: sans-serif; line-height:1.5; color:#222">
    <h3>Cảm ơn bạn đã đăng ký</h3>
    <p>Xin chào <strong>{{ $data['name'] }}</strong>,</p>
    <p>Chúng tôi đã nhận được thông tin đăng ký tham gia sự kiện <strong>{{ $event->title }}</strong>.</p>

    <p><strong>Chi tiết sự kiện:</strong></p>
    <ul>
        <li>Thời gian: {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') : '' }} - {{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('d/m/Y H:i') : '' }}</li>
        @if(isset($event->location))<li>Địa điểm: {{ $event->location }}</li>@endif
    </ul>

    <p><strong>Thông tin đăng ký của bạn:</strong></p>
    <p>Họ & tên: {{ $data['name'] }}<br>
    Email: {{ $data['email'] }}<br>
    Phone: {{ $data['phone'] ?? '-' }}<br>
    Ghi chú: {{ $data['note'] ?? '-' }}</p>

    <p>Chúng tôi sẽ liên hệ lại nếu cần thêm thông tin. Nếu bạn có câu hỏi, reply email này hoặc liên hệ với chúng tôi qua trang <a href="{{ url('/contact') }}">Liên hệ</a>.</p>

    <p style="margin-top:20px">Trân trọng,<br>{{ config('app.name') }}</p>
</div>