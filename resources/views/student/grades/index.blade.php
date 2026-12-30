@extends('layouts.lms')

@section('title', 'Nilai - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'student', 'active' => 'grades'])

<div class="d-flex justify-content-end mb-2">
    <a href="{{ route('student.classrooms.grades.pdf', $classroom) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-file-earmark-pdf me-1"></i> Unduh rapor PDF
    </a>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat"><div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div><div class="num">{{ $row['progress'] }}%</div><div class="lbl">Progress</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat"><div class="icon"><i class="bi bi-clipboard-check"></i></div>
        <div><div class="num">{{ $row['average'] !== null ? $row['average'] . '%' : '-' }}</div><div class="lbl">Rata-rata tugas</div></div></div></div>
</div>

<h2 class="fs-5 fw-bold mb-3">Tugas</h2>
<div class="card mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tugas</th><th>Status</th><th>Nilai</th><th>Komentar</th></tr></thead>
            <tbody>
                @forelse ($row['cells'] as $cell)
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('student.classrooms.assignments.show', [$classroom, $cell['assignment']]) }}" class="text-decoration-none">{{ $cell['assignment']->title }}</a>
                        </td>
                        <td>@include('assignment._status', ['submission' => $cell['submission'], 'assignment' => $cell['assignment']])</td>
                        <td>{{ $cell['score'] !== null ? $cell['score'] . '/' . $cell['assignment']->max_points : '-' }}</td>
                        <td class="small text-secondary">{{ $cell['submission']->feedback ?? '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Kuis</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kuis</th><th>Skor terbaik</th><th>Hasil</th></tr></thead>
            <tbody>
                @forelse ($row['quizzes'] as $cell)
                    <tr>
                        <td class="fw-semibold">{{ $cell['quiz']->title }}</td>
                        <td>{{ $cell['best'] ?? '-' }}</td>
                        <td>
                            @if ($cell['best'] === null)
                                <span class="badge bg-body-secondary text-body border">Belum dikerjakan</span>
                            @else
                                <span class="badge text-bg-{{ $cell['passed'] ? 'success' : 'danger' }}">{{ $cell['passed'] ? 'Lulus' : 'Belum lulus' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada kuis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
