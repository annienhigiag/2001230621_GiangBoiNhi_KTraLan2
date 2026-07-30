@extends('layout')

@section('title', 'Danh sách tin tức')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <h1 class="h3 mb-1">Danh sách tin tức</h1>
        <p class="text-muted small mb-0">Cập nhật những thông tin công nghệ & lập trình mới nhất</p>
    </div>
</div>

{{-- Bài tập 05: Danh mục tin tức (Filter Buttons) --}}
@if(isset($categories) && $categories->count() > 0)
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="fw-semibold text-secondary me-2">Danh mục:</span>
            <a href="{{ route('tin.index', array_merge(request()->except('category_id', 'page'))) }}" 
               class="btn btn-sm {{ !request()->filled('category_id') ? 'btn-dark' : 'btn-outline-secondary' }}">
                Tất cả
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('tin.index', array_merge(request()->except('page'), ['category_id' => $cat->id])) }}" 
                   class="btn btn-sm {{ request('category_id') == $cat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $cat->ten }}
                </a>
            @endforeach
        </div>
    </div>
@endif

{{-- Trạng thái tìm kiếm --}}
@if(request()->filled('search'))
    <div class="alert alert-info d-flex justify-content-between align-items-center mb-4 py-2">
        <span>🔍 Kết quả tìm kiếm cho từ khóa: <strong>"{{ request('search') }}"</strong></span>
        <a href="{{ route('tin.index', request()->except('search')) }}" class="btn btn-sm btn-outline-dark">Bỏ lọc tìm kiếm</a>
    </div>
@endif

@if($dsTin->isEmpty())
    <div class="alert alert-warning text-center py-4">
        Không tìm thấy bài viết nào phù hợp.
    </div>
@else
    <div class="row g-4">
        @foreach($dsTin as $tin)
            <div class="col-md-6 col-lg-4">
                <x-news.card :tin="$tin" />
            </div>
        @endforeach
    </div>

    {{-- Bài tập 04 & 07: Phân trang Bootstrap 5 --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $dsTin->links() }}
    </div>
@endif
@endsection
