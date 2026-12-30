@csrf
<div class="mb-3">
    <label for="title" class="form-label">Judul tugas</label>
    <input type="text" id="title" name="title" value="{{ old('title', $assignment->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="instructions" class="form-label">Instruksi</label>
    <textarea id="instructions" name="instructions" rows="5" class="form-control">{{ old('instructions', $assignment->instructions ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-7 mb-3">
        <label for="due_at" class="form-label">Tenggat (opsional)</label>
        <input type="datetime-local" id="due_at" name="due_at"
               value="{{ old('due_at', isset($assignment) && $assignment->due_at ? $assignment->due_at->format('Y-m-d\TH:i') : '') }}"
               class="form-control @error('due_at') is-invalid @enderror">
        @error('due_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5 mb-3">
        <label for="max_points" class="form-label">Nilai maksimal</label>
        <input type="number" id="max_points" name="max_points" min="1" max="1000"
               value="{{ old('max_points', $assignment->max_points ?? 100) }}"
               class="form-control @error('max_points') is-invalid @enderror">
        @error('max_points') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.classrooms.assignments.index', $classroom) }}" class="btn btn-outline-secondary">Batal</a>
