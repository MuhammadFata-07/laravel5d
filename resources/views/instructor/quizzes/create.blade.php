@extends('layouts.lms')

@section('title', 'Buat kuis')

@section('content')
<h1 class="page-title fs-3 mb-4">Buat kuis</h1>
<div class="card card-body" style="max-width: 720px">
    <form action="{{ route('instructor.quizzes.store') }}" method="POST">
        @include('instructor.quizzes._form')
    </form>
</div>
@endsection
