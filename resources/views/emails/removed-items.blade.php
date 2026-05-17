<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; }
        .header { background: linear-gradient(135deg, #ff85a2 0%, #48cae4 100%); color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .alert { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-title { font-weight: bold; color: #856404; margin-bottom: 10px; }
        .items-list { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        .item { background: white; padding: 10px; margin-bottom: 8px; border-left: 4px solid #ff85a2; }
        .item-name { font-weight: bold; color: #1e293b; }
        .item-reason { font-size: 0.9em; color: #64748b; margin-top: 5px; }
        .footer { background: #f8fafc; padding: 15px; text-align: center; font-size: 0.85em; color: #64748b; border-top: 1px solid #e2e8f0; }
        .btn { background: #ff85a2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>⚠️ Thông báo quan trọng</h2>
        </div>
        
        <div class="content">
            <p>Xin chào {{ $userName }},</p>
            
            <div class="alert">
                <div class="alert-title">Sản phẩm trong giỏ hàng của bạn không còn khả dụng</div>
                <p>
                    Chúng tôi rất tiếc thông báo rằng một số sản phẩm mà bạn đã chọn trong giỏ hàng đã bị loại bỏ khỏi cửa hàng. 
                    Các sản phẩm này đã được tự động xóa khỏi giỏ hàng của bạn.
                </p>
            </div>

            <h3 style="color: #1e293b; margin-top: 20px;">Sản phẩm bị loại bỏ:</h3>
            <div class="items-list">
                @forelse($removedItems as $item)
                    <div class="item">
                        <div class="item-name">{{ $item['name'] ?? 'Sản phẩm không rõ' }}</div>
                        <div class="item-reason">
                            @if($item['reason'] == 'deleted')
                                Sản phẩm đã bị xóa khỏi cửa hàng
                            @elseif($item['reason'] == 'unavailable')
                                Sản phẩm hiện không khả dụng
                            @elseif($item['reason'] == 'sold')
                                Sản phẩm đã hết hàng
                            @else
                                {{ $item['reason'] ?? 'Lý do không rõ' }}
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="color: #64748b;">Không có sản phẩm nào.</p>
                @endforelse
            </div>

            <p style="margin-top: 20px; color: #64748b;">
                Vui lòng <strong>cập nhật giỏ hàng của bạn</strong> với những sản phẩm khác hoặc liên hệ với chúng tôi nếu bạn có bất kỳ câu hỏi nào.
            </p>

            <a href="{{ url('/cart') }}" class="btn">Xem giỏ hàng của bạn</a>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} PetShop Pro. Tất cả các quyền được bảo lưu.</p>
        </div>
    </div>
</body>
</html>
