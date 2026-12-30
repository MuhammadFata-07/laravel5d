<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::whereHas('module.course', fn ($q) => $q->where('instructor_id', auth()->id()))
            ->with('module.course', 'remedialModule')
            ->withCount('questions')
            ->latest()
            ->get();

        return view('instructor.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $modules = $this->ownModules();

        return view('instructor.quizzes.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $quiz = Quiz::create($data);

        return redirect()->route('instructor.quizzes.show', $quiz)
            ->with('success', 'Kuis dibuat. Sekarang tambahkan soalnya.');
    }

    public function show(Quiz $quiz)
    {
        $this->own($quiz);
        $quiz->load('module.course', 'remedialModule', 'questions');

        $attempts = $quiz->attempts()->with('user')->latest('taken_at')->take(20)->get();

        return view('instructor.quizzes.show', compact('quiz', 'attempts'));
    }

    public function edit(Quiz $quiz)
    {
        $this->own($quiz);
        $modules = $this->ownModules();

        return view('instructor.quizzes.edit', compact('quiz', 'modules'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->own($quiz);
        $quiz->update($this->validated($request));

        return redirect()->route('instructor.quizzes.show', $quiz)->with('success', 'Kuis diubah.');
    }

    public function destroy(Quiz $quiz)
    {
        $this->own($quiz);
        $quiz->delete();

        return redirect()->route('instructor.quizzes.index')->with('success', 'Kuis dihapus.');
    }

    private function ownModules()
    {
        return Module::whereHas('course', fn ($q) => $q->where('instructor_id', auth()->id()))
            ->with('course')
            ->orderBy('course_id')
            ->orderBy('sort_order')
            ->get();
    }

    private function own(Quiz $quiz): void
    {
        $quiz->loadMissing('module.course');
        abort_unless($quiz->module->course->instructor_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $ownIds = $this->ownModules()->pluck('id')->all();

        $data = $request->validate([
            'module_id' => ['required', Rule::in($ownIds)],
            'remedial_module_id' => ['nullable', Rule::in($ownIds)],
            'title' => 'required|max:150',
            'passing_score' => 'required|integer|min:1|max:100',
        ], [
            'module_id.required' => 'Pilih modul tempat kuis ini berada.',
            'module_id.in' => 'Modul tidak valid.',
            'remedial_module_id.in' => 'Modul remedial tidak valid.',
            'title.required' => 'Judul kuis wajib diisi.',
            'passing_score.required' => 'Nilai lulus wajib diisi.',
        ]);

        // Modul remedial harus berasal dari kursus yang sama dengan modul kuis
        if (! empty($data['remedial_module_id'])) {
            $sameCourse = Module::where('id', $data['module_id'])->value('course_id')
                === Module::where('id', $data['remedial_module_id'])->value('course_id');

            if (! $sameCourse) {
                abort(back()->withInput()->withErrors(['remedial_module_id' => 'Modul remedial harus dari kursus yang sama.']));
            }
        } else {
            $data['remedial_module_id'] = null;
        }

        return $data;
    }
}
