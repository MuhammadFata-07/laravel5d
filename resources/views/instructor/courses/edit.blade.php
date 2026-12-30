@extends('layouts.lms')

@section('title', 'Ubah kursus')

@section('content')
<h1 class="page-title fs-3 mb-4">Ubah kursus</h1>
<div class="card card-body" style="max-width: 640px">
    <form action="{{ route('instructor.courses.update', $course) }}" method="POST">
        @method('PUT')
        @include('instructor.courses._form')
    </form>

    <hr class="my-4">
    <form action="{{ route('instructor.courses.destroy', $course) }}" method="POST"
          onsubmit="return confirm('Hapus kursus beserta semua modul dan kelasnya? Ini tidak bisa dibatalkan.')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Hapus kursus ini</button>
    </form>
</div>
@endsection
