<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\PointsService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->member($classroom);
        $classroom->load('course.modules', 'teacher');

        $quizzes = Quiz::whereIn('module_id', $classroom->course->modules->pluck('id'))
            ->with('module', 'remedialModule')
            ->withCount('questions')
            ->get();

        $attempts = QuizAttempt::where('user_id', auth()->id())
            ->whereIn('quiz_id', $quizzes->pluck('id'))
            ->orderBy('taken_at')
            ->get()
            ->groupBy('quiz_id');

        return view('student.quizzes.index', compact('classroom', 'quizzes', 'attempts'));
    }

    public function show(Classroom $classroom, Quiz $quiz)
    {
        $this->member($classroom);
        $this->belongs($classroom, $quiz);
        $classroom->load('course', 'teacher');
        $quiz->load('module', 'questions');

        return view('student.quizzes.show', compact('classroom', 'quiz'));
    }

    public function submit(Request $request, Classroom $classroom, Quiz $quiz)
    {
        $this->member($classroom);
        $this->belongs($classroom, $quiz);
        $quiz->load('questions');

        abort_if($quiz->questions->isEmpty(), 404);

        $answers = (array) $request->input('answers', []);

        foreach ($quiz->questions as $question) {
            if (! isset($answers[$question->id]) || $answers[$question->id] === '') {
                return back()->withInput()->with('error', 'Jawab semua soal dulu sebelum mengirim.');
            }
        }

        $totalWeight = $quiz->questions->sum('weight');
        $gotWeight = 0;
        $review = [];

        foreach ($quiz->questions as $question) {
            $chosen = $answers[$question->id];
            $isCorrect = $chosen === $question->correct_answer;

            if ($isCorrect) {
                $gotWeight += $question->weight;
            }

            $review[$question->id] = [
                'question' => $question->question_text,
                'chosen' => $chosen,
                'correct' => $question->correct_answer,
                'is_correct' => $isCorrect,
            ];
        }

        $score = (int) round($gotWeight / $totalWeight * 100);
        $passed = $score >= $quiz->passing_score;

        $alreadyPassed = QuizAttempt::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->where('is_passed', true)
            ->exists();

        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'is_passed' => $passed,
            'taken_at' => now(),
        ]);

        // Poin untuk kelulusan pertama pada kuis ini
        if ($passed && ! $alreadyPassed) {
            PointsService::award(auth()->user(), 20);
        }

        return redirect()
            ->route('student.classrooms.quizzes.result', [$classroom, $quiz, $attempt])
            ->with('review', $review);
    }

    public function result(Classroom $classroom, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->member($classroom);
        $this->belongs($classroom, $quiz);
        abort_unless($attempt->user_id === auth()->id() && $attempt->quiz_id === $quiz->id, 404);

        $classroom->load('course', 'teacher');
        $quiz->load('module', 'remedialModule');

        // Pembelajaran adaptif: kalau tidak lulus, arahkan ke modul remedial
        // (atau ke modul tempat kuis ini kalau remedial belum diatur)
        $recommended = $attempt->is_passed ? null : ($quiz->remedialModule ?? $quiz->module);

        return view('student.quizzes.result', [
            'classroom' => $classroom,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'recommended' => $recommended,
            'review' => session('review'),
        ]);
    }

    private function member(Classroom $classroom): void
    {
        $joined = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();

        abort_unless($joined, 403, 'Kamu belum bergabung di kelas ini.');
    }

    private function belongs(Classroom $classroom, Quiz $quiz): void
    {
        $quiz->loadMissing('module');
        abort_unless($quiz->module->course_id === $classroom->course_id, 404);
    }
}
