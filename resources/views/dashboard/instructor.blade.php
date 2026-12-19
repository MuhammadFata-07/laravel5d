@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Ringkasan kelas yang kamu ajar.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon"><i class="bi bi-journal-bookmark"></i></div>
            <div><div class="num">{{ $courseCount }}</div><div class="lbl">Kursus</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon green"><i class="bi bi-easel"></i></div>
            <div><div class="num">{{ $classroomCount }}</div><div class="lbl">Kelas</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon amber"><i class="bi bi-people"></i></div>
            <div><div class="num">{{ $studentCount }}</div><div class="lbl">Siswa</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon pink"><i class="bi bi-clipboard-check"></i></div>
            <div><div class="num">{{ $toGradeCount }}</div><div class="lbl">Perlu dinilai</div></div></div>
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Kelas terbaru</h2>
<div class="row g-3">
    @forelse ($classrooms as $classroom)
        <div class="col-md-6 col-xl-4">
            <div class="card class-card h-100">
                <div class="card-body">
                    <h3 class="fs-6 fw-bold mb-1"><a href="{{ route('instructor.classrooms.show', $classroom) }}" class="stretched-link text-decoration-none text-reset">{{ $classroom->name }}</a></h3>
                    <div class="text-secondary small mb-3">{{ $classroom->course->title ?? '-' }}</div>
                    <span class="code-chip">{{ $classroom->code }}</span>
                    <span class="text-secondary small ms-2"><i class="bi bi-people"></i> {{ $classroom->students_count }} siswa</span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Belum ada kelas.</div></div>
    @endforelse
</div>
@endsection
