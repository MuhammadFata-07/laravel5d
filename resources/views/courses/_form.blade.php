@csrf
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<label class="form-label">Kategori</label>
<select name="category_id" class="form-select mb-3">
    <option value="">-- pilih --</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id ?? '') == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label class="form-label">Judul</label>
<input type="text" name="title" class="form-control mb-3" value="{{ old('title', $course->title ?? '') }}">

<label class="form-label">Deskripsi</label>
<textarea name="description" class="form-control mb-3">{{ old('description', $course->description ?? '') }}</textarea>

<div class="form-check mb-3">
    <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input"
           @checked(old('is_published', $course->is_published ?? false))>
    <label class="form-check-label" for="is_published">Terbitkan</label>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('courses.index') }}" class="btn btn-secondary">Batal</a>