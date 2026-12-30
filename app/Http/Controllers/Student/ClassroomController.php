<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $enrollments = auth()->user()->enrollments()
            ->with('classroom.course', 'classroom.teacher')
            ->when(request('q'), fn ($q, $term) => $q->whereHas('classroom', fn ($c) => $c
                ->where('name', 'like', "%{$term}%")
                ->orWhereHas('course', fn ($k) => $k->where('title', 'like', "%{$term}%"))))
            ->latest('enrolled_at')
            ->get();

        return view('student.classrooms.index', compact('enrollments'));
    }

    public function join(Request $request)
    {
        $request->validate(['code' => 'required|max:8'], ['code.required' => 'Masukkan kode kelas.']);

        $classroom = Classroom::where('code', strtoupper(trim($request->code)))
            ->where('is_active', true)
            ->first();

        if (! $classroom) {
            return back()->withErrors(['code' => 'Kode kelas tidak ditemukan atau kelas sudah ditutup.'])->withInput();
        }

        $already = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();

        if ($already) {
            return redirect()->route('student.classrooms.show', $classroom)->with('success', 'Kamu sudah bergabung di kelas ini.');
        }

        Enrollment::create(['user_id' => auth()->id(), 'classroom_id' => $classroom->id]);
        ProgressService::refresh(auth()->user(), $classroom);

        return redirect()->route('student.classrooms.show', $classroom)
            ->with('success', 'Berhasil bergabung ke ' . $classroom->name . '.');
    }

    public function show(Classroom $classroom)
    {
        $enrollment = $this->enrollment($classroom);
        $classroom->load('course.modules', 'teacher');

        $completedIds = auth()->user()->completedModules()->pluck('modules.id')->all();

        return view('student.classrooms.show', compact('classroom', 'enrollment', 'completedIds'));
    }

    public function leave(Classroom $classroom)
    {
        $this->enrollment($classroom)->delete();

        return redirect()->route('student.classrooms.index')->with('success', 'Kamu keluar dari kelas.');
    }

    private function enrollment(Classroom $classroom): Enrollment
    {
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('classroom_id', $classroom->id)
            ->first();

        abort_unless($enrollment, 403, 'Kamu belum bergabung di kelas ini.');

        return $enrollment;
    }
}
