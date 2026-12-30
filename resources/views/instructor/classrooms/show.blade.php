@extends('layouts.lms')

@section('title', $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'show'])

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card card-body h-100">
            <div class="text-secondary small mb-1">Kode kelas</div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="code-chip fs-4" id="class-code">{{ $classroom->code }}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="copy-code"><i class="bi bi-clipboard"></i> Salin</button>
            </div>
            <p class="text-secondary small">Bagikan kode ini ke siswa. Mereka memasukkannya di menu Kelasku.</p>
            <div class="mt-auto">
                <a href="{{ route('instructor.classrooms.edit', $classroom) }}" class="btn btn-sm btn-outline-secondary">Ubah kelas</a>
                <form action="{{ route('instructor.classrooms.code', $classroom) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Ganti kode kelas? Kode lama tidak berlaku lagi.')">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Buat ulang kode</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-body h-100">
            <div class="text-secondary small mb-1">Deskripsi</div>
            <p class="mb-3">{{ $classroom->description ?: 'Belum ada deskripsi.' }}</p>
            <div class="text-secondary small">
                {{ $classroom->course->modules->count() }} modul · {{ $students->count() }} siswa
            </div>
        </div>
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Anggota kelas ({{ $students->count() }})</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Email</th><th style="min-width: 160px">Progress</th><th>Status</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->name }}</td>
                        <td class="text-secondary">{{ $student->email }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1"><div class="progress-bar" style="width: {{ $student->pivot->progress_percent }}%"></div></div>
                                <small>{{ $student->pivot->progress_percent }}%</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $student->pivot->status === 'completed' ? 'success' : 'primary' }}">
                                {{ $student->pivot->status === 'completed' ? 'Selesai' : 'Aktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('instructor.classrooms.students.destroy', [$classroom, $student]) }}" method="POST"
                                  onsubmit="return confirm('Keluarkan {{ $student->name }} dari kelas?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Keluarkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada siswa. Bagikan kode kelas supaya mereka bergabung.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('copy-code').addEventListener('click', function () {
        navigator.clipboard.writeText(document.getElementById('class-code').textContent.trim());
        this.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
    });
</script>
@endpush
