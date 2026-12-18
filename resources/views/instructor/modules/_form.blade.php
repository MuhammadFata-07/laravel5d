@csrf
@php($type = old('content_type', $module->content_type ?? 'text'))

<div class="mb-3">
    <label for="title" class="form-label">Judul modul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $module->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <label for="content_type" class="form-label">Jenis modul</label>
        <select id="content_type" name="content_type" class="form-select">
            <option value="text" @selected($type === 'text')>Teks</option>
            <option value="video" @selected($type === 'video')>Video (link)</option>
            <option value="pdf" @selected($type === 'pdf')>PDF (link)</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="sort_order" class="form-label">Urutan</label>
        <input type="number" min="1" id="sort_order" name="sort_order"
               value="{{ old('sort_order', $module->sort_order ?? '') }}" placeholder="otomatis"
               class="form-control @error('sort_order') is-invalid @enderror">
        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3" id="field-text">
    <label for="content" class="form-label">Isi materi</label>
    <textarea id="content" name="content" rows="8"
              class="form-control @error('content') is-invalid @enderror">{{ old('content', $module->content ?? '') }}</textarea>
    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3" id="field-url">
    <label for="content_url" class="form-label">Link video / PDF</label>
    <input type="url" id="content_url" name="content_url" placeholder="https://"
           value="{{ old('content_url', $module->content_url ?? '') }}"
           class="form-control @error('content_url') is-invalid @enderror">
    @error('content_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>

@push('scripts')
<script>
    const typeSelect = document.getElementById('content_type');
    function toggleFields() {
        const isText = typeSelect.value === 'text';
        document.getElementById('field-text').style.display = isText ? '' : 'none';
        document.getElementById('field-url').style.display = isText ? 'none' : '';
    }
    typeSelect.addEventListener('change', toggleFields);
    toggleFields();
</script>
@endpush
