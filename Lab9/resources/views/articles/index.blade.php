<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách bài viết</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    @include('partials.nav')

    <h2>Danh sách bài viết</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Hình ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles ?? [] as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>
                        @if($article->image_path)
                            <img src="{{ asset('storage/' . $article->image_path) }}" alt="Hình ảnh" style="max-width: 100px;">
                        @else
                            <em>Không có ảnh</em>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('articles.show', $article) }}">Xem</a> |
                        <a href="{{ route('articles.edit', $article) }}">Sửa</a> |
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Xóa bài viết này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Chưa có bài viết nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
