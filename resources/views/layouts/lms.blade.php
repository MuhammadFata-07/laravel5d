<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Adaptio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/lms.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <header class="topbar d-flex align-items-center justify-content-between px-4">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-dot"></span>Adap<span>tio</span></a>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-reset" data-bs-toggle="dropdown">
                <span class="text-end d-none d-sm-block">
                    <span class="d-block fw-semibold lh-1">{{ auth()->user()->name }}</span>
                    <small class="text-secondary">{{ auth()->user()->isInstructor() ? 'Pengajar' : 'Siswa' }}</small>
                </span>
                <i class="bi bi-person-circle fs-2" style="color: var(--brand)"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <div class="shell">
        <aside class="sidebar">
            @include('layouts.sidebar')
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
    @stack('scripts')
</body>
</html>
