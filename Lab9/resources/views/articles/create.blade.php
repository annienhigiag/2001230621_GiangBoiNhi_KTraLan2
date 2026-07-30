<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo bài viết mới</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 0; background-color: #f3f4f6; color: #1f2937; }
        .container { max-width: 700px; margin: 30px auto; padding: 0 15px; }
        .card { background: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        h2 { margin-top: 0; color: #111827; font-size: 24px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        input[type="text"]:focus, textarea:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; font-weight: bold; }
        .btn-submit { background-color: #2563eb; color: #ffffff; border: none; padding: 10px 20px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background-color: #1d4ed8; }
        .btn-cancel { background-color: #9ca3af; color: #ffffff; text-decoration: none; padding: 10px 15px; font-size: 14px; border-radius: 6px; margin-left: 10px; display: inline-block; }
    </style>
</head>
<body>
    @include('partials.nav')

    <div class="container">
        <div class="card">
            <h2>Tạo bài viết mới</h2>

            <form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="form-group">
                    <label for="title">Tiêu đề bài viết</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Nhập tiêu đề...">
                    @error('title') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="body">Nội dung bài viết</label>
                    <textarea id="body" name="body" rows="6" placeholder="Nhập nội dung tối thiểu 10 ký tự...">{{ old('body') }}</textarea>
                    @error('body') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="image">Ảnh minh hoạ (tuỳ chọn)</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png">
                    @error('image') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div>
                    <button type="submit" class="btn-submit">Lưu bài viết</button>
                    <a href="{{ route('articles.index') }}" class="btn-cancel">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>