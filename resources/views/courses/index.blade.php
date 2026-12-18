@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('courses.create') }}" class="btn btn-success mb-3">Tambah Kursus</a>

    <div class="row">
        @forelse ($courses as $course)
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <span class="badge text-bg-primary">{{ $course->category->name ?? 'Tanpa kategori' }}</span>
                        <span class="badge text-bg-{{ $course->is_published ? 'success' : 'secondary' }}">
                            {{ $course->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                        <h5 class="mt-2">{{ $course->title }}</h5>
                        <p>{{ $course->description }}</p>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kursus ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada kursus.</p>
        @endforelse
    </div>
</div>
@endsection