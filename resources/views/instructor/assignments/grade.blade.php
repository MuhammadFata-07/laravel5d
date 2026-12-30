@extends('layouts.lms')

@section('title', 'Periksa jawaban')

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'assignments.index'])

<a href="{{ route('instructor.classrooms.assignments.show', [$classroom, $assignment]) }}" class="text-decoration-none small">
    <i class="bi bi-arrow-left"></i> {{ $assignment->title }}
</a>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card card-body">
            <div class="d-flex align-items-center mb-3">
                <h2 class="fs-5 fw-bold mb-0 me-auto">{{ $submission->user->name }}</h2>
                @include('assignment._status', ['submission' => $submission, 'assignment' => $assignment])
            </div>
            <div class="text-secondary small mb-3">
                Dikirim {{ $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-' }}
            </div>
            @include('assignment._answer', ['submission' => $submission])
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-body">
            <form action="{{ route('instructor.classrooms.assignments.submissions.update', [$classroom, $assignment, $submission]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="score" class="form-label">Nilai (maks. {{ $assignment->max_points }})</label>
                    <input type="number" id="score" name="score" min="0" max="{{ $assignment->max_points }}"
                           value="{{ old('score', $submission->score) }}"
                           class="form-control @error('score') is-invalid @enderror">
                    @error('score') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="feedback" class="form-label">Komentar</label>
                    <textarea id="feedback" name="feedback" rows="4"
                              class="form-control @error('feedback') is-invalid @enderror">{{ old('feedback', $submission->feedback) }}</textarea>
                    @error('feedback') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button name="action" value="grade" class="btn btn-brand">Simpan nilai</button>
                <button name="action" value="return" class="btn btn-outline-warning">Kembalikan untuk revisi</button>
            </form>
        </div>
    </div>
</div>
@endsection
