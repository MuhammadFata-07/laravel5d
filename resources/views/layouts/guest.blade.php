<!doctype html>
<html lang="id" data-bs-theme="light" data-accent="teal">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Ruang Kelas</title>
    @include('partials._theme_head')
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/lms.css') }}" rel="stylesheet">
</head>
<body>
    <div class="guest-wrap">
        <div class="guest-theme">@include('partials._theme_picker')</div>
        <div class="guest-card">
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="brand fs-4">
                    <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="text-body">Ruang <span>Kelas</span></span>
                </a>
                <div class="text-secondary small mt-1">Belajar yang menyesuaikan kamu</div>
            </div>
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
</body>
</html>
