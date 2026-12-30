<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Module;
use App\Services\ProgressService;

class ModuleController extends Controller
{
    public function show(Classroom $classroom, Module $module)
    {
        $this->check($classroom, $module);

        $modules = $classroom->course->modules;
        $index = $modules->search(fn ($m) => $m->id === $module->id);

        return view('student.modules.show', [
            'classroom' => $classroom,
            'module' => $module,
            'previous' => $index > 0 ? $modules[$index - 1] : null,
            'next' => $modules[$index + 1] ?? null,
            'isDone' => auth()->user()->completedModules()->where('modules.id', $module->id)->exists(),
        ]);
    }

    public function toggle(Classroom $classroom, Module $module)
    {
        $this->check($classroom, $module);

        auth()->user()->completedModules()->toggle([$module->id]);
        $percent = ProgressService::refresh(auth()->user(), $classroom);

        $message = 'Progress belajarmu sekarang ' . $percent . '%.';
        if ($percent === 100) {
            $message = 'Selamat! Semua modul selesai. Sertifikatmu tersedia di menu Sertifikat.';
        }

        return back()->with('success', $message);
    }

    private function check(Classroom $classroom, Module $module): void
    {
        $joined = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();

        abort_unless($joined, 403, 'Kamu belum bergabung di kelas ini.');
        abort_unless($module->course_id === $classroom->course_id, 404);

        $classroom->loadMissing('course.modules');
    }
}
