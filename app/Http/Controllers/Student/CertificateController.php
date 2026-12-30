<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::whereHas('enrollment', fn ($q) => $q->where('user_id', auth()->id()))
            ->with('enrollment.classroom.course')
            ->latest('issued_at')
            ->get();

        return view('student.certificates.index', compact('certificates'));
    }

    public function show(Certificate $certificate)
    {
        $certificate->load('enrollment.user', 'enrollment.classroom.course', 'enrollment.classroom.teacher');
        abort_unless($certificate->enrollment->user_id === auth()->id(), 403);

        return view('certificate.print', compact('certificate'));
    }
}
