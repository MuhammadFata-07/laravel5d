@csrf
<div class="mb-3">
    <label for="name" class="form-label">Nama kategori</label>
    <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror @error('slug') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
