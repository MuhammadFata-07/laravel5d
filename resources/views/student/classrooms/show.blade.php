@extends('layouts.lms')

@section('title', $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'show'])

<div class="card card-body mb-4">
    <div class="d-flex justify-content-between mb-1">
        <span class="fw-semibold">Progress belajarmu</span>
        <span class="fw-bold">{{ $enrollment->progress_percent }}%</span>
    </div>
    <div class="progress"><div class="progress-bar" style="width: {{ $enrollment->progress_percent }}%"></div></div>
    @if ($enrollment->status === 'completed')
        <div class="text-success small mt-2"><i class="bi bi-patch-check-fill"></i> Kamu sudah menyelesaikan semua modul.</div>
    @endif
</div>

@if ($classroom->description)
    <p class="text-secondary">{{ $classroom->description }}</p>
@endif

<h2 class="fs-5 fw-bold mb-3">Modul</h2>
<div class="list-group mb-4">
    @forelse ($classroom->course->modules as $module)
        @php($done = in_array($module->id, $completedIds))
        @php($icons = ['text' => 'bi-file-text', 'video' => 'bi-play-circle', 'pdf' => 'bi-file-earmark-pdf'])
        <a href="{{ route('student.classrooms.modules.show', [$classroom, $module]) }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
            <i class="bi {{ $done ? 'bi-check-circle-fill text-success' : 'bi-circle text-secondary' }} fs-5"></i>
            <div class="me-auto">
                <div class="fw-semibold">{{ $module->sort_order }}. {{ $module->title }}</div>
                <small class="text-secondary"><i class="bi {{ $icons[$module->content_type] }}"></i> {{ strtoupper($module->content_type) }}</small>
            </div>
            <i class="bi bi-chevron-right text-secondary"></i>
        </a>
    @empty
        <div class="list-group-item text-secondary">Kursus ini belum punya modul.</div>
    @endforelse
</div>

<form action="{{ route('student.classrooms.leave', $classroom) }}" method="POST"
      onsubmit="return confirm('Keluar dari kelas ini?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Keluar dari kelas</button>
</form>
@endsection
