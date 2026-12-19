@extends('layouts.lms')

@section('title', 'Hasil kuis')

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'quizzes.index'])

<div class="card card-body mb-3 text-center py-4 border-{{ $attempt->is_passed ? 'success' : 'danger' }}">
    <div class="text-secondary small">{{ $quiz->title }}</div>
    <div class="display-4 fw-bold">{{ $attempt->score }}</div>
    @if ($attempt->is_passed)
        <div class="text-success fw-semibold"><i class="bi bi-patch-check-fill"></i> Lulus (batas {{ $quiz->passing_score }})</div>
    @else
        <div class="text-danger fw-semibold"><i class="bi bi-x-circle-fill"></i> Belum lulus (batas {{ $quiz->passing_score }})</div>
    @endif
</div>

@if ($recommended)
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1"><i class="bi bi-lightbulb"></i> Saran belajar untukmu</div>
        Pelajari dulu modul
        <a href="{{ route('student.classrooms.modules.show', [$classroom, $recommended]) }}" class="alert-link">{{ $recommended->title }}</a>,
        lalu coba kuis ini lagi.
    </div>
@endif

@if ($review)
    <h2 class="fs-5 fw-bold mb-3">Pembahasan</h2>
    @foreach ($review as $item)
        <div class="card card-body mb-2 border-{{ $item['is_correct'] ? 'success' : 'danger' }}">
            <div class="fw-semibold mb-1">{{ $loop->iteration }}. {{ $item['question'] }}</div>
            <div class="small">
                Jawabanmu:
                <span class="{{ $item['is_correct'] ? 'text-success' : 'text-danger' }}">{{ $item['chosen'] }}</span>
                @unless ($item['is_correct'])
                    · Jawaban benar: <span class="text-success">{{ $item['correct'] }}</span>
                @endunless
            </div>
        </div>
    @endforeach
@endif

<div class="mt-3">
    <a href="{{ route('student.classrooms.quizzes.index', $classroom) }}" class="btn btn-outline-secondary">Daftar kuis</a>
    @unless ($attempt->is_passed)
        <a href="{{ route('student.classrooms.quizzes.show', [$classroom, $quiz]) }}" class="btn btn-brand">Coba lagi</a>
    @endunless
</div>
@endsection
