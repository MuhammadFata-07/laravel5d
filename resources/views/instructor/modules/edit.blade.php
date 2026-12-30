@extends('layouts.lms')

@section('title', 'Ubah modul')

@section('content')
<h1 class="page-title fs-3 mb-1">Ubah modul</h1>
<p class="text-secondary mb-4">Kursus: {{ $course->title }}</p>
<div class="card card-body" style="max-width: 720px">
    <form action="{{ route('instructor.courses.modules.update', [$course, $module]) }}" method="POST">
        @method('PUT')
        @include('instructor.modules._form')
    </form>
</div>
@endsection
