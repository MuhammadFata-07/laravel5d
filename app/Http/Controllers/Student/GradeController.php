<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Services\GradebookService;

class GradeController extends Controller
{
    public function index(Classroom $classroom)
    {
        $joined = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();
        abort_unless($joined, 403, 'Kamu belum bergabung di kelas ini.');

        $classroom->load('course', 'teacher');

        $book = GradebookService::build($classroom);
        $row = $book['rows']->first(fn ($r) => $r['student']->id === auth()->id());

        return view('student.grades.index', [
            'classroom' => $classroom,
            'row' => $row,
        ]);
    }
}
