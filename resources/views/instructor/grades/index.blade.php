@extends('layouts.lms')

@section('title', 'Nilai - ' . $classroom->name)

@section('content')
@include('classroom._header', ['prefix' => 'instructor', 'active' => 'grades'])

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Rekap nilai</h2>
    <a href="{{ route('instructor.classrooms.grades.pdf', $classroom) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-2">
        <i class="bi bi-file-earmark-pdf me-1"></i> Laporan PDF
    </a>
    <a href="{{ route('instructor.classrooms.grades.export', $classroom) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-download me-1"></i> Ekspor CSV
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0 text-nowrap">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Progress</th>
                    @foreach ($assignments as $assignment)
                        <th title="{{ $assignment->title }}">{{ \Illuminate\Support\Str::limit($assignment->title, 18) }}<div class="fw-normal text-secondary">/{{ $assignment->max_points }}</div></th>
                    @endforeach
                    @foreach ($quizzes as $quiz)
                        <th title="{{ $quiz->title }}"><i class="bi bi-patch-question"></i> {{ \Illuminate\Support\Str::limit($quiz->title, 14) }}</th>
                    @endforeach
                    <th>Rata-rata tugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['student']->name }}</td>
                        <td>{{ $row['progress'] }}%</td>
                        @foreach ($row['cells'] as $cell)
                            <td>
                                @if ($cell['score'] !== null)
                                    <span class="fw-semibold">{{ $cell['score'] }}</span>
                                @elseif ($cell['status'] === 'none')
                                    <span class="text-secondary">-</span>
                                @else
                                    <span class="badge bg-body-secondary text-body border">{{ \App\Services\GradebookService::statusLabel($cell['status']) }}</span>
                                @endif
                            </td>
                        @endforeach
                        @foreach ($row['quizzes'] as $cell)
                            <td>
                                @if ($cell['best'] === null)
                                    <span class="text-secondary">-</span>
                                @else
                                    <span class="{{ $cell['passed'] ? 'text-success' : 'text-danger' }} fw-semibold">{{ $cell['best'] }}</span>
                                @endif
                            </td>
                        @endforeach
                        <td class="fw-semibold">{{ $row['average'] !== null ? $row['average'] . '%' : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ 3 + $assignments->count() + $quizzes->count() }}" class="text-center text-secondary py-4">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="text-secondary small mt-2">Nilai kuis adalah skor terbaik. Hijau berarti lulus, merah belum lulus.</p>
@endsection
