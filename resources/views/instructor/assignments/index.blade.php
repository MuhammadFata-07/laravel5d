@extends('layouts.lms')

@section('title', 'Tugas - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'assignments.index'])

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Tugas ({{ $assignments->count() }})</h2>
    <a href="{{ route('instructor.classrooms.assignments.create', $classroom) }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Buat tugas
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Judul</th><th>Tenggat</th><th>Terkumpul</th><th>Dinilai</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($assignments as $assignment)
                    <tr>
                        <td class="fw-semibold">{{ $assignment->title }}</td>
                        <td>{{ $assignment->due_at ? $assignment->due_at->format('d/m/Y H:i') : 'Tanpa tenggat' }}</td>
                        <td>{{ $assignment->submitted_count }}/{{ $studentCount }}</td>
                        <td>{{ $assignment->graded_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('instructor.classrooms.assignments.show', [$classroom, $assignment]) }}" class="btn btn-sm btn-brand">Buka</a>
                            <a href="{{ route('instructor.classrooms.assignments.edit', [$classroom, $assignment]) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
