@extends('layouts.lms')

@section('title', 'Pengumuman - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => $prefix, 'active' => 'stream'])

<div class="card card-body mb-4">
    <form action="{{ route($prefix . '.classrooms.stream.store', $classroom) }}" method="POST">
        @csrf
        <label for="body" class="form-label fw-semibold">
            {{ $prefix === 'instructor' ? 'Umumkan sesuatu ke kelas' : 'Tanya atau diskusi dengan kelas' }}
        </label>
        <textarea id="body" name="body" rows="3" class="form-control mb-2 @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
        @error('body') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
        <button class="btn btn-brand btn-sm">{{ $prefix === 'instructor' ? 'Kirim pengumuman' : 'Kirim' }}</button>
    </form>
</div>

@forelse ($posts as $post)
    <div class="card mb-3 {{ $post->is_announcement ? 'border-primary' : '' }}">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-circle fs-3 text-secondary"></i>
                <div class="me-auto">
                    <div class="fw-semibold lh-1">
                        {{ $post->user->name }}
                        @if ($post->is_announcement)
                            <span class="badge text-bg-primary ms-1">Pengumuman</span>
                        @endif
                    </div>
                    <small class="text-secondary">{{ $post->created_at->format('d/m/Y H:i') }}</small>
                </div>
                @if (auth()->id() === $classroom->teacher_id || auth()->id() === $post->user_id)
                    <form action="{{ route($prefix . '.classrooms.stream.destroy', [$classroom, $post]) }}" method="POST"
                          onsubmit="return confirm('Hapus kiriman ini beserta komentarnya?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </div>

            <div style="white-space: pre-line">{{ $post->body }}</div>

            @if ($post->replies->isNotEmpty())
                <hr>
                @foreach ($post->replies->sortBy('created_at') as $reply)
                    <div class="d-flex gap-2 mb-2">
                        <i class="bi bi-person-circle text-secondary"></i>
                        <div class="me-auto">
                            <span class="fw-semibold small">{{ $reply->user->name }}</span>
                            <small class="text-secondary ms-1">{{ $reply->created_at->format('d/m H:i') }}</small>
                            <div class="small" style="white-space: pre-line">{{ $reply->body }}</div>
                        </div>
                        @if (auth()->id() === $classroom->teacher_id || auth()->id() === $reply->user_id)
                            <form action="{{ route($prefix . '.classrooms.stream.destroy', [$classroom, $reply]) }}" method="POST"
                                  onsubmit="return confirm('Hapus komentar ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm text-danger p-0"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                    </div>
                @endforeach
            @endif

            <form action="{{ route($prefix . '.classrooms.stream.comment', [$classroom, $post]) }}" method="POST" class="d-flex gap-2 mt-3">
                @csrf
                <input type="text" name="body" class="form-control form-control-sm" placeholder="Tulis komentar..." required maxlength="1000">
                <button class="btn btn-sm btn-outline-secondary">Kirim</button>
            </form>
        </div>
    </div>
@empty
    <div class="card card-body text-secondary text-center">Belum ada pengumuman atau diskusi.</div>
@endforelse
@endsection
