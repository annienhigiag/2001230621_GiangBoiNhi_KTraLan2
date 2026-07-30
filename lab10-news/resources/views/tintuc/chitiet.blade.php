@extends('layout')

@section('title', $tin->tieude)

@section('content')
<article class="row">
    <div class="col-lg-10 mx-auto">
        <div class="mb-3">
            <a href="{{ route('tin.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Quay lại danh sách
            </a>
        </div>

        <div class="card shadow-sm border-0">
            @if($tin->hinhanh)
                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" 
                     class="card-img-top img-fluid rounded-top" 
                     style="max-height: 450px; object-fit: cover;" 
                     alt="{{ $tin->tieude }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/news/no-image.jpg') }}'">
            @endif

            <div class="card-body p-4 p-md-5">
                <header class="mb-4 pb-3 border-bottom">
                    @if($tin->category)
                        <span class="badge bg-primary mb-2">{{ $tin->category->ten }}</span>
                    @endif
                    <h1 class="h2 fw-bold text-dark">{{ $tin->tieude }}</h1>
                    <div class="text-muted small mt-2">
                        📅 Ngày đăng: <strong>{{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}</strong>
                    </div>
                </header>

                @if($tin->tomtat)
                    <div class="alert alert-light border-start border-4 border-primary p-3 mb-4 text-secondary fst-italic">
                        <strong>Tóm tắt:</strong> {{ $tin->tomtat }}
                    </div>
                @endif

                <div class="fs-5 lh-lg text-dark">
                    {!! nl2br(e($tin->noidung)) !!}
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('tin.index') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        {{-- Bài viết liên quan --}}
        @if(isset($tinLienQuan) && $tinLienQuan->count() > 0)
            <div class="mt-5">
                <h4 class="h5 fw-bold mb-3">Bài viết liên quan</h4>
                <div class="row g-3">
                    @foreach($tinLienQuan as $item)
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">
                                        <a href="{{ route('tin.show', $item->id) }}" class="text-decoration-none text-dark">
                                            {{ Str::limit($item->tieude, 60) }}
                                        </a>
                                    </h6>
                                    <span class="badge bg-secondary-subtle text-secondary small">
                                        {{ \Illuminate\Support\Carbon::parse($item->ngaydang)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>
@endsection
