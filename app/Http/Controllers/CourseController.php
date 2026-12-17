<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')->latest()->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Course::create($this->validated($request));

        return redirect()->route('courses.index')->with('success', 'Kursus ditambahkan.');
    }

    public function edit(Course $course)
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validated($request));

        return redirect()->route('courses.index')->with('success', 'Kursus diubah.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Kursus dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|max:150',
            'description' => 'nullable',
        ]);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}