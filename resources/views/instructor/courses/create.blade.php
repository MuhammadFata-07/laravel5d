@extends('layouts.lms')

@section('title', 'Buat kursus')

@section('content')
<h1 class="page-title fs-3 mb-4">Buat kursus</h1>
<div class="card card-body" style="max-width: 640px">
    <form action="{{ route('instructor.courses.store') }}" method="POST">
        @include('instructor.courses._form')
    </form>
</div>
@endsection
