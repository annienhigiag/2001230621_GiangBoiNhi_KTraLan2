<nav style="padding:12px 20px; background:#111827; color:white; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; font-family:sans-serif;">
    <div style="display:flex; align-items:center; gap: 15px;">
        <a href="{{ url('/') }}" style="color:#fff; text-decoration:none; font-weight:600;">Trang chủ</a>
        <a href="{{ route('articles.index') }}" style="color:#fff; text-decoration:none; font-weight:600;">Bài viết</a>
        @auth
            <a href="{{ route('articles.create') }}" style="color:#fff; text-decoration:none; font-weight:600;">Viết bài</a>
        @endauth
    </div>

    <div style="display:flex; align-items:center; gap: 12px; margin-top: 5px;">
        @auth
            @can('admin')
                <a href="{{ route('admin.articles.index') }}" style="background:#f59e0b; color:#fff; text-decoration:none; font-size:13px; padding:6px 12px; border-radius:4px; font-weight:bold;">
                    👑 Khu Quản Trị
                </a>
            @endcan

            <span style="color:#9ca3af; font-size:14px; margin-right: 5px;">
                👤 <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
            </span>

            <a href="{{ url('/test-email') }}" target="_blank" style="background:#0284c7; color:#fff; text-decoration:none; font-size:13px; padding:6px 12px; border-radius:4px; font-weight:bold; display:inline-block;">
                ✉️ Xác minh Email & Đặt lại MK
            </a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:#ef4444; color:#fff; border:none; padding:6px 12px; border-radius:4px; cursor:pointer; font-weight:bold;">
                    Đăng xuất
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" style="color:#fff; text-decoration:none; font-weight:600;">Đăng nhập</a>
            <a href="{{ route('register') }}" style="color:#fff; text-decoration:none; font-weight:600;">Đăng ký</a>
        @endguest
    </div>
</nav>
