@csrf
@php($grouped = $modules->groupBy(fn ($m) => $m->course->title))

<div class="mb-3">
    <label for="module_id" class="form-label">Modul tempat kuis</label>
    <select id="module_id" name="module_id" class="form-select @error('module_id') is-invalid @enderror">
        <option value="">-- pilih modul --</option>
        @foreach ($grouped as $courseTitle => $items)
            <optgroup label="{{ $courseTitle }}">
                @foreach ($items as $module)
                    <option value="{{ $module->id }}" @selected(old('module_id', $quiz->module_id ?? '') == $module->id)>
                        {{ $module->sort_order }}. {{ $module->title }}
                    </option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    @error('module_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul kuis</label>
    <input type="text" id="title" name="title" value="{{ old('title', $quiz->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="passing_score" class="form-label">Nilai lulus (1-100)</label>
        <input type="number" id="passing_score" name="passing_score" min="1" max="100"
               value="{{ old('passing_score', $quiz->passing_score ?? 70) }}"
               class="form-control @error('passing_score') is-invalid @enderror">
        @error('passing_score') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label for="remedial_module_id" class="form-label">Modul remedial (jika tidak lulus)</label>
        <select id="remedial_module_id" name="remedial_module_id" class="form-select @error('remedial_module_id') is-invalid @enderror">
            <option value="">-- tidak ada (arahkan ke modul kuis) --</option>
            @foreach ($grouped as $courseTitle => $items)
                <optgroup label="{{ $courseTitle }}">
                    @foreach ($items as $module)
                        <option value="{{ $module->id }}" @selected(old('remedial_module_id', $quiz->remedial_module_id ?? '') == $module->id)>
                            {{ $module->sort_order }}. {{ $module->title }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('remedial_module_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Harus dari kursus yang sama dengan modul kuis.</div>
    </div>
</div>

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.quizzes.index') }}" class="btn btn-outline-secondary">Batal</a>
