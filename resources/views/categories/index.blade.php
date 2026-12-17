@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title me-auto">Kategori Kursus</h3>
            <a href="{{ route('categories.create') }}" class="btn btn-sm btn-success">Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <tr><th>#</th><th>Nama</th><th>Slug</th><th>Opsi</th></tr>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Belum ada kategori.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</div>
@endsection