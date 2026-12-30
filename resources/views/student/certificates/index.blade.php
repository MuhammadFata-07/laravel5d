@extends('layouts.lms')

@section('title', 'Sertifikat')

@section('content')
<h1 class="page-title fs-3 mb-4">Sertifikat</h1>

<div class="row g-3">
    @forelse ($certificates as $certificate)
        <div class="col-md-6 col-xl-4">
            <div class="card class-card h-100">
                <div class="card-body">
                    <i class="bi bi-patch-check-fill text-success fs-3"></i>
                    <h2 class="fs-6 fw-bold mt-2 mb-1">{{ $certificate->enrollment->classroom->course->title }}</h2>
                    <div class="text-secondary small mb-3">
                        {{ $certificate->enrollment->classroom->name }} · {{ $certificate->issued_at->format('d/m/Y') }}
                    </div>
                    <span class="code-chip">{{ $certificate->certificate_code }}</span>
                    <div class="mt-3">
                        <a href="{{ route('student.certificates.show', $certificate) }}" target="_blank" class="btn btn-sm btn-brand">Lihat dan cetak</a>
                        <a href="{{ route('student.certificates.pdf', $certificate) }}" class="btn btn-sm btn-outline-secondary">PDF</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">
            Belum ada sertifikat. Selesaikan semua modul sebuah kelas untuk mendapatkannya.
        </div></div>
    @endforelse
</div>
@endsection
