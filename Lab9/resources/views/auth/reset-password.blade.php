<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
</head>
<body>
    @include('partials.nav')

    <h2>Đặt lại mật khẩu mới</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div style="margin-bottom: 10px;">
            <label>Mật khẩu mới:</label><br>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Cập nhật mật khẩu</button>
    </form>
</body>
</html>
