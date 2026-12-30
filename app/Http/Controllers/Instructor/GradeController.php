<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Services\GradebookService;

class GradeController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->own($classroom);
        $classroom->load('course');

        $book = GradebookService::build($classroom);

        return view('instructor.grades.index', array_merge(compact('classroom'), $book));
    }

    // Ekspor CSV (pemisah titik koma + BOM supaya rapi di Excel berbahasa Indonesia)
    public function export(Classroom $classroom)
    {
        $this->own($classroom);
        $book = GradebookService::build($classroom);

        $header = ['Nama', 'Email', 'Progress (%)'];
        foreach ($book['assignments'] as $assignment) {
            $header[] = 'Tugas: ' . $assignment->title . ' (maks ' . $assignment->max_points . ')';
        }
        foreach ($book['quizzes'] as $quiz) {
            $header[] = 'Kuis: ' . $quiz->title;
        }
        $header[] = 'Rata-rata tugas (%)';

        $filename = 'nilai-' . str($classroom->name)->slug() . '.csv';

        return response()->streamDownload(function () use ($book, $header) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';');

            foreach ($book['rows'] as $row) {
                $line = [$row['student']->name, $row['student']->email, $row['progress']];

                foreach ($row['cells'] as $cell) {
                    $line[] = $cell['score'] ?? GradebookService::statusLabel($cell['status']);
                }
                foreach ($row['quizzes'] as $cell) {
                    $line[] = $cell['best'] ?? '-';
                }
                $line[] = $row['average'] ?? '-';

                fputcsv($out, $line, ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function own(Classroom $classroom): void
    {
        abort_unless($classroom->teacher_id === auth()->id(), 403);
    }
}
