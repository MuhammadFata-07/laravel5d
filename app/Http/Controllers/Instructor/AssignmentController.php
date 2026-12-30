<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->own($classroom);
        $classroom->load('course');

        $assignments = $classroom->assignments()
            ->withCount([
                'submissions as submitted_count',
                'submissions as graded_count' => fn ($q) => $q->where('status', 'graded'),
            ])
            ->latest()
            ->get();

        $studentCount = $classroom->enrollments()->count();

        return view('instructor.assignments.index', compact('classroom', 'assignments', 'studentCount'));
    }

    public function create(Classroom $classroom)
    {
        $this->own($classroom);
        $classroom->load('course');

        return view('instructor.assignments.create', compact('classroom'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $this->own($classroom);

        $assignment = $classroom->assignments()->create($this->validated($request));

        return redirect()->route('instructor.classrooms.assignments.show', [$classroom, $assignment])
            ->with('success', 'Tugas dibuat.');
    }

    public function show(Classroom $classroom, Assignment $assignment)
    {
        $this->own($classroom);
        $classroom->load('course');

        $students = $classroom->students()->orderBy('name')->get();
        $submissions = $assignment->submissions()->get()->keyBy('user_id');

        return view('instructor.assignments.show', compact('classroom', 'assignment', 'students', 'submissions'));
    }

    public function edit(Classroom $classroom, Assignment $assignment)
    {
        $this->own($classroom);
        $classroom->load('course');

        return view('instructor.assignments.edit', compact('classroom', 'assignment'));
    }

    public function update(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $this->own($classroom);
        $assignment->update($this->validated($request));

        return redirect()->route('instructor.classrooms.assignments.show', [$classroom, $assignment])
            ->with('success', 'Tugas diubah.');
    }

    public function destroy(Classroom $classroom, Assignment $assignment)
    {
        $this->own($classroom);
        $assignment->delete();

        return redirect()->route('instructor.classrooms.assignments.index', $classroom)
            ->with('success', 'Tugas dihapus.');
    }

    private function own(Classroom $classroom): void
    {
        abort_unless($classroom->teacher_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|max:150',
            'instructions' => 'nullable',
            'due_at' => 'nullable|date',
            'max_points' => 'required|integer|min:1|max:1000',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'due_at.date' => 'Format tenggat tidak valid.',
            'max_points.required' => 'Nilai maksimal wajib diisi.',
        ]);
    }
}
