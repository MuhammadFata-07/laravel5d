<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        $this->own($quiz);

        return view('instructor.questions.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $this->own($quiz);
        $quiz->questions()->create($this->validated($request));

        return redirect()->route('instructor.quizzes.show', $quiz)->with('success', 'Soal ditambahkan.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        $this->own($quiz);

        return view('instructor.questions.edit', compact('quiz', 'question'));
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        $this->own($quiz);
        $question->update($this->validated($request));

        return redirect()->route('instructor.quizzes.show', $quiz)->with('success', 'Soal diubah.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        $this->own($quiz);
        $question->delete();

        return redirect()->route('instructor.quizzes.show', $quiz)->with('success', 'Soal dihapus.');
    }

    private function own(Quiz $quiz): void
    {
        $quiz->loadMissing('module.course');
        abort_unless($quiz->module->course->instructor_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'question_text' => 'required',
            'options' => 'required|array',
            'options.0' => 'required|string|max:255',
            'options.1' => 'required|string|max:255',
            'options.2' => 'nullable|string|max:255',
            'options.3' => 'nullable|string|max:255',
            'correct' => 'required|integer|between:0,3',
            'weight' => 'required|integer|min:1|max:10',
        ], [
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'options.0.required' => 'Pilihan A wajib diisi.',
            'options.1.required' => 'Pilihan B wajib diisi.',
            'correct.required' => 'Tandai jawaban yang benar.',
        ]);

        $raw = array_map(fn ($o) => trim((string) $o), $request->input('options'));
        $correct = (int) $request->input('correct');

        if (($raw[$correct] ?? '') === '') {
            abort(back()->withInput()->withErrors(['correct' => 'Jawaban benar harus berupa pilihan yang terisi.']));
        }

        $options = array_values(array_filter($raw, fn ($o) => $o !== ''));

        if (count($options) !== count(array_unique($options))) {
            abort(back()->withInput()->withErrors(['options' => 'Pilihan jawaban tidak boleh sama.']));
        }

        return [
            'question_text' => $request->input('question_text'),
            'options' => $options,
            'correct_answer' => $raw[$correct],
            'weight' => (int) $request->input('weight'),
        ];
    }
}
