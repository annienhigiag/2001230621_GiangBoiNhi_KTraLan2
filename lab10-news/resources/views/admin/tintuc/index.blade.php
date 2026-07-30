@extends('layout')

@section('title', 'Quản lý Bài viết - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Quản lý bài viết (Admin)</h1>
        <p class="text-muted small">Thực hiện thêm, sửa, xóa các bài viết trong hệ thống</p>
    </div>
    <a href="{{ route('admin.tin.create') }}" class="btn btn-success">
        ➕ Thêm bài viết mới
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 80px;">Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                        <th style="width: 150px;" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dsTin as $tin)
                        <tr>
                            <td>{{ $tin->id }}</td>
                            <td>
                                <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" 
                                     alt="{{ $tin->tieude }}" 
                                     class="rounded" 
                                     style="width: 50px; height: 35px; object-fit: cover;"
                                     onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
                            </td>
                            <td>
                                <a href="{{ route('tin.show', $tin->id) }}" class="text-decoration-none fw-semibold text-dark" target="_blank">
                                    {{ $tin->tieude }}
                                </a>
                            </td>
                            <td>
                                @if($tin->category)
                                    <span class="badge bg-info-subtle text-info border">{{ $tin->category->ten }}</span>
                                @else
                                    <span class="badge bg-secondary">Không có</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}</small>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.tin.edit', $tin->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                    ✏️ Sửa
                                </a>
                                <form action="{{ route('admin.tin.destroy', $tin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Chưa có bài viết nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $dsTin->links() }}
</div>
@endsection
