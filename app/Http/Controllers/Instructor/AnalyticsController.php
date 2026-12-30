<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Submission;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $classrooms = auth()->user()->taughtClassrooms()->with('course')->orderBy('name')->get();
        $classroom = $classrooms->firstWhere('id', (int) $request->query('classroom')) ?? $classrooms->first();

        if (! $classroom) {
            return view('instructor.analytics.index', ['classrooms' => $classrooms, 'classroom' => null]);
        }

        $students = $classroom->students()->orderBy('name')->get();
        $assignments = $classroom->assignments()->orderBy('created_at')->orderBy('id')->get();
        $submissions = Submission::whereIn('assignment_id', $assignments->pluck('id'))->get();

        // Progress per siswa
        $progress = $students->map(fn ($s) => ['name' => $s->name, 'value' => $s->pivot->progress_percent]);

        // Pengumpulan dan rata-rata nilai per tugas
        $assignmentStats = $assignments->map(function ($a) use ($submissions, $students) {
            $mine = $submissions->where('assignment_id', $a->id);
            $graded = $mine->where('status', 'graded');

            return [
                'title' => $a->title,
                'submitted' => $mine->count(),
                'total' => $students->count(),
                'average' => $graded->isEmpty() ? null : (int) round($graded->avg('score') / max(1, $a->max_points) * 100),
            ];
        });

        // Kelulusan per kuis
        $quizzes = Quiz::whereIn('module_id', $classroom->course->modules()->pluck('id'))->orderBy('id')->get();
        $attempts = QuizAttempt::whereIn('quiz_id', $quizzes->pluck('id'))
            ->whereIn('user_id', $students->pluck('id'))
            ->get();

        $quizStats = $quizzes->map(function ($quiz) use ($attempts) {
            $mine = $attempts->where('quiz_id', $quiz->id);
            $takers = $mine->pluck('user_id')->unique();
            $passers = $mine->where('is_passed', true)->pluck('user_id')->unique();

            return [
                'title' => $quiz->title,
                'takers' => $takers->count(),
                'passRate' => $takers->isEmpty() ? null : (int) round($passers->count() / $takers->count() * 100),
                'average' => $mine->isEmpty() ? null : (int) round($mine->avg('score')),
            ];
        });

        // Siswa yang perlu perhatian
        $overdue = $assignments->filter(fn ($a) => $a->due_at && $a->due_at->isPast());
        $attention = $students->map(function ($student) use ($overdue, $submissions) {
            $reasons = [];

            if ($student->pivot->progress_percent < 30) {
                $reasons[] = 'Progress rendah (' . $student->pivot->progress_percent . '%)';
            }

            $missing = $overdue->filter(fn ($a) => ! $submissions
                ->where('assignment_id', $a->id)->where('user_id', $student->id)->count())->count();
            if ($missing > 0) {
                $reasons[] = $missing . ' tugas lewat tenggat belum dikirim';
            }

            return ['student' => $student, 'reasons' => $reasons];
        })->filter(fn ($item) => $item['reasons'])->values();

        $graded = $submissions->where('status', 'graded');
        $summary = [
            'students' => $students->count(),
            'avgProgress' => $students->isEmpty() ? 0 : (int) round($students->avg(fn ($s) => $s->pivot->progress_percent)),
            'completed' => $students->filter(fn ($s) => $s->pivot->status === 'completed')->count(),
            'toGrade' => $submissions->whereIn('status', ['submitted', 'late'])->count(),
        ];

        return view('instructor.analytics.index', compact(
            'classrooms', 'classroom', 'summary', 'progress', 'assignmentStats', 'quizStats', 'attention'
        ));
    }
}
