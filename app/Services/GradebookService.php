<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Submission;

class GradebookService
{
    /**
     * Susun rekap nilai satu kelas: baris per siswa, kolom per tugas dan per kuis.
     */
    public static function build(Classroom $classroom): array
    {
        $classroom->loadMissing('course');

        $students = $classroom->students()->orderBy('name')->get();
        $assignments = $classroom->assignments()->orderBy('created_at')->orderBy('id')->get();
        $quizzes = Quiz::whereIn('module_id', $classroom->course->modules()->pluck('id'))->orderBy('id')->get();

        $submissions = Submission::whereIn('assignment_id', $assignments->pluck('id'))->get()->groupBy('user_id');
        $attempts = QuizAttempt::whereIn('quiz_id', $quizzes->pluck('id'))->get()->groupBy('user_id');

        $rows = $students->map(function ($student) use ($assignments, $quizzes, $submissions, $attempts) {
            $mine = $submissions->get($student->id, collect());
            $tries = $attempts->get($student->id, collect());
            $percents = [];

            $cells = $assignments->map(function ($assignment) use ($mine, &$percents) {
                $submission = $mine->firstWhere('assignment_id', $assignment->id);

                if ($submission && $submission->status === 'graded') {
                    $percents[] = $submission->score / max(1, $assignment->max_points) * 100;
                }

                return [
                    'assignment' => $assignment,
                    'submission' => $submission,
                    'status' => $submission->status ?? 'none',
                    'score' => $submission && $submission->status === 'graded' ? $submission->score : null,
                ];
            });

            $quizCells = $quizzes->map(function ($quiz) use ($tries) {
                $mineForQuiz = $tries->where('quiz_id', $quiz->id);

                return [
                    'quiz' => $quiz,
                    'best' => $mineForQuiz->isEmpty() ? null : $mineForQuiz->max('score'),
                    'passed' => $mineForQuiz->contains('is_passed', true),
                ];
            });

            return [
                'student' => $student,
                'progress' => $student->pivot->progress_percent,
                'cells' => $cells,
                'quizzes' => $quizCells,
                'average' => $percents ? (int) round(array_sum($percents) / count($percents)) : null,
            ];
        });

        return compact('students', 'assignments', 'quizzes', 'rows');
    }

    public static function statusLabel(string $status): string
    {
        return [
            'none' => '-',
            'submitted' => 'Dikirim',
            'late' => 'Terlambat',
            'returned' => 'Revisi',
            'graded' => 'Dinilai',
        ][$status] ?? $status;
    }
}
