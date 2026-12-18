@extends('layouts.lms')

@section('title', 'Kategori')

@section('content')
<div class="d-flex align-items-center mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kategori</h1>
    <a href="{{ route('instructor.categories.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Tambah kategori
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th style="width: 60px">#</th><th>Nama</th><th>Slug</th><th>Kursus</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-secondary">{{ $category->slug }}</td>
                        <td>{{ $category->courses_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('instructor.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <form action="{{ route('instructor.categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini? Kursus di dalamnya tidak ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
