<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh Email & Đặt lại Mật khẩu</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 0; background-color: #f3f4f6; color: #1f2937; }
        .container { max-width: 650px; margin: 30px auto; padding: 0 15px; }
        .card { background: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 20px; }
        .alert-success { background-color: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; border-left: 5px solid #22c55e; }
        .alert-info { background-color: #e0f2fe; border: 1px solid #7dd3fc; color: #075985; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        h2 { margin-top: 0; color: #111827; font-size: 22px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input[type="password"] { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        input[type="password"]:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; font-weight: bold; }
        .btn-submit { background-color: #0284c7; color: #ffffff; border: none; padding: 10px 20px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background-color: #0369a1; }
    </style>
</head>
<body>
    @include('partials.nav')

    <div class="container">
        <!-- Thông báo đã gửi email xác minh -->
        <div class="alert-success">
            ✉️ <strong>Đã gửi email xác minh tài khoản & link đặt lại mật khẩu!</strong><br>
            Hệ thống đã tự động gửi email tới địa chỉ <strong>{{ auth()->user()->email ?? 'tài khoản' }}</strong>. 
            <br><span style="font-size: 13px; opacity: 0.9;">(Xem chi tiết email trong file <code>storage/logs/laravel.log</code>).</span>
        </div>

        @if(session('success_password'))
            <div class="alert-success">
                {{ session('success_password') }}
            </div>
        @endif

        <!-- Form Đặt lại mật khẩu trực tiếp cho Bài 7 -->
        <div class="card">
            <h2>🔑 Đặt lại mật khẩu mới</h2>
            <form action="{{ url('/test-email/reset-password') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="password">Mật khẩu mới</label>
                    <input type="password" id="password" name="password" placeholder="Nhập mật khẩu mới tối thiểu 6 ký tự...">
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Xác nhận mật khẩu mới</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu mới...">
                </div>

                <button type="submit" class="btn-submit">🔒 Cập nhật mật khẩu ngay</button>
            </form>
        </div>
    </div>
</body>
</html>
