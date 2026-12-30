@extends('layouts.lms')

@section('title', 'Analitik')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="page-title fs-3 mb-0 me-auto">Analitik belajar</h1>
    @if ($classrooms->isNotEmpty())
        <form action="{{ route('instructor.analytics.index') }}" method="GET">
            <select name="classroom" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach ($classrooms as $item)
                    <option value="{{ $item->id }}" @selected($classroom && $classroom->id === $item->id)>{{ $item->name }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

@if (! $classroom)
    <div class="card card-body text-secondary">Belum ada kelas untuk dianalisis. Buat kelas dulu di menu Kelas.</div>
@else
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-people"></i></div>
            <div><div class="num">{{ $summary['students'] }}</div><div class="lbl">Siswa</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="num">{{ $summary['avgProgress'] }}%</div><div class="lbl">Rata-rata progress</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-patch-check"></i></div>
            <div><div class="num">{{ $summary['completed'] }}</div><div class="lbl">Selesai kursus</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-clipboard-check"></i></div>
            <div><div class="num">{{ $summary['toGrade'] }}</div><div class="lbl">Perlu dinilai</div></div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card card-body h-100">
                <h2 class="fs-6 fw-bold mb-3">Progress per siswa (%)</h2>
                @if ($progress->isEmpty())
                    <div class="text-secondary small">Belum ada siswa.</div>
                @else
                    <canvas id="chart-progress" height="{{ max(120, $progress->count() * 38) }}"></canvas>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-body h-100">
                <h2 class="fs-6 fw-bold mb-3">Rata-rata nilai per tugas (%)</h2>
                @if ($assignmentStats->isEmpty())
                    <div class="text-secondary small">Belum ada tugas.</div>
                @else
                    <canvas id="chart-assignments" height="{{ max(120, $assignmentStats->count() * 50) }}"></canvas>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body pb-0"><h2 class="fs-6 fw-bold mb-3">Pengumpulan tugas</h2></div>
                <table class="table align-middle mb-0">
                    <thead><tr><th>Tugas</th><th>Terkumpul</th><th>Rata-rata</th></tr></thead>
                    <tbody>
                        @forelse ($assignmentStats as $row)
                            <tr>
                                <td>{{ $row['title'] }}</td>
                                <td>{{ $row['submitted'] }}/{{ $row['total'] }}</td>
                                <td>{{ $row['average'] !== null ? $row['average'] . '%' : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-secondary text-center py-3">Belum ada tugas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body pb-0"><h2 class="fs-6 fw-bold mb-3">Kelulusan kuis</h2></div>
                <table class="table align-middle mb-0">
                    <thead><tr><th>Kuis</th><th>Peserta</th><th>Lulus</th><th>Rata-rata skor</th></tr></thead>
                    <tbody>
                        @forelse ($quizStats as $row)
                            <tr>
                                <td>{{ $row['title'] }}</td>
                                <td>{{ $row['takers'] }}</td>
                                <td>{{ $row['passRate'] !== null ? $row['passRate'] . '%' : '-' }}</td>
                                <td>{{ $row['average'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-secondary text-center py-3">Belum ada kuis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <h2 class="fs-5 fw-bold mb-3">Siswa yang perlu perhatian</h2>
    @forelse ($attention as $item)
        <div class="card card-body mb-2 py-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <i class="bi bi-exclamation-triangle text-warning fs-5"></i>
                <span class="fw-semibold me-auto">{{ $item['student']->name }}</span>
                @foreach ($item['reasons'] as $reason)
                    <span class="badge text-bg-warning">{{ $reason }}</span>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card card-body text-secondary"><i class="bi bi-emoji-smile me-1"></i> Semua siswa terlihat baik-baik saja.</div>
    @endforelse
@endif
@endsection

@if ($classroom)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const css = getComputedStyle(document.documentElement);
    const accent = css.getPropertyValue('--accent').trim();
    const ink = css.getPropertyValue('--muted').trim();
    const line = css.getPropertyValue('--line').trim();
    Chart.defaults.color = ink;
    Chart.defaults.borderColor = line;
    Chart.defaults.font.family = 'Nunito, system-ui, sans-serif';

    function bar(id, labels, data) {
        const el = document.getElementById(id);
        if (!el) return;
        new Chart(el, {
            type: 'bar',
            data: { labels: labels, datasets: [{ data: data, backgroundColor: accent, borderRadius: 4, maxBarThickness: 22 }] },
            options: {
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { min: 0, max: 100, grid: { color: line } }, y: { grid: { display: false } } }
            }
        });
    }

    bar('chart-progress', @json($progress->pluck('name')), @json($progress->pluck('value')));
    bar('chart-assignments', @json($assignmentStats->pluck('title')), @json($assignmentStats->map(fn ($a) => $a['average'] ?? 0)));
</script>
@endpush
@endif
