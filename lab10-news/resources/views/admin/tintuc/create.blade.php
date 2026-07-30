@extends('layout')

@section('title', 'Thêm bài viết mới - Admin')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Thêm bài viết mới</h1>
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
                <form action="{{ route('admin.tin.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="tieude" class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tieude" name="tieude" value="{{ old('tieude') }}" required placeholder="Nhập tiêu đề bài viết...">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-bold">Danh mục</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->ten }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="hinhanh" class="form-label fw-bold">Tên tệp hình ảnh</label>
                            <input type="text" class="form-control" id="hinhanh" name="hinhanh" value="{{ old('hinhanh') }}" placeholder="Ví dụ: 1.jpg">
                            <div class="form-text">Tệp ảnh nằm trong thư mục <code>public/images/news/</code></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tomtat" class="form-label fw-bold">Tóm tắt ngắn</label>
                        <textarea class="form-control" id="tomtat" name="tomtat" rows="2" placeholder="Nhập tóm tắt bài viết...">{{ old('tomtat') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="noidung" class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="noidung" name="noidung" rows="6" required placeholder="Nhập nội dung bài viết...">{{ old('noidung') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tin.index') }}" class="btn btn-light border">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4">Lưu bài viết</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
