@extends('layouts.guest')

@section('title', 'Verifikasi sertifikat')

@section('content')
@if ($certificate)
    <div class="text-center">
        <i class="bi bi-patch-check-fill text-success display-4"></i>
        <h2 class="fs-5 fw-bold mt-2">Sertifikat valid</h2>
    </div>
    <dl class="mt-3 mb-0">
        <dt class="small text-secondary">Atas nama</dt>
        <dd class="fw-semibold">{{ $certificate->enrollment->user->name }}</dd>
        <dt class="small text-secondary">Kursus</dt>
        <dd class="fw-semibold">{{ $certificate->enrollment->classroom->course->title }}</dd>
        <dt class="small text-secondary">Diterbitkan</dt>
        <dd class="fw-semibold">{{ $certificate->issued_at->format('d/m/Y') }}</dd>
        <dt class="small text-secondary">Kode</dt>
        <dd><span class="code-chip">{{ $certificate->certificate_code }}</span></dd>
    </dl>
@else
    <div class="text-center">
        <i class="bi bi-x-circle-fill text-danger display-4"></i>
        <h2 class="fs-5 fw-bold mt-2">Sertifikat tidak ditemukan</h2>
        <p class="text-secondary mb-0">Kode <span class="code-chip">{{ $code }}</span> tidak terdaftar.</p>
    </div>
@endif
@endsection
