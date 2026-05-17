<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký | Tạo tài khoản mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            background: #ffffff;
        }
        .card-header-custom {
            padding: 30px 30px 0px;
            text-align: center;
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-right: none;
            color: #94a3b8;
            border-radius: 10px 0 0 10px;
        }
        .form-control {
            border-radius: 0 10px 10px 0;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        /* Fix bo góc cho input không có group text */
        .no-group { border-radius: 10px !important; }
        
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(66, 153, 225, 0.15);
            border-color: #4299e1;
            background-color: #fff;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            color: white;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.3);
            color: white;
        }
        .login-link {
            text-decoration: none;
            color: #764ba2;
            font-weight: 600;
            transition: 0.2s;
        }
        .login-link:hover {
            color: #667eea;
            text-decoration: underline;
        }
        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card register-card">
                <div class="card-header-custom">
                    <div class="mb-3">
                        <i class="fa-solid fa-user-plus fa-3x" style="color: #764ba2;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Tạo tài khoản</h3>
                    <p class="text-muted small">Khám phá những trải nghiệm tuyệt vời cùng chúng tôi</p>
                </div>
                
                <div class="card-body p-4 p-md-5 pt-md-4">
                    @if($errors->any())
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Họ tên</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Xác nhận mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-shield-check"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register w-100 shadow-sm">
                            Đăng ký ngay
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted small">Đã có tài khoản?</span> 
                        <a href="/login" class="login-link small ms-1">Đăng nhập tại đây</a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="/" class="text-muted text-decoration-none small">
                    <i class="fa-solid fa-house me-1"></i> Quay lại trang chủ
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
