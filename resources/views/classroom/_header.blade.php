{{--
    Kepala halaman kelas + tab.
    Variabel: $classroom, $prefix ('instructor' | 'student'), $active (kunci tab).
    Tab hanya muncul kalau rutenya ada, jadi fitur baru tinggal menambah rute.
--}}
@php
    $tabs = [
        'show' => $prefix === 'instructor' ? 'Ringkasan' : 'Materi',
        'stream' => 'Pengumuman',
        'assignments.index' => 'Tugas',
        'quizzes.index' => 'Kuis',
    ];
@endphp

@push('styles')
<style>
    .nav-pills .nav-link { color: var(--ink); border-radius: 10px; font-weight: 600; }
    .nav-pills .nav-link.active { background: var(--brand); color: #fff; }
</style>
@endpush

<div class="card class-card mb-3">
    <div class="card-body d-flex flex-wrap align-items-center gap-3">
        <div class="me-auto">
            <h1 class="page-title fs-3 mb-1">{{ $classroom->name }}</h1>
            <div class="text-secondary">
                {{ $classroom->course->title ?? '-' }}
                @if ($prefix === 'student')
                    · Pengajar: {{ $classroom->teacher->name ?? '-' }}
                @endif
            </div>
        </div>
        @if (! $classroom->is_active)
            <span class="badge text-bg-secondary">Ditutup</span>
        @endif
    </div>
</div>

<ul class="nav nav-pills mb-4">
    @foreach ($tabs as $suffix => $label)
        @if (Route::has($prefix . '.classrooms.' . $suffix))
            <li class="nav-item">
                <a class="nav-link {{ $active === $suffix ? 'active' : '' }}"
                   href="{{ route($prefix . '.classrooms.' . $suffix, $classroom) }}">{{ $label }}</a>
            </li>
        @endif
    @endforeach
</ul>
