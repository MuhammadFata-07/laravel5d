@extends('layouts.lms')

@section('title', 'Tugas - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'assignments.index'])

<div class="list-group">
    @forelse ($assignments as $assignment)
        <a href="{{ route('student.classrooms.assignments.show', [$classroom, $assignment]) }}"
           class="list-group-item list-group-item-action d-flex flex-wrap align-items-center gap-3 py-3">
            <i class="bi bi-clipboard-check fs-4 text-secondary"></i>
            <div class="me-auto">
                <div class="fw-semibold">{{ $assignment->title }}</div>
                <small class="text-secondary">
                    Tenggat: {{ $assignment->due_at ? $assignment->due_at->format('d/m/Y H:i') : 'tanpa tenggat' }}
                </small>
            </div>
            @include('assignment._status', ['submission' => $mine->get($assignment->id), 'assignment' => $assignment])
        </a>
    @empty
        <div class="list-group-item text-secondary">Belum ada tugas di kelas ini.</div>
    @endforelse
</div>
@endsection
