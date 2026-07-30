@extends('layout')

@section('title', 'Sửa bài viết - Admin')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Cập nhật bài viết #{{ $tin->id }}</h1>
            <a href="{{ route('admin.tin.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Quay lại danh sách Admin
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.tin.update', $tin->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="tieude" class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tieude" name="tieude" value="{{ old('tieude', $tin->tieude) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-bold">Danh mục</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $tin->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->ten }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="hinhanh" class="form-label fw-bold">Tên tệp hình ảnh</label>
                            <input type="text" class="form-control" id="hinhanh" name="hinhanh" value="{{ old('hinhanh', $tin->hinhanh) }}">
                            <div class="form-text">Tệp ảnh nằm trong thư mục <code>public/images/news/</code></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tomtat" class="form-label fw-bold">Tóm tắt ngắn</label>
                        <textarea class="form-control" id="tomtat" name="tomtat" rows="2">{{ old('tomtat', $tin->tomtat) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="noidung" class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="noidung" name="noidung" rows="6" required>{{ old('noidung', $tin->noidung) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tin.index') }}" class="btn btn-light border">Hủy bỏ</a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">Cập nhật thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
