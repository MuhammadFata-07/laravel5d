@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Lanjutkan belajarmu hari ini.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon"><i class="bi bi-easel"></i></div>
            <div><div class="num">{{ $classCount }}</div><div class="lbl">Kelas diikuti</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon green"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="num">{{ $avgProgress }}%</div><div class="lbl">Rata-rata progress</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon pink"><i class="bi bi-clipboard"></i></div>
            <div><div class="num">{{ $pendingCount }}</div><div class="lbl">Tugas belum dikirim</div></div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat"><div class="icon amber"><i class="bi bi-star"></i></div>
            <div><div class="num">{{ $points }}</div><div class="lbl">Poin</div></div></div>
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Kelasku</h2>
<div class="row g-3">
    @forelse ($enrollments as $enrollment)
        <div class="col-md-6 col-xl-4">
            <div class="card class-card h-100">
                <div class="card-body">
                    <h3 class="fs-6 fw-bold mb-1"><a href="{{ route('student.classrooms.show', $enrollment->classroom) }}" class="stretched-link text-decoration-none text-reset">{{ $enrollment->classroom->name }}</a></h3>
                    <div class="text-secondary small mb-3">{{ $enrollment->classroom->course->title ?? '-' }}</div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Progress</span><span class="fw-semibold">{{ $enrollment->progress_percent }}%</span>
                    </div>
                    <div class="progress"><div class="progress-bar" style="width: {{ $enrollment->progress_percent }}%"></div></div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Kamu belum bergabung ke kelas mana pun.</div></div>
    @endforelse
</div>
@endsection
