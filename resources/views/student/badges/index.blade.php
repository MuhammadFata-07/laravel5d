@extends('layouts.lms')

@section('title', 'Badge dan poin')

@section('content')
<h1 class="page-title fs-3 mb-4">Badge dan poin</h1>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card stat h-100">
            <div class="icon amber"><i class="bi bi-star-fill"></i></div>
            <div><div class="num">{{ $points }}</div><div class="lbl">Total poin</div></div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card card-body h-100 justify-content-center">
            @if ($next)
                <div class="d-flex justify-content-between small mb-1">
                    <span>Menuju badge <strong>{{ $next->name }}</strong></span>
                    <span>{{ $points }}/{{ $next->points_required }}</span>
                </div>
                <div class="progress"><div class="progress-bar" style="width: {{ min(100, $points / max(1, $next->points_required) * 100) }}%"></div></div>
            @else
                <div class="text-success fw-semibold"><i class="bi bi-trophy-fill"></i> Semua badge sudah kamu dapatkan!</div>
            @endif
            <div class="text-secondary small mt-2">Poin didapat dari tugas yang dinilai, lulus kuis, dan menyelesaikan kursus.</div>
        </div>
    </div>
</div>

<h2 class="fs-5 fw-bold mb-3">Koleksi badge</h2>
<div class="row g-3 mb-4">
    @foreach ($badges as $badge)
        @php($isEarned = $earned->has($badge->id))
        <div class="col-6 col-lg-3">
            <div class="card card-body text-center h-100 {{ $isEarned ? '' : 'opacity-50' }}">
                <i class="bi {{ $isEarned ? 'bi-award-fill text-warning' : 'bi-lock' }} display-5"></i>
                <div class="fw-bold mt-2">{{ $badge->name }}</div>
                <div class="text-secondary small">{{ $badge->description }}</div>
                <div class="small mt-1">{{ $badge->points_required }} poin</div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="fs-5 fw-bold mb-3">Papan peringkat</h2>
<div class="card">
    <table class="table align-middle mb-0">
        <tbody>
            @foreach ($leaders as $leader)
                <tr class="{{ $leader->user_id === auth()->id() ? 'table-primary' : '' }}">
                    <td style="width: 50px" class="fw-bold">{{ $loop->iteration }}</td>
                    <td>{{ $leader->user->name }} @if ($leader->user_id === auth()->id()) <span class="badge text-bg-primary">Kamu</span> @endif</td>
                    <td class="text-end fw-semibold">{{ $leader->total_points }} poin</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
