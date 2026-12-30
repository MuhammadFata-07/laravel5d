<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Discussion;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->access($classroom);
        $classroom->load('course', 'teacher');

        $posts = $classroom->discussions()
            ->whereNull('parent_id')
            ->with('user', 'replies.user')
            ->latest()
            ->get();

        return view('classroom.stream', [
            'classroom' => $classroom,
            'posts' => $posts,
            'prefix' => $this->prefix(),
        ]);
    }

    // Pengajar membuat pengumuman; siswa membuat pertanyaan/diskusi
    public function store(Request $request, Classroom $classroom)
    {
        $this->access($classroom);

        $data = $request->validate(['body' => 'required|max:2000'], ['body.required' => 'Tulis sesuatu dulu.']);

        $classroom->discussions()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
            'is_announcement' => auth()->user()->isInstructor(),
        ]);

        return redirect()->route($this->prefix() . '.classrooms.stream', $classroom)
            ->with('success', auth()->user()->isInstructor() ? 'Pengumuman dikirim.' : 'Pertanyaanmu terkirim.');
    }

    public function comment(Request $request, Classroom $classroom, Discussion $discussion)
    {
        $this->access($classroom);
        abort_unless($discussion->classroom_id === $classroom->id && $discussion->parent_id === null, 404);

        $data = $request->validate(['body' => 'required|max:1000'], ['body.required' => 'Komentar tidak boleh kosong.']);

        $classroom->discussions()->create([
            'user_id' => auth()->id(),
            'parent_id' => $discussion->id,
            'body' => $data['body'],
        ]);

        return redirect()->route($this->prefix() . '.classrooms.stream', $classroom);
    }

    public function destroy(Classroom $classroom, Discussion $discussion)
    {
        $this->access($classroom);
        abort_unless($discussion->classroom_id === $classroom->id, 404);

        $isTeacher = $classroom->teacher_id === auth()->id();
        abort_unless($isTeacher || $discussion->user_id === auth()->id(), 403);

        $discussion->delete();

        return redirect()->route($this->prefix() . '.classrooms.stream', $classroom)->with('success', 'Dihapus.');
    }

    private function prefix(): string
    {
        return auth()->user()->isInstructor() ? 'instructor' : 'student';
    }

    // Pengajar kelas ini, atau siswa yang sudah bergabung
    private function access(Classroom $classroom): void
    {
        $user = auth()->user();

        if ($user->isInstructor()) {
            abort_unless($classroom->teacher_id === $user->id, 403);

            return;
        }

        $joined = Enrollment::where('user_id', $user->id)->where('classroom_id', $classroom->id)->exists();
        abort_unless($joined, 403, 'Kamu belum bergabung di kelas ini.');
    }
}
