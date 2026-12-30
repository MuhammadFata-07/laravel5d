@extends('layouts.lms')

@section('title', 'Ubah kuis')

@section('content')
<h1 class="page-title fs-3 mb-4">Ubah kuis</h1>
<div class="card card-body" style="max-width: 720px">
    <form action="{{ route('instructor.quizzes.update', $quiz) }}" method="POST">
        @method('PUT')
        @include('instructor.quizzes._form')
    </form>

    <hr class="my-4">
    <form action="{{ route('instructor.quizzes.destroy', $quiz) }}" method="POST"
          onsubmit="return confirm('Hapus kuis beserta semua soal dan riwayat pengerjaan?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Hapus kuis ini</button>
    </form>
</div>
@endsection
