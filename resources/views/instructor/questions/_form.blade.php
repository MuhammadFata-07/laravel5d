@csrf
@php
    $existing = isset($question) ? $question->options : [];
    $correctIndex = isset($question) ? array_search($question->correct_answer, $existing) : 0;
    $correctIndex = old('correct', $correctIndex === false ? 0 : $correctIndex);
@endphp

<div class="mb-3">
    <label for="question_text" class="form-label">Pertanyaan</label>
    <textarea id="question_text" name="question_text" rows="3"
              class="form-control @error('question_text') is-invalid @enderror">{{ old('question_text', $question->question_text ?? '') }}</textarea>
    @error('question_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Pilihan jawaban (minimal 2, tandai yang benar)</label>
    @foreach (range(0, 3) as $i)
        <div class="input-group mb-2">
            <div class="input-group-text">
                <input type="radio" name="correct" value="{{ $i }}" class="form-check-input mt-0" @checked((int) $correctIndex === $i)>
            </div>
            <span class="input-group-text">{{ chr(65 + $i) }}</span>
            <input type="text" name="options[{{ $i }}]" value="{{ old('options.' . $i, $existing[$i] ?? '') }}"
                   class="form-control @error('options.' . $i) is-invalid @enderror">
        </div>
        @error('options.' . $i) <div class="text-danger small mb-2">{{ $message }}</div> @enderror
    @endforeach
    @error('options') <div class="text-danger small">{{ $message }}</div> @enderror
    @error('correct') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

<div class="mb-4" style="max-width: 200px">
    <label for="weight" class="form-label">Bobot</label>
    <input type="number" id="weight" name="weight" min="1" max="10"
           value="{{ old('weight', $question->weight ?? 1) }}" class="form-control">
</div>

<button class="btn btn-brand">Simpan</button>
<a href="{{ route('instructor.quizzes.show', $quiz) }}" class="btn btn-outline-secondary">Batal</a>
