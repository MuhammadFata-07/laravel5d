<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isInstructor()) {
            $classroomIds = $user->taughtClassrooms()->pluck('id');
            $assignmentIds = Assignment::whereIn('classroom_id', $classroomIds)->pluck('id');

            return view('dashboard.instructor', [
                'courseCount' => $user->courses()->count(),
                'classroomCount' => $classroomIds->count(),
                'studentCount' => Enrollment::whereIn('classroom_id', $classroomIds)->distinct()->count('user_id'),
                'toGradeCount' => Submission::whereIn('assignment_id', $assignmentIds)->whereIn('status', ['submitted', 'late'])->count(),
                'classrooms' => $user->taughtClassrooms()->with('course')->withCount('students')->latest()->take(6)->get(),
            ]);
        }

        $enrollments = $user->enrollments()->with('classroom.course')->get();
        $classroomIds = $enrollments->pluck('classroom_id');

        $pendingCount = Assignment::whereIn('classroom_id', $classroomIds)
            ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
            ->count();

        return view('dashboard.student', [
            'classCount' => $enrollments->count(),
            'avgProgress' => (int) round($enrollments->avg('progress_percent') ?? 0),
            'pendingCount' => $pendingCount,
            'points' => $user->profile->total_points ?? 0,
            'enrollments' => $enrollments,
        ]);
    }
}
