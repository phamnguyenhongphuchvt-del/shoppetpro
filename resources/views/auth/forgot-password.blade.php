<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quên mật khẩu | ShopPetPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.2), transparent 25%),
                        radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.18), transparent 20%),
                        linear-gradient(180deg, #eff8ff 0%, #f8fafc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .auth-shell {
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 28px;
            box-shadow: 0 40px 120px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.05);
        }

        .auth-header {
            background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%);
            padding: 42px 32px;
            color: #ffffff;
            text-align: center;
        }

        .auth-header h1 {
            margin: 0 0 12px;
            font-size: 2rem;
            letter-spacing: -0.04em;
            line-height: 1.1;
        }

        .auth-header p {
            margin: 0;
            opacity: 0.92;
            font-size: 0.95rem;
        }

        .auth-body {
            padding: 34px 32px 32px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 26px;
        }

        .step-indicator .step {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
            transition: all 0.25s ease;
        }

        .step-indicator .step.active {
            background: #0ea5e9;
            color: white;
            box-shadow: 0 12px 32px rgba(14, 165, 233, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #0f172a;
        }

        .form-control {
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.05);
            padding: 14px 16px;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .form-control:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.12);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-right: none;
            color: #64748b;
            border-radius: 14px 0 0 14px;
        }

        .input-group .form-control {
            border-left: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #06b6d4 0%, #0ea5e9 100%);
            border: none;
            border-radius: 14px;
            padding: 14px 18px;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: white;
            width: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(14, 165, 233, 0.2);
            opacity: 0.98;
        }

        .card-note {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 6px;
            color: #475569;
            font-size: 0.92rem;
        }

        .card-note strong {
            color: #0f172a;
        }

        .alert {
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 22px;
        }

        .auth-footer {
            text-align: center;
            margin-top: 18px;
            color: #64748b;
            font-size: 0.92rem;
        }

        .auth-footer a,
        .auth-footer button {
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 600;
            border: none;
            background: transparent;
            padding: 0;
        }

        .auth-footer button:hover,
        .auth-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .auth-shell {
                border-radius: 22px;
            }
            .auth-header {
                padding: 28px 24px;
            }
            .auth-body {
                padding: 28px 24px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="auth-header">
            <h1>Quên mật khẩu</h1>
            <p>Nhập email để nhận mã xác thực, sau đó đặt lại mật khẩu mới nhanh chóng.</p>
        </div>

        <div class="auth-body">
            <div class="step-indicator">
                <div class="step {{ session('code_sent') ? '' : 'active' }}">1</div>
                <div class="step {{ session('code_sent') ? 'active' : '' }}">2</div>
            </div>

            @if (session('status'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <div id="step1" style="display: {{ session('code_sent') ? 'none' : 'block' }};">
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email', session('email', '')) }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-paper-plane me-2"></i>Gửi mã xác thực
                    </button>
                </form>
            </div>

            <div id="step2" style="display: {{ session('code_sent') ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('password.verify') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', session('email', '')) }}">

                    <div class="mb-4">
                        <label class="form-label">Mã xác thực</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                            <input type="text" name="code" class="form-control" placeholder="000000" maxlength="6" inputmode="numeric" value="{{ old('code') }}" required>
                        </div>
                        <div class="card-note">Mã sẽ hết hạn sau 5 phút. Nhập chính xác 6 chữ số.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Mật khẩu mới</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Xác nhận mật khẩu</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-check-circle me-2"></i>Đặt lại mật khẩu
                    </button>
                </form>

                <div class="auth-footer mt-3">
                    <button type="button" onclick="showStep1()">
                        <i class="fa-solid fa-arrow-left me-1"></i>Quay lại nhập email
                    </button>
                </div>
            </div>

            <div class="auth-footer mt-4">
                <span>Đã nhớ mật khẩu?</span>
                <a href="{{ route('login') }}">Đăng nhập ngay</a>
            </div>
        </div>
    </div>

    <script>
        function showStep1() {
            document.getElementById('step1').style.display = 'block';
            document.getElementById('step2').style.display = 'none';
        }
        const codeInput = document.querySelector('input[name="code"]');
        if (codeInput) {
            codeInput.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 6);
            });
        }
    </script>
</body>
</html>
