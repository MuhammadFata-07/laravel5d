@extends('layouts.lms')

@section('title', $quiz->title)

@section('content')
<div class="d-flex flex-wrap align-items-start gap-2 mb-4">
    <div class="me-auto">
        <h1 class="page-title fs-3 mb-1">{{ $quiz->title }}</h1>
        <div class="text-secondary">
            {{ $quiz->module->course->title }} · {{ $quiz->module->title }}
            · Nilai lulus {{ $quiz->passing_score }}
            · Remedial: {{ $quiz->remedialModule->title ?? 'tidak diatur' }}
        </div>
    </div>
    <a href="{{ route('instructor.quizzes.edit', $quiz) }}" class="btn btn-outline-secondary">
        <i class="bi bi-pencil me-1"></i> Ubah kuis
    </a>
</div>

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Soal ({{ $quiz->questions->count() }})</h2>
    <a href="{{ route('instructor.quizzes.questions.create', $quiz) }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Tambah soal
    </a>
</div>

<div class="card mb-4">
    <div class="list-group list-group-flush">
        @forelse ($quiz->questions as $question)
            <div class="list-group-item py-3">
                <div class="d-flex gap-2">
                    <div class="me-auto">
                        <div class="fw-semibold mb-2">{{ $loop->iteration }}. {{ $question->question_text }}</div>
                        <ul class="list-unstyled mb-0 small">
                            @foreach ($question->options as $option)
                                <li class="{{ $option === $question->correct_answer ? 'text-success fw-semibold' : 'text-secondary' }}">
                                    <i class="bi {{ $option === $question->correct_answer ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                                    {{ $option }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="text-nowrap">
                        <span class="badge border bg-body-secondary text-body">bobot {{ $question->weight }}</span>
                        <a href="{{ route('instructor.quizzes.questions.edit', [$quiz, $question]) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('instructor.quizzes.questions.destroy', [$quiz, $question]) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="list-group-item text-secondary py-4 text-center">Belum ada soal.</div>
        @endforelse
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Pengerjaan terbaru</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Siswa</th><th>Nilai</th><th>Hasil</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($attempts as $attempt)
                    <tr>
                        <td class="fw-semibold">{{ $attempt->user->name }}</td>
                        <td>{{ $attempt->score }}</td>
                        <td>
                            <span class="badge text-bg-{{ $attempt->is_passed ? 'success' : 'danger' }}">
                                {{ $attempt->is_passed ? 'Lulus' : 'Belum lulus' }}
                            </span>
                        </td>
                        <td class="text-secondary">{{ $attempt->taken_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada yang mengerjakan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
