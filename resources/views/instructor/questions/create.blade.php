@extends('layouts.lms')

@section('title', 'Tambah soal')

@section('content')
<h1 class="page-title fs-3 mb-1">Tambah soal</h1>
<p class="text-secondary mb-4">Kuis: {{ $quiz->title }}</p>
<div class="card card-body" style="max-width: 720px">
    <form action="{{ route('instructor.quizzes.questions.store', $quiz) }}" method="POST">
        @include('instructor.questions._form')
    </form>
</div>
@endsection
