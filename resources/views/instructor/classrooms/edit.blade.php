@extends('layouts.lms')

@section('title', 'Ubah kelas')

@section('content')
<h1 class="page-title fs-3 mb-4">Ubah kelas</h1>
<div class="card card-body" style="max-width: 640px">
    <form action="{{ route('instructor.classrooms.update', $classroom) }}" method="POST">
        @method('PUT')
        @include('instructor.classrooms._form')
    </form>

    <hr class="my-4">
    <form action="{{ route('instructor.classrooms.destroy', $classroom) }}" method="POST"
          onsubmit="return confirm('Hapus kelas beserta semua anggota dan tugasnya? Ini tidak bisa dibatalkan.')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Hapus kelas ini</button>
    </form>
</div>
@endsection
