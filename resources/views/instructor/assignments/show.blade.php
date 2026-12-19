@extends('layouts.lms')

@section('title', $assignment->title)

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'assignments.index'])

<div class="card card-body mb-4">
    <div class="d-flex flex-wrap gap-2 align-items-start">
        <div class="me-auto">
            <h2 class="fs-5 fw-bold mb-1">{{ $assignment->title }}</h2>
            <div class="text-secondary small">
                Tenggat: {{ $assignment->due_at ? $assignment->due_at->format('d/m/Y H:i') : 'tanpa tenggat' }}
                · Nilai maksimal {{ $assignment->max_points }}
            </div>
        </div>
        <a href="{{ route('instructor.classrooms.assignments.edit', [$classroom, $assignment]) }}" class="btn btn-sm btn-outline-secondary">Ubah tugas</a>
    </div>
    @if ($assignment->instructions)
        <p class="mt-3 mb-0" style="white-space: pre-line">{{ $assignment->instructions }}</p>
    @endif
</div>

<h2 class="fs-5 fw-bold mb-3">Pengumpulan siswa</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Siswa</th><th>Status</th><th>Dikirim</th><th>Nilai</th><th class="text-end">Opsi</th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    @php($submission = $submissions->get($student->id))
                    <tr>
                        <td class="fw-semibold">{{ $student->name }}</td>
                        <td>@include('assignment._status', ['submission' => $submission, 'assignment' => $assignment])</td>
                        <td class="text-secondary">{{ $submission && $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $submission && $submission->score !== null ? $submission->score : '-' }}</td>
                        <td class="text-end">
                            @if ($submission)
                                <a href="{{ route('instructor.classrooms.assignments.submissions.show', [$classroom, $assignment, $submission]) }}"
                                   class="btn btn-sm btn-brand">{{ $submission->status === 'graded' ? 'Lihat' : 'Periksa' }}</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
