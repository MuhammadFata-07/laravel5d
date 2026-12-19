@extends('layouts.lms')

@section('title', 'Kelas')

@section('content')
<div class="d-flex align-items-center mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kelas saya</h1>
    <a href="{{ route('instructor.classrooms.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Buat kelas
    </a>
</div>

<div class="row g-3">
    @forelse ($classrooms as $classroom)
        <div class="col-md-6 col-xl-4">
            <div class="card class-card h-100">
                <div class="card-body">
                    <h2 class="fs-6 fw-bold mb-1">
                        <a href="{{ route('instructor.classrooms.show', $classroom) }}" class="stretched-link text-decoration-none text-reset">{{ $classroom->name }}</a>
                    </h2>
                    <div class="text-secondary small mb-3">{{ $classroom->course->title ?? '-' }}</div>
                    <span class="code-chip">{{ $classroom->code }}</span>
                    <span class="text-secondary small ms-2"><i class="bi bi-people"></i> {{ $classroom->students_count }} siswa</span>
                    @unless ($classroom->is_active)
                        <span class="badge text-bg-secondary ms-1">Ditutup</span>
                    @endunless
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Belum ada kelas. Klik "Buat kelas" untuk mulai.</div></div>
    @endforelse
</div>
@endsection
