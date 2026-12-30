@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Ringkasan kelas yang kamu ajar · {{ $moduleCount }} modul di {{ $courseCount }} kursus.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-journal-bookmark"></i></div>
        <div><div class="num">{{ $courseCount }}</div><div class="lbl">Kursus</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-easel"></i></div>
        <div><div class="num">{{ $classroomCount }}</div><div class="lbl">Kelas</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-people"></i></div>
        <div><div class="num">{{ $studentCount }}</div><div class="lbl">Siswa</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-clipboard-check"></i></div>
        <div><div class="num">{{ $toGradeCount }}</div><div class="lbl">Perlu dinilai</div></div></div></div>
</div>

@if ($toGradeList->isNotEmpty())
    <h2 class="fs-5 fw-bold mb-3">Menunggu penilaian</h2>
    <div class="list-group mb-4">
        @foreach ($toGradeList as $submission)
            <a href="{{ route('instructor.classrooms.assignments.submissions.show', [$submission->assignment->classroom_id, $submission->assignment_id, $submission->id]) }}"
               class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <i class="bi bi-clipboard-check text-secondary"></i>
                <div class="me-auto">
                    <div class="fw-semibold">{{ $submission->user->name }} · {{ $submission->assignment->title }}</div>
                    <small class="text-secondary">{{ $submission->assignment->classroom->name }}</small>
                </div>
                <small class="text-secondary">{{ $submission->submitted_at ? $submission->submitted_at->format('d/m H:i') : '' }}</small>
            </a>
        @endforeach
    </div>
@endif

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Kelas terbaru</h2>
    <a href="{{ route('instructor.classrooms.index') }}" class="small">Semua kelas</a>
</div>
<div class="row g-3">
    @forelse ($classrooms as $classroom)
        <div class="col-md-6 col-xl-4">
            @include('classroom._card', [
                'classroom' => $classroom,
                'href' => route('instructor.classrooms.show', $classroom),
                'subtitle' => $classroom->course->title ?? '-',
                'showCode' => true,
                'studentsCount' => $classroom->students_count,
            ])
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Belum ada kelas.</div></div>
    @endforelse
</div>
@endsection
