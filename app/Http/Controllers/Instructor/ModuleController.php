<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function create(Course $course)
    {
        $this->own($course);

        return view('instructor.modules.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->own($course);

        $data = $this->validated($request);
        $data['sort_order'] = $data['sort_order'] ?? (Module::where('course_id', $course->id)->max('sort_order') + 1);

        $course->modules()->create($data);

        return redirect()->route('instructor.courses.show', $course)->with('success', 'Modul ditambahkan.');
    }

    public function edit(Course $course, Module $module)
    {
        $this->own($course);

        return view('instructor.modules.edit', compact('course', 'module'));
    }

    public function update(Request $request, Course $course, Module $module)
    {
        $this->own($course);

        $data = $this->validated($request);
        $data['sort_order'] = $data['sort_order'] ?? $module->sort_order;

        $module->update($data);

        return redirect()->route('instructor.courses.show', $course)->with('success', 'Modul diubah.');
    }

    public function destroy(Course $course, Module $module)
    {
        $this->own($course);
        $module->delete();

        return redirect()->route('instructor.courses.show', $course)->with('success', 'Modul dihapus.');
    }

    private function own(Course $course): void
    {
        abort_unless($course->instructor_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|max:150',
            'content_type' => 'required|in:text,video,pdf',
            'content' => 'required_if:content_type,text',
            'content_url' => 'required_if:content_type,video,pdf|nullable|url',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Judul modul wajib diisi.',
            'content.required_if' => 'Isi materi wajib diisi untuk modul teks.',
            'content_url.required_if' => 'Link wajib diisi untuk modul video atau PDF.',
            'content_url.url' => 'Link harus diawali http:// atau https://.',
        ]);

        // Simpan hanya isian yang sesuai jenis modul
        if ($data['content_type'] === 'text') {
            $data['content_url'] = null;
        } else {
            $data['content'] = null;
        }

        return $data;
    }
}
