{{-- Kotak pencarian sederhana. Variabel: $action (URL), $placeholder --}}
<form action="{{ $action }}" method="GET" class="d-flex gap-2" style="max-width: 360px">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="{{ $placeholder ?? 'Cari...' }}">
    <button class="btn btn-sm btn-outline-secondary" aria-label="Cari"><i class="bi bi-search"></i></button>
    @if (request('q'))
        <a href="{{ $action }}" class="btn btn-sm btn-outline-secondary" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></a>
    @endif
</form>
