@extends('layouts.lms')

@section('title', $assignment->title)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'assignments.index'])

<a href="{{ route('student.classrooms.assignments.index', $classroom) }}" class="text-decoration-none small">
    <i class="bi bi-arrow-left"></i> Semua tugas
</a>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card card-body">
            <div class="d-flex align-items-start mb-2">
                <h2 class="fs-5 fw-bold mb-0 me-auto">{{ $assignment->title }}</h2>
                @include('assignment._status', ['submission' => $submission, 'assignment' => $assignment])
            </div>
            <div class="text-secondary small mb-3">
                Tenggat: {{ $assignment->due_at ? $assignment->due_at->format('d/m/Y H:i') : 'tanpa tenggat' }}
                · Nilai maksimal {{ $assignment->max_points }}
            </div>
            <p class="mb-0" style="white-space: pre-line">{{ $assignment->instructions ?: 'Tidak ada instruksi tambahan.' }}</p>
        </div>

        @if ($submission && $submission->feedback)
            <div class="card card-body mt-3 border-{{ $submission->status === 'returned' ? 'warning' : 'success' }}">
                <div class="fw-semibold mb-1">Komentar pengajar</div>
                <div style="white-space: pre-line">{{ $submission->feedback }}</div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card card-body">
            <h3 class="fs-6 fw-bold mb-3">Jawabanmu</h3>

            @if ($submission && $submission->status === 'graded')
                @include('assignment._answer', ['submission' => $submission])
                <div class="alert alert-success mb-0">Tugas sudah dinilai: <strong>{{ $submission->score }}/{{ $assignment->max_points }}</strong>.</div>
            @else
                @if ($submission)
                    @include('assignment._answer', ['submission' => $submission])
                    <hr>
                    <div class="text-secondary small mb-3">Mengirim lagi akan menggantikan jawaban di atas.</div>
                @endif

                <form action="{{ route('student.classrooms.assignments.submit', [$classroom, $assignment]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="text_answer" class="form-label">Jawaban teks</label>
                        <textarea id="text_answer" name="text_answer" rows="4"
                                  class="form-control @error('text_answer') is-invalid @enderror">{{ old('text_answer', $submission->text_answer ?? '') }}</textarea>
                        @error('text_answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="link_url" class="form-label">Link (GitHub, Drive, dll.)</label>
                        <input type="url" id="link_url" name="link_url" placeholder="https://"
                               value="{{ old('link_url', $submission->link_url ?? '') }}"
                               class="form-control @error('link_url') is-invalid @enderror">
                        @error('link_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Berkas (maks. 10 MB)</label>
                        <input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror">
                        @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-brand">{{ $submission ? 'Kirim ulang' : 'Kirim jawaban' }}</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
