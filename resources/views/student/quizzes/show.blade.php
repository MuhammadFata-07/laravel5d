@extends('layouts.lms')

@section('title', $quiz->title)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'quizzes.index'])

<a href="{{ route('student.classrooms.quizzes.index', $classroom) }}" class="text-decoration-none small">
    <i class="bi bi-arrow-left"></i> Semua kuis
</a>

<div class="card card-body mt-2 mb-3">
    <h2 class="fs-5 fw-bold mb-1">{{ $quiz->title }}</h2>
    <div class="text-secondary small">{{ $quiz->questions->count() }} soal · nilai lulus {{ $quiz->passing_score }}</div>
</div>

<form action="{{ route('student.classrooms.quizzes.submit', [$classroom, $quiz]) }}" method="POST">
    @csrf
    @foreach ($quiz->questions as $question)
        <div class="card card-body mb-3">
            <div class="fw-semibold mb-3">{{ $loop->iteration }}. {{ $question->question_text }}</div>
            @foreach ($question->options as $option)
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]"
                           id="q{{ $question->id }}-{{ $loop->index }}" value="{{ $option }}"
                           @checked(old('answers.' . $question->id) === $option)>
                    <label class="form-check-label" for="q{{ $question->id }}-{{ $loop->index }}">{{ $option }}</label>
                </div>
            @endforeach
        </div>
    @endforeach

    <button class="btn btn-brand">Kirim jawaban</button>
</form>
@endsection
