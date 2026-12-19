@extends('layouts.lms')

@section('title', 'Kelasku')

@section('content')
<h1 class="page-title fs-3 mb-4">Kelasku</h1>

<div class="card card-body mb-4">
    <form action="{{ route('student.classrooms.join') }}" method="POST" class="row g-2 align-items-start">
        @csrf
        <div class="col-md-5">
            <input type="text" name="code" value="{{ old('code') }}" maxlength="8" placeholder="Masukkan kode kelas"
                   class="form-control text-uppercase @error('code') is-invalid @enderror">
            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-auto">
            <button class="btn btn-brand"><i class="bi bi-box-arrow-in-right me-1"></i> Gabung kelas</button>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse ($enrollments as $enrollment)
        <div class="col-md-6 col-xl-4">
            <div class="card class-card h-100">
                <div class="card-body">
                    <h2 class="fs-6 fw-bold mb-1">
                        <a href="{{ route('student.classrooms.show', $enrollment->classroom) }}" class="stretched-link text-decoration-none text-reset">{{ $enrollment->classroom->name }}</a>
                    </h2>
                    <div class="text-secondary small mb-3">
                        {{ $enrollment->classroom->course->title ?? '-' }} · {{ $enrollment->classroom->teacher->name ?? '-' }}
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Progress</span><span class="fw-semibold">{{ $enrollment->progress_percent }}%</span>
                    </div>
                    <div class="progress"><div class="progress-bar" style="width: {{ $enrollment->progress_percent }}%"></div></div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">Kamu belum bergabung ke kelas mana pun. Minta kode kelas dari pengajar.</div></div>
    @endforelse
</div>
@endsection
