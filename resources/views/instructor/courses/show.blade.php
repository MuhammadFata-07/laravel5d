@extends('layouts.lms')

@section('title', $course->title)

@section('content')
<div class="d-flex flex-wrap align-items-start gap-2 mb-4">
    <div class="me-auto">
        <div class="mb-1">
            <span class="badge border bg-body-secondary text-body">{{ $course->category->name ?? 'Tanpa kategori' }}</span>
            <span class="badge text-bg-{{ $course->is_published ? 'success' : 'secondary' }}">
                {{ $course->is_published ? 'Terbit' : 'Draf' }}
            </span>
        </div>
        <h1 class="page-title fs-3 mb-1">{{ $course->title }}</h1>
        <p class="text-secondary mb-0">{{ $course->description }}</p>
    </div>
    <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-outline-secondary">
        <i class="bi bi-pencil me-1"></i> Ubah kursus
    </a>
</div>

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Modul ({{ $course->modules->count() }})</h2>
    <a href="{{ route('instructor.courses.modules.create', $course) }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Tambah modul
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th style="width: 70px">Urutan</th><th>Judul</th><th>Jenis</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($course->modules as $module)
                    <tr>
                        <td>{{ $module->sort_order }}</td>
                        <td class="fw-semibold">{{ $module->title }}</td>
                        <td>
                            @php($icons = ['text' => 'bi-file-text', 'video' => 'bi-play-circle', 'pdf' => 'bi-file-earmark-pdf'])
                            <span class="badge border bg-body-secondary text-body">
                                <i class="bi {{ $icons[$module->content_type] }}"></i> {{ strtoupper($module->content_type) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('instructor.courses.modules.edit', [$course, $module]) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <form action="{{ route('instructor.courses.modules.destroy', [$course, $module]) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus modul ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada modul.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
