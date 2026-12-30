@extends('layouts.lms')

@section('title', 'Pengguna')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Kelola pengguna</h1>
    <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
        <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto">
            <option value="">Semua peran</option>
            @foreach (['admin' => 'Admin', 'instructor' => 'Pengajar', 'student' => 'Siswa'] as $value => $label)
                <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-outline-secondary" aria-label="Cari"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('admin.reports.users') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-pdf me-1"></i> PDF</a>
    <a href="{{ route('admin.users.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th class="text-end">Opsi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td><span class="badge border bg-body-secondary text-body">{{ ['admin' => 'Admin', 'instructor' => 'Pengajar', 'student' => 'Siswa'][$user->role] ?? $user->role }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            @if ($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus {{ $user->name }}? Kelas dan data belajarnya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
