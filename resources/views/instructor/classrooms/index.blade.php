@extends('layouts.lms')

@section('title', 'Kelas')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kelas saya</h1>
    @include('partials._search', ['action' => route('instructor.classrooms.index'), 'placeholder' => 'Cari kelas...'])
    <a href="{{ route('instructor.classrooms.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Buat kelas</a>
</div>

<div class="row g-3">
    @forelse ($classrooms as $classroom)
        <div class="col-md-6 col-xl-4">
            @include('classroom._card', [
                'classroom' => $classroom,
                'href' => route('instructor.classrooms.show', $classroom),
                'subtitle' => $classroom->course->title ?? '-',
                'showCode' => true,
                'studentsCount' => $classroom->students_count,
            ])
        </div>
    @empty
        <div class="col-12"><div class="card card-body text-secondary">
            {{ request('q') ? 'Tidak ada kelas yang cocok.' : 'Belum ada kelas. Klik "Buat kelas" untuk mulai.' }}
        </div></div>
    @endforelse
</div>
@endsection
