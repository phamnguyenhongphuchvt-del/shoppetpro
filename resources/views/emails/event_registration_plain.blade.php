<div style="font-family: sans-serif; line-height:1.5; color:#222">
    <h3>Đăng ký tham gia sự kiện</h3>
    <p><strong>Sự kiện:</strong> {{ $event->title }}</p>
    <p><strong>Thời gian:</strong>
        {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') : '' }}
        -
        {{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('d/m/Y H:i') : '' }}
    </p>

    <h4>Thông tin người đăng ký</h4>
    <p><strong>Họ & tên:</strong> {{ $data['name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone:</strong> {{ $data['phone'] ?? '-' }}</p>
    <p><strong>Ghi chú:</strong> {{ $data['note'] ?? '-' }}</p>

    <p style="margin-top:20px">--<br>Shop Pet</p>
</div>