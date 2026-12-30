@csrf
<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul kursus</label>
    <input type="text" id="title" name="title" value="{{ old('title', $course->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="form-check mb-4">
    <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input"
           @checked(old('is_published', $course->is_published ?? false))>
    <label class="form-check-label" for="is_published">Terbitkan kursus (bisa dipakai membuat kelas)</label>
</div>

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">Batal</a>
