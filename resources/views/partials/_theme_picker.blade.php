<div class="dropdown">
    <button type="button" class="btn-icon" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Tampilan" title="Tampilan">
        <i class="bi bi-palette"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 260px">
        <div class="small text-secondary mb-2">Mode</div>
        <div class="btn-group w-100 mb-3" role="group">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-mode="light"><i class="bi bi-sun"></i> Terang</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-mode="dark"><i class="bi bi-moon-stars"></i> Gelap</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-mode="system"><i class="bi bi-circle-half"></i> Otomatis</button>
        </div>
        <div class="small text-secondary mb-2">Warna tema</div>
        <div class="d-flex gap-2 flex-wrap">
            @foreach (['teal' => '#0f766e', 'indigo' => '#4f46e5', 'slate' => '#334155', 'rose' => '#e11d48', 'amber' => '#b45309', 'green' => '#15803d'] as $name => $hex)
                <button type="button" class="swatch" data-accent="{{ $name }}" title="{{ ucfirst($name) }}" style="--sw: {{ $hex }}"></button>
            @endforeach
        </div>
        <div class="small text-secondary mt-3 mb-0">Tersimpan di browser ini.</div>
    </div>
</div>
