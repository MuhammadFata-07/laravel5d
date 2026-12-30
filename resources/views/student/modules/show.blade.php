@extends('layouts.lms')

@section('title', $module->title)

@section('content')
<a href="{{ route('student.classrooms.show', $classroom) }}" class="text-decoration-none small">
    <i class="bi bi-arrow-left"></i> {{ $classroom->name }}
</a>

<div class="card card-body mt-2 mb-3">
    <div class="text-secondary small mb-1">Modul {{ $module->sort_order }}</div>
    <h1 class="page-title fs-3 mb-3">{{ $module->title }}</h1>

    @if ($module->content_type === 'text')
        <div style="white-space: pre-line">{{ $module->content }}</div>
    @elseif ($module->content_type === 'video')
        @php
            preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $module->content_url, $yt);
        @endphp
        @if (! empty($yt[1]))
            <div class="ratio ratio-16x9 mb-3">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $yt[1] }}" title="{{ $module->title }}"
                        allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe>
            </div>
            <div><a href="{{ $module->content_url }}" target="_blank" rel="noopener" class="small">Buka di YouTube</a></div>
        @else
            <p class="text-secondary">Materi ini berupa video.</p>
            <div><a href="{{ $module->content_url }}" target="_blank" rel="noopener" class="btn btn-brand">
                <i class="bi bi-play-circle me-1"></i> Buka video</a></div>
        @endif
    @else
        <p class="text-secondary">Materi ini berupa dokumen PDF.</p>
        <div><a href="{{ $module->content_url }}" target="_blank" rel="noopener" class="btn btn-brand">
            <i class="bi bi-file-earmark-pdf me-1"></i> Buka PDF</a></div>
    @endif
</div>

<div class="d-flex flex-wrap align-items-center gap-2">
    @if ($previous)
        <a href="{{ route('student.classrooms.modules.show', [$classroom, $previous]) }}" class="btn btn-outline-secondary">
            <i class="bi bi-chevron-left"></i> Sebelumnya
        </a>
    @endif

    <form action="{{ route('student.classrooms.modules.toggle', [$classroom, $module]) }}" method="POST">
        @csrf
        @if ($isDone)
            <button class="btn btn-outline-success"><i class="bi bi-check-circle-fill me-1"></i> Selesai (klik untuk batalkan)</button>
        @else
            <button class="btn btn-success"><i class="bi bi-check2-circle me-1"></i> Tandai selesai</button>
        @endif
    </form>

    @if ($next)
        <a href="{{ route('student.classrooms.modules.show', [$classroom, $next]) }}" class="btn btn-outline-secondary ms-auto">
            Berikutnya <i class="bi bi-chevron-right"></i>
        </a>
    @endif
</div>
@endsection
