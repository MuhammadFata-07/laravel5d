@extends('layouts.lms')

@section('title', 'Buat kelas')

@section('content')
<h1 class="page-title fs-3 mb-4">Buat kelas</h1>
<div class="card card-body" style="max-width: 640px">
    <form action="{{ route('instructor.classrooms.store') }}" method="POST">
        @include('instructor.classrooms._form')
    </form>
</div>
@endsection
