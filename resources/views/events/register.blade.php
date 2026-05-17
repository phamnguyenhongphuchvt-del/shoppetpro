<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký sự kiện - {{ $event->title }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #4cc9f0;
            --bg-gradient: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            color: #2b2d42;
        }

        /* Navbar nâng cấp */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1rem 0;
        }

        /* Card Vipro */
        .card-registration {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #ffffff;
            transition: transform 0.3s ease;
        }

        /* Header của Form */
        .form-header {
            background: var(--primary-color);
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            padding: 2.5rem;
            color: white;
            text-align: center;
        }

        .form-header h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .form-body {
            padding: 2.5rem;
        }

        /* Input nâng cấp */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }

        .form-control {
            padding: 0.75rem 1.2rem;
            border-radius: 10px;
            border: 2px solid #eee;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }

        /* Nút bấm */
        .btn-submit {
            background: var(--primary-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #3651d1;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-back {
            border-radius: 10px;
            font-weight: 500;
        }

        /* Hiệu ứng Alert */
        .alert {
            border-radius: 12px;
            border: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

@include('partials.navbar')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            
            <div class="card card-registration">
                <div class="form-header">
                    <h3>Đăng ký tham gia</h3>
                    <p class="mb-0 opacity-75">{{ $event->title }}</p>
                </div>

                <div class="form-body">
                    @if(session('message'))
                        <div class="alert alert-success d-flex align-items-center shadow-sm mb-4">
                            <span class="me-2">✓</span> {{ session('message') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('events.register.post', $event->id) }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label">Họ & tên</label>
                                <input type="text" name="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="Nguyễn Văn A"
                                       value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="example@gmail.com"
                                       value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       
                                       value="{{ old('phone') }}">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label">Ghi chú (tùy chọn)</label>
                                <textarea name="note" class="form-control" rows="3" 
                                          placeholder="Bạn có yêu cầu gì đặc biệt không?">{{ old('note') }}</textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-2">
                            <a href="/events" class="btn btn-light btn-back px-4 me-md-2">Hủy</a>
                            <button type="submit" class="btn btn-primary btn-submit px-5 text-white">
                                Gửi đăng ký ngay
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="text-center text-muted mt-4 small">
                © 2026 {{ config('app.name') }}. Bảo mật thông tin 100%.
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>