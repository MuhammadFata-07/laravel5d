@extends('layouts.lms')

@section('title', 'Kursus')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kursus saya</h1>
    @include('partials._search', ['action' => route('instructor.courses.index'), 'placeholder' => 'Cari kursus...'])
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Buat kursus
    </a>
</div>

<div class="row g-3">
    @forelse ($courses as $course)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge border bg-body-secondary text-body">{{ $course->category->name ?? 'Tanpa kategori' }}</span>
                        <span class="badge text-bg-{{ $course->is_published ? 'success' : 'secondary' }}">
                            {{ $course->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                    </div>
                    <h2 class="fs-6 fw-bold">{{ $course->title }}</h2>
                    <p class="text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>
                    <div class="small text-secondary mb-3">
                        <i class="bi bi-collection"></i> {{ $course->modules_count }} modul
                        <i class="bi bi-easel ms-2"></i> {{ $course->classrooms_count }} kelas
                    </div>
                    <div>
                        <a href="{{ route('instructor.courses.show', $course) }}" class="btn btn-sm btn-brand">Kelola modul</a>
                        <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Belum ada kursus. Klik "Buat kursus" untuk mulai.</div></div>
    @endforelse
</div>
@endsection
