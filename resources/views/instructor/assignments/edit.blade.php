@extends('layouts.lms')

@section('title', 'Ubah tugas')

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'assignments.index'])
<div class="card card-body" style="max-width: 720px">
    <h2 class="fs-5 fw-bold mb-3">Ubah tugas</h2>
    <form action="{{ route('instructor.classrooms.assignments.update', [$classroom, $assignment]) }}" method="POST">
        @method('PUT')
        @include('instructor.assignments._form')
    </form>

    <hr class="my-4">
    <form action="{{ route('instructor.classrooms.assignments.destroy', [$classroom, $assignment]) }}" method="POST"
          onsubmit="return confirm('Hapus tugas beserta semua jawaban siswa?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Hapus tugas ini</button>
    </form>
</div>
@endsection
