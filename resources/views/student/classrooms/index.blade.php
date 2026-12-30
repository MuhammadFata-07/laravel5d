@extends('layouts.lms')

@section('title', 'Kelasku')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kelasku</h1>
    @include('partials._search', ['action' => route('student.classrooms.index'), 'placeholder' => 'Cari kelas...'])
</div>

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
            @include('classroom._card', [
                'classroom' => $enrollment->classroom,
                'href' => route('student.classrooms.show', $enrollment->classroom),
                'subtitle' => ($enrollment->classroom->course->title ?? '-') . ' · ' . ($enrollment->classroom->teacher->name ?? '-'),
                'progress' => $enrollment->progress_percent,
            ])
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">
            {{ request('q') ? 'Tidak ada kelas yang cocok.' : 'Kamu belum bergabung ke kelas mana pun. Minta kode kelas dari pengajar.' }}
        </div></div>
    @endforelse
</div>
@endsection
