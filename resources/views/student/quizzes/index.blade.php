@extends('layouts.lms')

@section('title', 'Kuis - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'quizzes.index'])

<div class="list-group">
    @forelse ($quizzes as $quiz)
        @php
            $mine = $attempts->get($quiz->id, collect());
            $last = $mine->last();
            $best = $mine->max('score');
            $passed = $mine->contains('is_passed', true);
        @endphp
        <div class="list-group-item py-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <i class="bi bi-patch-question fs-4 text-secondary"></i>
                <div class="me-auto">
                    <div class="fw-semibold">{{ $quiz->title }}</div>
                    <small class="text-secondary">
                        {{ $quiz->module->title }} · {{ $quiz->questions_count }} soal · lulus {{ $quiz->passing_score }}
                    </small>
                </div>
                @if ($passed)
                    <span class="badge text-bg-success">Lulus (terbaik {{ $best }})</span>
                @elseif ($last)
                    <span class="badge text-bg-danger">Belum lulus (terakhir {{ $last->score }})</span>
                @else
                    <span class="badge text-bg-secondary">Belum dikerjakan</span>
                @endif
                @if ($quiz->questions_count > 0)
                    <a href="{{ route('student.classrooms.quizzes.show', [$classroom, $quiz]) }}" class="btn btn-sm btn-brand">
                        {{ $last ? 'Kerjakan lagi' : 'Mulai' }}
                    </a>
                @endif
            </div>

            @if ($last && ! $last->is_passed)
                @php($target = $quiz->remedialModule ?? $quiz->module)
                <div class="alert alert-warning mt-3 mb-0 py-2 small">
                    <i class="bi bi-lightbulb"></i> Saran belajar:
                    pelajari dulu modul
                    <a href="{{ route('student.classrooms.modules.show', [$classroom, $target]) }}" class="alert-link">{{ $target->title }}</a>,
                    lalu coba kuis ini lagi.
                </div>
            @endif
        </div>
    @empty
        <div class="list-group-item text-secondary">Belum ada kuis di kursus ini.</div>
    @endforelse
</div>
@endsection
