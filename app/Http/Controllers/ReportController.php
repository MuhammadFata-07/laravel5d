<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\GradebookService;
use App\Services\PdfService;

class ReportController extends Controller
{
    // Pengajar: laporan nilai satu kelas
    public function classGrades(Classroom $classroom)
    {
        abort_unless($classroom->teacher_id === auth()->id(), 403);
        $classroom->load('course', 'teacher');

        $html = view('pdf.class-grades', array_merge(
            compact('classroom'),
            GradebookService::build($classroom),
            ['generated' => now()]
        ))->render();

        return PdfService::make($html, 'laporan-nilai-' . str($classroom->name)->slug() . '.pdf', 'L');
    }

    // Siswa: rapor pribadi di sebuah kelas
    public function studentReport(Classroom $classroom)
    {
        $joined = Enrollment::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->exists();
        abort_unless($joined, 403);
        $classroom->load('course', 'teacher');

        $row = GradebookService::build($classroom)['rows']->first(fn ($r) => $r['student']->id === auth()->id());

        $html = view('pdf.student-report', ['classroom' => $classroom, 'row' => $row, 'generated' => now()])->render();

        return PdfService::make($html, 'rapor-' . str($classroom->name)->slug() . '.pdf', 'P');
    }

    // Siswa: sertifikat PDF
    public function certificate(Certificate $certificate)
    {
        $certificate->load('enrollment.user', 'enrollment.classroom.course', 'enrollment.classroom.teacher');
        abort_unless($certificate->enrollment->user_id === auth()->id(), 403);

        return PdfService::make(
            view('pdf.certificate', compact('certificate'))->render(),
            'sertifikat-' . $certificate->certificate_code . '.pdf',
            'L',
            true
        );
    }

    // Admin: daftar pengguna
    public function users()
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return PdfService::make(
            view('pdf.users', ['users' => $users, 'generated' => now()])->render(),
            'laporan-pengguna.pdf',
            'P'
        );
    }

    // Admin: ringkasan platform
    public function summary()
    {
        $stats = [
            'Admin' => User::where('role', 'admin')->count(),
            'Pengajar' => User::where('role', 'instructor')->count(),
            'Siswa' => User::where('role', 'student')->count(),
            'Kursus' => Course::count(),
            'Kelas' => Classroom::count(),
            'Keanggotaan kelas' => Enrollment::count(),
            'Sertifikat terbit' => Certificate::count(),
        ];

        $courses = Course::with('category', 'instructor')->withCount('modules', 'classrooms')->orderBy('title')->get();

        return PdfService::make(
            view('pdf.summary', ['stats' => $stats, 'courses' => $courses, 'generated' => now()])->render(),
            'ringkasan-platform.pdf',
            'P'
        );
    }
}
