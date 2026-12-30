<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = auth()->user()->taughtClassrooms()
            ->with('course')
            ->withCount('students')
            ->when(request('q'), fn ($q, $term) => $q->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")
                    ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$term}%"));
            }))
            ->latest()
            ->get();

        return view('instructor.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $courses = $this->publishedCourses();

        return view('instructor.classrooms.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where('instructor_id', auth()->id())
                    ->where('is_published', true),
            ],
            'name' => 'required|max:100',
            'description' => 'nullable',
        ], [
            'course_id.required' => 'Pilih kursus dulu.',
            'course_id.exists' => 'Kursus tidak valid atau belum diterbitkan.',
            'name.required' => 'Nama kelas wajib diisi.',
        ]);

        $data['teacher_id'] = auth()->id();

        $classroom = Classroom::create($data);

        return redirect()->route('instructor.classrooms.show', $classroom)
            ->with('success', 'Kelas dibuat. Bagikan kodenya ke siswa.');
    }

    public function show(Classroom $classroom)
    {
        $this->own($classroom);

        $classroom->load('course.modules');
        $students = $classroom->students()->orderBy('name')->get();

        return view('instructor.classrooms.show', compact('classroom', 'students'));
    }

    public function edit(Classroom $classroom)
    {
        $this->own($classroom);
        $classroom->load('course');

        return view('instructor.classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->own($classroom);

        $data = $request->validate([
            'name' => 'required|max:100',
            'description' => 'nullable',
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $classroom->update($data);

        return redirect()->route('instructor.classrooms.show', $classroom)->with('success', 'Kelas diubah.');
    }

    public function destroy(Classroom $classroom)
    {
        $this->own($classroom);
        $classroom->delete();

        return redirect()->route('instructor.classrooms.index')->with('success', 'Kelas dihapus.');
    }

    public function regenerateCode(Classroom $classroom)
    {
        $this->own($classroom);

        do {
            $code = strtoupper(Str::random(6));
        } while (Classroom::where('code', $code)->exists());

        $classroom->update(['code' => $code]);

        return back()->with('success', 'Kode kelas diganti. Kode lama tidak berlaku lagi.');
    }

    public function removeStudent(Classroom $classroom, User $user)
    {
        $this->own($classroom);
        $classroom->enrollments()->where('user_id', $user->id)->delete();

        return back()->with('success', $user->name . ' dikeluarkan dari kelas.');
    }

    private function publishedCourses()
    {
        return auth()->user()->courses()->where('is_published', true)->orderBy('title')->get();
    }

    private function own(Classroom $classroom): void
    {
        abort_unless($classroom->teacher_id === auth()->id(), 403);
    }
}
