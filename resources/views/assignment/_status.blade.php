{{-- Lencana status pengumpulan. Variabel: $submission (boleh null), $assignment --}}
@if (! $submission)
    @if ($assignment->isOverdue())
        <span class="badge text-bg-danger">Terlambat, belum dikirim</span>
    @else
        <span class="badge text-bg-secondary">Belum dikirim</span>
    @endif
@elseif ($submission->status === 'graded')
    <span class="badge text-bg-success">Dinilai: {{ $submission->score }}/{{ $assignment->max_points }}</span>
@elseif ($submission->status === 'returned')
    <span class="badge text-bg-warning">Perlu revisi</span>
@elseif ($submission->status === 'late')
    <span class="badge text-bg-danger">Dikirim terlambat</span>
@else
    <span class="badge text-bg-primary">Dikirim</span>
@endif
