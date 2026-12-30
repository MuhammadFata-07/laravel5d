<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'adminCount' => User::where('role', 'admin')->count(),
                'instructorCount' => User::where('role', 'instructor')->count(),
                'studentCount' => User::where('role', 'student')->count(),
                'courseCount' => Course::count(),
                'classroomCount' => Classroom::count(),
                'latestUsers' => User::latest()->take(6)->get(),
            ]);
        }

        if ($user->isInstructor()) {
            $classroomIds = $user->taughtClassrooms()->pluck('id');
            $assignmentIds = Assignment::whereIn('classroom_id', $classroomIds)->pluck('id');
            $toGrade = Submission::whereIn('assignment_id', $assignmentIds)->whereIn('status', ['submitted', 'late']);

            return view('dashboard.instructor', [
                'courseCount' => $user->courses()->count(),
                'moduleCount' => $user->modules()->count(),
                'classroomCount' => $classroomIds->count(),
                'studentCount' => Enrollment::whereIn('classroom_id', $classroomIds)->distinct()->count('user_id'),
                'toGradeCount' => (clone $toGrade)->count(),
                'toGradeList' => (clone $toGrade)->with('user', 'assignment.classroom')->latest('submitted_at')->take(5)->get(),
                'classrooms' => $user->taughtClassrooms()->with('course')->withCount('students')->latest()->take(6)->get(),
            ]);
        }

        $enrollments = $user->enrollments()->with('classroom.course')->get();
        $classroomIds = $enrollments->pluck('classroom_id');

        $pendingCount = Assignment::whereIn('classroom_id', $classroomIds)
            ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
            ->count();

        // Pengingat tenggat: tugas yang belum dikirim (atau perlu revisi), jatuh tempo <= 7 hari lagi atau sudah lewat
        $deadlines = Assignment::whereIn('classroom_id', $classroomIds)
            ->whereNotNull('due_at')
            ->where('due_at', '<=', now()->addDays(7))
            ->whereDoesntHave('submissions', fn ($q) => $q
                ->where('user_id', $user->id)
                ->whereIn('status', ['submitted', 'late', 'graded']))
            ->with('classroom')
            ->orderBy('due_at')
            ->take(6)
            ->get();

        return view('dashboard.student', [
            'classCount' => $enrollments->count(),
            'avgProgress' => (int) round($enrollments->avg('progress_percent') ?? 0),
            'pendingCount' => $pendingCount,
            'points' => $user->profile->total_points ?? 0,
            'enrollments' => $enrollments,
            'deadlines' => $deadlines,
        ]);
    }
}
