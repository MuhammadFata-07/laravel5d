<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = auth()->user()->courses()
            ->with('category')
            ->withCount(['modules', 'classrooms'])
            ->when(request('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latest()
            ->get();

        return view('instructor.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('instructor.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['instructor_id'] = auth()->id();

        $course = Course::create($data);

        return redirect()->route('instructor.courses.show', $course)
            ->with('success', 'Kursus dibuat. Sekarang tambahkan modulnya.');
    }

    public function show(Course $course)
    {
        $this->own($course);
        $course->load(['category', 'modules']);

        return view('instructor.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $this->own($course);
        $categories = Category::orderBy('name')->get();

        return view('instructor.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->own($course);
        $course->update($this->validated($request));

        return redirect()->route('instructor.courses.show', $course)->with('success', 'Kursus diubah.');
    }

    public function destroy(Course $course)
    {
        $this->own($course);
        $course->delete();

        return redirect()->route('instructor.courses.index')->with('success', 'Kursus dihapus.');
    }

    // Pengajar hanya boleh mengelola kursus miliknya sendiri
    private function own(Course $course): void
    {
        abort_unless($course->instructor_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|max:150',
            'description' => 'nullable',
        ], [
            'category_id.required' => 'Pilih kategori dulu.',
            'title.required' => 'Judul kursus wajib diisi.',
        ]);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
