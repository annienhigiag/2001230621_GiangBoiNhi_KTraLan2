<form action="{{ route('articles.update', $article) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Tiêu đề</label>
    <input type="text" name="title" value="{{ old('title', $article->title) }}">
    @error('title') <div style="color:#b91c1c">{{ $message }}</div> @enderror

    <label>Nội dung</label>
    <textarea name="body" rows="6">{{ old('body', $article->body) }}</textarea>
    @error('body') <div style="color:#b91c1c">{{ $message }}</div> @enderror

    @if($article->image_path)
        <div>
            <label>Ảnh hiện tại:</label><br>
            <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh hiện tại" style="max-width:200px;">
        </div>
    @endif

    <label>Ảnh minh hoạ (thay đổi nếu muốn)</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png">
    @error('image') <div style="color:#b91c1c">{{ $message }}</div> @enderror

    <button type="submit">Cập nhật</button>
</form>
