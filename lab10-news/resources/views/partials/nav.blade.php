<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('tin.index') }}">Lab10 News</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="mainNav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tin.index') && !request()->filled('category_id') ? 'active' : '' }}" href="{{ route('tin.index') }}">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.tin.index') }}">Trang Quản trị</a>
                </li>
            </ul>
            
            {{-- Bài tập 07: Form tìm kiếm theo tiêu đề --}}
            <form class="d-flex" action="{{ route('tin.index') }}" method="GET">
                @if(request()->filled('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif
                <input class="form-control me-2" type="search" name="search" placeholder="Tìm kiếm bài viết..." value="{{ request('search') }}" aria-label="Search">
                <button class="btn btn-outline-light" type="submit">Tìm</button>
            </form>
        </div>
    </div>
</nav>
