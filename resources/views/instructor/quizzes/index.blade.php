@extends('layouts.lms')

@section('title', 'Kuis')

@section('content')
<div class="d-flex align-items-center mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kuis</h1>
    <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Buat kuis
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Kuis</th><th>Kursus / modul</th><th>Soal</th><th>Nilai lulus</th><th>Remedial</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($quizzes as $quiz)
                    <tr>
                        <td class="fw-semibold">{{ $quiz->title }}</td>
                        <td>
                            {{ $quiz->module->course->title }}
                            <div class="text-secondary small">{{ $quiz->module->title }}</div>
                        </td>
                        <td>{{ $quiz->questions_count }}</td>
                        <td>{{ $quiz->passing_score }}</td>
                        <td class="small">{{ $quiz->remedialModule->title ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('instructor.quizzes.show', $quiz) }}" class="btn btn-sm btn-brand">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada kuis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
