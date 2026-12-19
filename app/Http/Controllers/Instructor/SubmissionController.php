<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Services\PointsService;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function show(Classroom $classroom, Assignment $assignment, Submission $submission)
    {
        $this->own($classroom);
        $classroom->load('course');
        $submission->load('user');

        return view('instructor.assignments.grade', compact('classroom', 'assignment', 'submission'));
    }

    public function update(Request $request, Classroom $classroom, Assignment $assignment, Submission $submission)
    {
        $this->own($classroom);

        $request->validate(['action' => 'required|in:grade,return']);

        if ($request->action === 'grade') {
            $data = $request->validate([
                'score' => 'required|integer|min:0|max:' . $assignment->max_points,
                'feedback' => 'nullable',
            ], [
                'score.required' => 'Nilai wajib diisi.',
                'score.max' => 'Nilai tidak boleh melebihi ' . $assignment->max_points . '.',
            ]);

            $firstTime = $submission->graded_at === null;

            $submission->update([
                'score' => $data['score'],
                'feedback' => $data['feedback'] ?? null,
                'status' => 'graded',
                'graded_at' => now(),
            ]);

            // Poin hanya diberikan pada penilaian pertama: 1 poin tiap 10 nilai
            if ($firstTime) {
                PointsService::award($submission->user, intdiv($data['score'], 10));
            }

            $message = 'Nilai disimpan.';
        } else {
            $data = $request->validate(
                ['feedback' => 'required'],
                ['feedback.required' => 'Tulis catatan revisi untuk siswa.']
            );

            $submission->update([
                'score' => null,
                'feedback' => $data['feedback'],
                'status' => 'returned',
                'graded_at' => null,
            ]);

            $message = 'Tugas dikembalikan ke siswa untuk direvisi.';
        }

        return redirect()->route('instructor.classrooms.assignments.show', [$classroom, $assignment])
            ->with('success', $message);
    }

    private function own(Classroom $classroom): void
    {
        abort_unless($classroom->teacher_id === auth()->id(), 403);
    }
}
