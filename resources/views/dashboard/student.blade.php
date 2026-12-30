@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Lanjutkan belajarmu hari ini.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-easel"></i></div>
        <div><div class="num">{{ $classCount }}</div><div class="lbl">Kelas diikuti</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div><div class="num">{{ $avgProgress }}%</div><div class="lbl">Rata-rata progress</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-clipboard"></i></div>
        <div><div class="num">{{ $pendingCount }}</div><div class="lbl">Tugas belum dikirim</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-star"></i></div>
        <div><div class="num">{{ $points }}</div><div class="lbl">Poin</div></div></div></div>
</div>

@if ($deadlines->isNotEmpty())
    <h2 class="fs-5 fw-bold mb-3">Tenggat terdekat</h2>
    <div class="list-group mb-4">
        @foreach ($deadlines as $assignment)
            @php($overdue = $assignment->isOverdue())
            <a href="{{ route('student.classrooms.assignments.show', [$assignment->classroom_id, $assignment]) }}"
               class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <i class="bi {{ $overdue ? 'bi-exclamation-circle text-danger' : 'bi-clock text-secondary' }} fs-5"></i>
                <div class="me-auto">
                    <div class="fw-semibold">{{ $assignment->title }}</div>
                    <small class="text-secondary">{{ $assignment->classroom->name }}</small>
                </div>
                <span class="badge text-bg-{{ $overdue ? 'danger' : 'secondary' }}">
                    {{ $overdue ? 'Lewat ' : '' }}{{ $assignment->due_at->format('d/m H:i') }}
                </span>
            </a>
        @endforeach
    </div>
@endif

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Kelasku</h2>
    <a href="{{ route('student.classrooms.index') }}" class="small">Gabung kelas</a>
</div>
<div class="row g-3">
    @forelse ($enrollments as $enrollment)
        <div class="col-md-6 col-xl-4">
            @include('classroom._card', [
                'classroom' => $enrollment->classroom,
                'href' => route('student.classrooms.show', $enrollment->classroom),
                'subtitle' => $enrollment->classroom->course->title ?? '-',
                'progress' => $enrollment->progress_percent,
            ])
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Kamu belum bergabung ke kelas mana pun.</div></div>
    @endforelse
</div>
@endsection
