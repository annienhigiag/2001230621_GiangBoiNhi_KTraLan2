@props(['tin'])

<div class="card h-100 shadow-sm border-0 transition-hover">
    <img 
        src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" 
        class="card-img-top object-cover" 
        alt="{{ $tin->tieude }}"
        onerror="this.onerror=null;this.src='{{ asset('images/news/no-image.jpg') }}'">
    
    <div class="card-body d-flex flex-column">
        @if($tin->category)
            <div class="mb-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ $tin->category->ten }}
                </span>
            </div>
        @endif

        <h5 class="card-title mb-2 fs-6 fw-bold">
            <a href="{{ route('tin.show', $tin->id) }}" class="stretched-link text-decoration-none text-dark">
                {{ $tin->tieude }}
            </a>
        </h5>

        @if($tin->tomtat)
            <p class="card-text text-muted small mb-3">
                {{ \Illuminate\Support\Str::limit($tin->tomtat, 120) }}
            </p>
        @endif

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
            <span class="badge bg-secondary-subtle text-secondary small">
                📅 {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}
            </span>
            <small class="text-primary fw-semibold">Xem chi tiết →</small>
        </div>
    </div>
</div>
