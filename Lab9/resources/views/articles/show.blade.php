<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
</head>
<body>
    @include('partials.nav')

    <div style="padding: 20px; max-width: 800px; margin: auto;">
        <h3>{{ $article->title }}</h3>
        <div style="margin-bottom: 15px;">{{ $article->body }}</div>

        @if($article->image_path)
            <div style="margin-bottom: 15px;">
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh minh hoạ" style="max-width: 100%; height: auto; border-radius: 8px;">
            </div>
        @endif

        <div style="font-size: 14px; color: #666; margin-bottom: 15px;">
            Tác giả: {{ $article->user->name ?? 'Vô danh' }} | Ngày tạo: {{ $article->created_at ? $article->created_at->format('d/m/Y H:i') : '' }}
        </div>

        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}">Sửa</a>
        @endcan

        @can('delete', $article)
            <form action="{{ route('articles.destroy', $article) }}" method="post" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Xóa bài viết này?')">Xóa</button>
            </form>
        @endcan

        @cannot('update', $article)
            <div style="margin-top: 15px; padding: 10px; background-color: #dbeafe; border: 1px solid #93c5fd; color: #1e40af; border-radius: 5px;">
                <p style="margin: 0;">Bạn không phải tác giả.</p>
            </div>
        @endcannot
    </div>
</body>
</html>
