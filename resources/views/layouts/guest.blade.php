<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Adaptio</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/lms.css') }}" rel="stylesheet">
</head>
<body>
    <div class="guest-wrap">
        <div class="guest-card">
            <div class="text-center mb-4">
                <div class="brand fs-3"><span class="brand-dot"></span>Adap<span>tio</span></div>
                <div class="text-secondary">Belajar yang menyesuaikan kamu</div>
            </div>
            @yield('content')
        </div>
    </div>
</body>
</html>
