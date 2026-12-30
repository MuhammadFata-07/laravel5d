@extends('layouts.lms')

@section('title', 'Ubah soal')

@section('content')
<h1 class="page-title fs-3 mb-1">Ubah soal</h1>
<p class="text-secondary mb-4">Kuis: {{ $quiz->title }}</p>
<div class="card card-body" style="max-width: 720px">
    <form action="{{ route('instructor.quizzes.questions.update', [$quiz, $question]) }}" method="POST">
        @method('PUT')
        @include('instructor.questions._form')
    </form>
</div>
@endsection
