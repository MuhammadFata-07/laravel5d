{{--
    Kartu kelas. Variabel: $classroom, $href, $subtitle,
    opsional: $progress (angka), $studentsCount, $showCode (bool)
--}}
<div class="card class-tile cc-{{ $classroom->id % 8 }} h-100">
    <div class="tile-banner"><span class="tile-initial">{{ mb_strtoupper(mb_substr($classroom->name, 0, 1)) }}</span></div>
    <div class="card-body">
        <h3 class="fs-6 fw-bold mb-1">
            <a href="{{ $href }}" class="stretched-link text-decoration-none text-reset">{{ $classroom->name }}</a>
        </h3>
        <div class="text-secondary small mb-3">{{ $subtitle }}</div>

        @isset($progress)
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-secondary">Progress</span><span class="fw-semibold">{{ $progress }}%</span>
            </div>
            <div class="progress"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>
        @endisset

        @if (! empty($showCode))
            <span class="code-chip">{{ $classroom->code }}</span>
        @endif
        @isset($studentsCount)
            <span class="text-secondary small ms-1"><i class="bi bi-people"></i> {{ $studentsCount }} siswa</span>
        @endisset
        @unless ($classroom->is_active)
            <span class="badge text-bg-secondary ms-1">Ditutup</span>
        @endunless
    </div>
</div>
