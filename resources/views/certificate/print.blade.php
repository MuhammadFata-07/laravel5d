<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sertifikat {{ $certificate->certificate_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef0f7; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: #1e1b4b; }
        .toolbar { text-align: center; padding: 14px; }
        .toolbar button { background: #4f46e5; color: #fff; border: 0; padding: 10px 22px; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .sheet { width: 297mm; max-width: 100%; aspect-ratio: 297 / 210; margin: 0 auto 30px; background: #fff; position: relative; padding: 14mm; }
        .frame { height: 100%; border: 3mm solid #4f46e5; outline: 1mm solid #f59e0b; outline-offset: -5mm;
                 display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 10mm; }
        .brand { font-weight: 800; font-size: 20px; letter-spacing: -.02em; }
        .brand span { color: #4f46e5; }
        h1 { font-size: 42px; margin: 14px 0 4px; letter-spacing: .04em; text-transform: uppercase; }
        .lead { color: #6b7280; margin: 0; }
        .name { font-size: 40px; font-weight: 800; color: #4f46e5; margin: 14px 0 6px; border-bottom: 2px solid #f59e0b; padding: 0 30px 6px; }
        .course { font-size: 24px; font-weight: 600; margin: 8px 0 2px; }
        .meta { margin-top: 26px; color: #6b7280; font-size: 14px; line-height: 1.7; }
        .code { font-family: ui-monospace, Consolas, monospace; font-weight: 700; color: #1e1b4b; letter-spacing: .08em; }
        @media print { body { background: #fff; } .toolbar { display: none; } .sheet { margin: 0; width: 100%; height: 100vh; aspect-ratio: auto; } }
    </style>
</head>
<body>
    <div class="toolbar"><button onclick="window.print()">Cetak / simpan PDF</button></div>
    <div class="sheet">
        <div class="frame">
            <div class="brand">Ruang <span>Kelas</span></div>
            <h1>Sertifikat</h1>
            <p class="lead">Diberikan kepada</p>
            <div class="name">{{ $certificate->enrollment->user->name }}</div>
            <p class="lead">atas keberhasilan menyelesaikan kursus</p>
            <div class="course">{{ $certificate->enrollment->classroom->course->title }}</div>
            <div class="lead">Kelas {{ $certificate->enrollment->classroom->name }}</div>
            <div class="meta">
                Diterbitkan {{ $certificate->issued_at->format('d/m/Y') }}
                · Pengajar: {{ $certificate->enrollment->classroom->teacher->name ?? '-' }}<br>
                Kode <span class="code">{{ $certificate->certificate_code }}</span><br>
                Verifikasi: {{ route('certificates.verify', $certificate->certificate_code) }}
            </div>
        </div>
    </div>
</body>
</html>
