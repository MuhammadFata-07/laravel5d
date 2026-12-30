@csrf
@isset($courses)
    <div class="mb-3">
        <label for="course_id" class="form-label">Kursus</label>
        <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror">
            <option value="">-- pilih kursus --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->title }}</option>
            @endforeach
        </select>
        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($courses->isEmpty())
            <div class="form-text text-danger">Belum ada kursus yang terbit. Terbitkan kursus dulu di menu Kursus.</div>
        @endif
    </div>
@else
    <div class="mb-3">
        <label class="form-label">Kursus</label>
        <input type="text" class="form-control" value="{{ $classroom->course->title }}" disabled>
        <div class="form-text">Kursus tidak bisa diganti setelah kelas dibuat.</div>
    </div>
@endisset

<div class="mb-3">
    <label for="name" class="form-label">Nama kelas</label>
    <input type="text" id="name" name="name" value="{{ old('name', $classroom->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $classroom->description ?? '') }}</textarea>
</div>

@isset($classroom)
    <div class="form-check mb-4">
        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
               @checked(old('is_active', $classroom->is_active))>
        <label class="form-check-label" for="is_active">Kelas aktif (siswa baru bisa bergabung)</label>
    </div>
@endisset

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.classrooms.index') }}" class="btn btn-outline-secondary">Batal</a>
