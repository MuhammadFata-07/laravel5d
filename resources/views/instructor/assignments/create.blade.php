@extends('layouts.lms')

@section('title', 'Buat tugas')

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'assignments.index'])
<div class="card card-body" style="max-width: 720px">
    <h2 class="fs-5 fw-bold mb-3">Buat tugas</h2>
    <form action="{{ route('instructor.classrooms.assignments.store', $classroom) }}" method="POST">
        @include('instructor.assignments._form')
    </form>
</div>
@endsection
