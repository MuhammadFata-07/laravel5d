<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->member($classroom);
        $classroom->load('course', 'teacher');

        $assignments = $classroom->assignments()->orderBy('due_at')->get();
        $mine = Submission::where('user_id', auth()->id())
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments.index', compact('classroom', 'assignments', 'mine'));
    }

    public function show(Classroom $classroom, Assignment $assignment)
    {
        $this->member($classroom);
        $this->belongs($classroom, $assignment);
        $classroom->load('course', 'teacher');

        $submission = Submission::where('assignment_id', $assignment->id)->where('user_id', auth()->id())->first();

        return view('student.assignments.show', compact('classroom', 'assignment', 'submission'));
    }

    public function submit(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $this->member($classroom);
        $this->belongs($classroom, $assignment);

        $submission = Submission::where('assignment_id', $assignment->id)->where('user_id', auth()->id())->first();

        if ($submission && $submission->status === 'graded') {
            return back()->with('error', 'Tugas ini sudah dinilai dan tidak bisa dikirim ulang.');
        }

        $data = $request->validate([
            'text_answer' => 'nullable|string',
            'link_url' => 'nullable|url|max:500',
            'file' => [
                'nullable', 'file', 'max:10240',
                'extensions:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,png,jpg,jpeg,php,py,java,js,html,css,sql',
            ],
        ], [
            'link_url.url' => 'Link harus diawali http:// atau https://.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
            'file.extensions' => 'Jenis berkas tidak diizinkan.',
        ]);

        $hasFile = $request->hasFile('file') || ($submission && $submission->file_path);
        if (blank($data['text_answer'] ?? null) && blank($data['link_url'] ?? null) && ! $hasFile) {
            return back()->withInput()->withErrors(['text_answer' => 'Isi minimal satu jawaban: teks, link, atau berkas.']);
        }

        $payload = [
            'text_answer' => $data['text_answer'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'status' => $assignment->isOverdue() ? 'late' : 'submitted',
            'submitted_at' => now(),
            'score' => null,
            'graded_at' => null,
        ];

        if ($request->hasFile('file')) {
            if ($submission && $submission->file_path) {
                Storage::disk('local')->delete($submission->file_path);
            }
            $file = $request->file('file');
            $payload['file_path'] = $file->store('submissions', 'local');
            $payload['file_name'] = $file->getClientOriginalName();
        }

        Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => auth()->id()],
            $payload
        );

        return redirect()->route('student.classrooms.assignments.show', [$classroom, $assignment])
            ->with('success', 'Jawabanmu terkirim.');
    }

    private function member(Classroom $classroom): void
    {
        $joined = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();

        abort_unless($joined, 403, 'Kamu belum bergabung di kelas ini.');
    }

    private function belongs(Classroom $classroom, Assignment $assignment): void
    {
        abort_unless($assignment->classroom_id === $classroom->id, 404);
    }
}
