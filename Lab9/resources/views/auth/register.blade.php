<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; max-width: 300px; padding: 8px; }
        button { padding: 8px 16px; cursor: pointer; }
        .error { color: #b91c1c; margin-top: 5px; font-weight: bold; }
    </style>
</head>
<body>
    @include('partials.nav')

    <h2>Đăng ký tài khoản mới</h2>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="form-group">
            <label>Họ tên</label>
            <input type="text" name="name" value="{{ old('name') }}" autofocus>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">Đăng ký</button>
    </form>
</body>
</html>
