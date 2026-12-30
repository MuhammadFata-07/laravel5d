<!doctype html>
<html lang="id" data-bs-theme="light" data-accent="teal">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Ruang Kelas</title>
    @include('partials._theme_head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/lms.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <header class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-icon d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <button type="button" class="btn-icon d-none d-lg-inline-grid" id="sidebar-toggle" aria-label="Ringkas menu" title="Ringkas menu">
                <i class="bi bi-layout-sidebar"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="brand ms-1">
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="text-body">Ruang <span>Kelas</span></span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            @include('partials._theme_picker')

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-reset" data-bs-toggle="dropdown">
                    <span class="text-end d-none d-sm-block">
                        <span class="d-block fw-semibold lh-1 small">{{ auth()->user()->name }}</span>
                        <small class="text-secondary">{{ auth()->user()->roleLabel() }}</small>
                    </span>
                    @if (auth()->user()->profile && auth()->user()->profile->avatar)
                        <img src="{{ route('profile.avatar', auth()->user()) }}" alt="" width="36" height="36"
                             class="rounded-circle" style="object-fit: cover">
                    @else
                        <i class="bi bi-person-circle fs-3" style="color: var(--accent)"></i>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="shell">
        <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu">
            <div class="offcanvas-header d-lg-none">
                <span class="fw-bold">Menu</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body">
                @include('layouts.sidebar')
            </div>
        </aside>

        <main class="main">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
