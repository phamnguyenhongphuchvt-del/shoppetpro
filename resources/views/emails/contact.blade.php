<div>
    <h3>Liên hệ từ {{ $data['name'] ?? 'Không rõ' }}</h3>
    <p><strong>Email:</strong> {{ $data['email'] ?? 'Không có' }}</p>
    <p><strong>Nội dung:</strong></p>
    <div>{{ $data['message'] ?? '' }}</div>
</div>